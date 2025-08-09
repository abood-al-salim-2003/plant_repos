<?php

namespace App\Services\User\Auth;

use App\Models\Admin;
use App\Models\User;
use App\ResponseManger\OperationResult;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Tymon\JWTAuth\Facades\JWTAuth;


class LoginService
{

    public OperationResult $result;


    protected function getUser($email)
    {
        return User::whereEmail($email)->first();
    }


    protected function isValidData($data)
    {
        return auth('user')->attempt($data) ;
    }

    // public function isVerified($user)
    // {
    //     return $user->email_verified_at;
    // }

    // public function storeFirebaseToken(User $user , $token)
    // {
    //     $user->firebase_token = $token;

    //     $user->save();
    // }

    public function login($request)
    {
        try {
            DB::beginTransaction();

            $credentials = $request->only('email', 'password');

            // محاولة تسجيل الدخول وتوليد التوكن
            if (! $token = JWTAuth::attempt($credentials)) {
                return $this->result = new OperationResult('كلمة المرور غير صحيحة', response(), 401);
            }

            // جلب المستخدم
            $user = JWTAuth::user();

            DB::commit();

            // ✅ إرجاع التوكن والمستخدم
            return $this->result = new OperationResult('Login successfully', [
                'token' => $token,
                'user' => $user,
            ], 200);

        } catch (QueryException $e) {
            DB::rollBack();
            return $this->result = new OperationResult('Database error: ' . $e->getMessage(), response(), 500);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->result = new OperationResult('An error occurred: ' . $e->getMessage(), response(), 500);
        }
    }
}
