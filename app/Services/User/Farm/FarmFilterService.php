<?php

namespace App\Services\User\Farm;

use App\Http\Resources\FarmResource;
use App\Models\Farm;
use Illuminate\Support\Facades\Auth;

class FarmFilterService
{
   public function filter(array $filters)
    {
        $query = Farm::query()->where('user_id', Auth::id());


        if (isset($filters['name'])) {
            $query->where('name', 'like', '%' . $filters['name'] . '%');
        }

        if (isset($filters['location'])) {
            $query->where('location', 'like', '%' . $filters['location'] . '%');
        }

        if (isset($filters['area'])) {
            $query->where('area', 'like', '%' . $filters['area'] . '%');
        }

        if (isset($filters['crop_type'])) {
            $query->where('type', 'like', '%' . $filters['crop_type'] . '%');
        }

        if (isset($filters['irrigation_type'])) {
            $query->where('irrigation_type', 'like', '%' . $filters['irrigation_type'] . '%');
        }

        if (isset($filters['soil_type'])) {
            $query->where('soil_type', 'like', '%' . $filters['soil_type'] . '%');
        }


        if (isset($filters['status'])) {
            $query->where('soil_type', 'like', '%' . $filters['status'] . '%');
        }


        $farms = $query->get();

        return response()->json([
            'message' => 'نتائج الفلترة',
            'data' => FarmResource::collection($farms),
        ]);
    }
}
