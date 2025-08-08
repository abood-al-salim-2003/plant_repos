<?php

namespace App\Services\User\FinancialRecord;

use App\Http\Resources\FinancialRecordResource;
use App\Models\FinancialRecord;
use Illuminate\Support\Facades\Auth;

class FilterFinancialRecordService
{
    /**
     * Filter financial records based on dynamic filters.
     * Uses simple like search on all non-empty fields.
     *
     * @param array $filters
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function filter($filters)
    {
        $query = FinancialRecord::where('user_id', Auth::id());

        // تطبيق الفلاتر إذا كانت موجودة
        foreach ($filters as $key => $value) {
            if (!empty($value)) {
                $query->where($key, 'like', "%$value%");
            }
        }

        $records = $query->get();

        return FinancialRecordResource::collection($records);
    }
}
