<?php

namespace App\Services\User\Equipment;

use App\Models\Equipment;
use Illuminate\Support\Facades\Auth;

class EquipmentDeleteService
{
    public function delete($id)
    {
        $equipment = Equipment::where('user_id', Auth::id())->findOrFail($id);
        $equipment->delete();

        return response()->json([
            'message' => 'تم حذف المعدة بنجاح'
        ], 200);
    }
}
