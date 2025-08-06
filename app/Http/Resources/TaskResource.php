<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'farm_id' => $this->farm_id,
            'type' => $this->type,
            'description' => $this->description,
            'date' => $this->date,
            'repeat_interval' => $this->repeat_interval,
            'status' => $this->status,
            'priority' => $this->priority,
        ];
    }
}
