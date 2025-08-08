<?php

namespace App\Services\User\Equipment;

use App\Http\Resources\EquipmentResource;
use App\Models\Equipment;
use Illuminate\Support\Facades\Auth;

class EquipmentFilterService
{
    public function filter($filters)
    {
        $query = Equipment::where('user_id', Auth::id());

        // تطبيق الفلاتر إذا كانت موجودة
        foreach ($filters as $key => $value) {
            if (!empty($value)) {
                $query->where($key, 'like', "%$value%");
            }
        }

        $equipments = $query->get();

        return EquipmentResource::collection($equipments);
    }
}
