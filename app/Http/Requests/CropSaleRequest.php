<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CropSaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        // اسمح بالتمرير، والتحقق من ملكية المزرعة يتم في السيرفس/الكونترولر
        return true;
    }

    public function rules(): array
    {
        $units  = ['كغ', 'طن', 'صندوق', 'ربطة', 'علبة'];
        $status = ['تم البيع', 'قيد البيع', 'محجوز'];

        return [
            'farm_id'         => ['required', 'integer', 'exists:farms,id'],
            'crop_name'       => ['required', 'string', 'max:255'],

            'quantity'        => ['required', 'numeric', 'min:0.01'],
            'unit'            => ['required', Rule::in($units)],

            'price_per_unit'  => ['required', 'numeric', 'min:0'],
            // بإمكانك جعله اختياري وتحسِبه بالسيرفس = quantity * price_per_unit
            'total_price'     => ['nullable', 'numeric', 'min:0'],

            'sale_date'       => ['required', 'date'],
            'status'          => ['required', Rule::in($status)],

            'buyer_name'      => ['nullable', 'string', 'max:255'],
            'delivery_location'=> ['nullable', 'string', 'max:255'],
            'notes'           => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'farm_id.required' => 'حقل المزرعة مطلوب.',
            'farm_id.exists'   => 'المزرعة غير موجودة.',
            'crop_name.required' => 'اسم المحصول مطلوب.',
            'quantity.required'  => 'الكمية مطلوبة.',
            'quantity.min'       => 'الكمية يجب أن تكون أكبر من صفر.',
            'unit.in'            => 'وحدة القياس غير صحيحة.',
            'price_per_unit.required' => 'سعر الوحدة مطلوب.',
            'sale_date.required' => 'تاريخ البيع مطلوب.',
            'status.in'          => 'حالة البيع غير صحيحة.',
        ];
    }
}
