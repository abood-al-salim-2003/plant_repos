<?php

namespace App\Http\Controllers\Auth\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminLoginRequest;

class AuthAdminController extends Controller
{
    public function login(AdminLoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        // التحقق من وجود البريد أولاً
        $admin = \App\Models\Admin::where('email', $credentials['email'])->first();

        if (! $admin) {
            return response()->json(['message' => 'البريد الإلكتروني غير مسجل.'], 404);
        }

        // محاولة تسجيل الدخول
        if (! $token = auth('admin')->attempt($credentials)) {
            return response()->json(['message' => 'كلمة المرور غير صحيحة.'], 401);
        }

        return response()->json([
            'access_token' => $token,
            'token_type'   => 'bearer',
            'admin'        => [
                'id'    => $admin->id,
                'name'  => $admin->name,
                'email' => $admin->email,
            ],
        ], 200);
    }


    public function logout()
    {
    if (auth('admin')->check()) {

            auth('admin')->logout();

            return response()->json([
                'message' => 'Logged out successfully',
            ], 200);

        }

        return response()->json([
            'message' => 'Unauthorized',
        ], 401);
    }
    }

