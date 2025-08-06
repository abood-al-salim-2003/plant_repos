<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'farm_id' => 'required|exists:farms,id',
            'type' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'repeat_interval' => 'nullable|string|max:255',
            'status' => 'nullable|in:قيد التنفيذ,منجزة,مؤجلة',
            'priority' => 'nullable|in:عالية,متوسطة,منخفضة',
        ];
    }

    public function messages(): array
    {
        return [
            'farm_id.required' => 'يجب اختيار المزرعة المرتبطة بالمهمة.',
            'farm_id.exists' => 'المزرعة غير موجودة.',
            'type.required' => 'نوع المهمة مطلوب.',
            'date.required' => 'تاريخ المهمة مطلوب.',
            'date.date' => 'صيغة التاريخ غير صحيحة.',
            'status.in' => 'الحالة يجب أن تكون إما: قيد التنفيذ، منجزة، أو مؤجلة.',
            'priority.in' => 'الأولوية يجب أن تكون: عالية، متوسطة، أو منخفضة.',
        ];
    }
}
