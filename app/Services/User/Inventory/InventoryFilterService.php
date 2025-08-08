<?php

namespace App\Services\User\Inventory;

use App\Http\Resources\InventoryResource;
use App\Models\Inventory;
use Illuminate\Support\Facades\Auth;

class InventoryFilterService
{

    public function filter(array $filters)
    {
        $query = Inventory::query()->where('user_id', Auth::id());

        if (!empty($filters['name'])) {
            $query->where('name', 'like', '%' . $filters['name'] . '%');
        }

        if (!empty($filters['type'])) {
            $query->where('type', 'like', '%' . $filters['type'] . '%');
        }

        if (!empty($filters['supplier'])) {
            $query->where('supplier', 'like', '%' . $filters['supplier'] . '%');
        }

        if (!empty($filters['storage_location'])) {
            $query->where('storage_location', 'like', '%' . $filters['storage_location'] . '%');
        }

        if (!empty($filters['purchase_date'])) {
            $query->whereDate('purchase_date', $filters['purchase_date']);
        }

        if (!empty($filters['expiry_date'])) {
            $query->whereDate('expiry_date', $filters['expiry_date']);
        }

        if (!empty($filters['max_quantity'])) {
            $query->where('quantity', '<=', $filters['max_quantity']);
        }

        if (!empty($filters['min_quantity'])) {
            $query->where('quantity', '>=', $filters['min_quantity']);
        }

        $inventories = $query->get();

        return response()->json([
            'message' => 'نتائج الفلترة',
            'data'    => InventoryResource::collection($inventories),
        ]);
    }
}
