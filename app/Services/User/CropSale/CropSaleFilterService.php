<?php

namespace App\Services\User\CropSale;

use App\Http\Resources\CropSaleResource;
use App\Models\CropSale;
use Illuminate\Support\Facades\Auth;

class CropSaleFilterService
{

    public function filter(array $filters)
    {
        $query = CropSale::query()
            ->where('user_id', Auth::id());

        // نصوص - بحث جزئي
        $query->when($filters['crop_name'] ?? null, fn($q, $v) =>
            $q->where('crop_name', 'like', "%{$v}%")
        );
        $query->when($filters['unit'] ?? null, fn($q, $v) =>
            $q->where('unit', $v)
        );
        $query->when($filters['status'] ?? null, fn($q, $v) =>
            // يقبل مصفوفة أو قيمة واحدة
            is_array($v) ? $q->whereIn('status', $v) : $q->where('status', $v)
        );
        $query->when($filters['buyer_name'] ?? null, fn($q, $v) =>
            $q->where('buyer_name', 'like', "%{$v}%")
        );
        $query->when($filters['delivery_location'] ?? null, fn($q, $v) =>
            $q->where('delivery_location', 'like', "%{$v}%")
        );
        $query->when($filters['notes'] ?? null, fn($q, $v) =>
            $q->where('notes', 'like', "%{$v}%")
        );

        // مفاتيح أجنبية
        $query->when($filters['farm_id'] ?? null, fn($q, $v) =>
            $q->where('farm_id', $v)
        );

        // نطاق التاريخ
        $query->when($filters['sale_date_from'] ?? null, fn($q, $v) =>
            $q->whereDate('sale_date', '>=', $v)
        );
        $query->when($filters['sale_date_to'] ?? null, fn($q, $v) =>
            $q->whereDate('sale_date', '<=', $v)
        );

        // نطاقات رقمية
        $query->when($filters['quantity_min'] ?? null, fn($q, $v) =>
            $q->where('quantity', '>=', (float) $v)
        );
        $query->when($filters['quantity_max'] ?? null, fn($q, $v) =>
            $q->where('quantity', '<=', (float) $v)
        );

        $query->when($filters['price_per_unit_min'] ?? null, fn($q, $v) =>
            $q->where('price_per_unit', '>=', (float) $v)
        );
        $query->when($filters['price_per_unit_max'] ?? null, fn($q, $v) =>
            $q->where('price_per_unit', '<=', (float) $v)
        );

        $query->when($filters['total_price_min'] ?? null, fn($q, $v) =>
            $q->where('total_price', '>=', (float) $v)
        );
        $query->when($filters['total_price_max'] ?? null, fn($q, $v) =>
            $q->where('total_price', '<=', (float) $v)
        );

        // الفرز
        $allowedSorts = ['id','sale_date','quantity','price_per_unit','total_price','crop_name','status'];
        $sortBy  = in_array($filters['sort_by'] ?? '', $allowedSorts, true) ? $filters['sort_by'] : 'sale_date';
        $sortDir = strtolower($filters['sort_dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';
        $query->orderBy($sortBy, $sortDir);

        // صفحات أم كل النتائج؟
        if (!empty($filters['per_page'])) {
            $perPage = max(1, (int) $filters['per_page']);
            $paginator = $query->paginate($perPage);

            return response()->json([
                'message' => 'نتائج الفلترة (مقسمة لصفحات)',
                'meta'    => [
                    'current_page' => $paginator->currentPage(),
                    'per_page'     => $paginator->perPage(),
                    'total'        => $paginator->total(),
                    'last_page'    => $paginator->lastPage(),
                ],
                'data'    => CropSaleResource::collection($paginator->items()),
            ]);
        }

        $sales = $query->get();

        return response()->json([
            'message' => 'نتائج الفلترة',
            'data'    => CropSaleResource::collection($sales),
        ]);
    }
}
