<?php

namespace App\Services\User\Task;

use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\TaskResource;

class TaskFilterService
{
    public function filter(array $filters)
    {
        $query = Task::query()->where('user_id', Auth::id());

        if (isset($filters['type'])) {
            $query->where('type', 'like', '%' . $filters['type'] . '%');
        }

        if (isset($filters['date'])) {
            $query->where('date', $filters['date']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }

        if (isset($filters['farm_id'])) {
            $query->where('farm_id', $filters['farm_id']);
        }

        $tasks = $query->latest()->get();

        return response()->json([
            'message' => 'نتائج فلترة المهام',
            'data' => TaskResource::collection($tasks),
        ]);
    }
}
