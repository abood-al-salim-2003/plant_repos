<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FarmRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'            => 'required|string|max:255',
            'location'        => 'required|string|max:255',
            'crop_type'       => 'required|string|max:255',
            'soil_type'       => 'nullable|string|max:255',
            'area'            => 'nullable|numeric|min:0',
            'notes'           => 'nullable|string',
            'irrigation_type' => 'nullable|string|max:255',
            'status'          => 'in:,نشطة,غير نشطة', // يمكنك إضافة حالات أخرى إن وُجدت
        ];
    }
}
