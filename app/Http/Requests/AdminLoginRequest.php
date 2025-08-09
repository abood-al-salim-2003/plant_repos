<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdminLoginRequest extends FormRequest
{
    /**
     * تحديد ما إذا كان المستخدم مخولًا لتنفيذ هذا الطلب.
     */
    public function authorize(): bool
    {
        return true; // السماح للجميع بمحاولة تسجيل الدخول
    }

    /**
     * القواعد الخاصة بالتحقق من البيانات.
     */
    public function rules(): array
    {
        return [
            'email' => 'required|email|exists:admins,email',
            'password' => 'required|string|min:6',
        ];
    }

    /**
     * الرسائل المخصصة للأخطاء.
     */
    public function messages(): array
    {
        return [
            'email.required' => 'حقل البريد الإلكتروني مطلوب.',
            'email.email' => 'يرجى إدخال بريد إلكتروني صالح.',
            'email.exists' => 'البريد الإلكتروني غير مسجل.',
            'password.required' => 'حقل كلمة المرور مطلوب.',
            'password.min' => 'كلمة المرور يجب أن تكون على الأقل 6 أحرف.',
            'password.exists' => 'كلمة المرور غير مسجلة.',

        ];
    }
}
