<?php

namespace App\Services\User\Auth;

use App\Models\User;
use App\Models\Phone;
use App\ResponseManger\OperationResult;
use App\Services\PhoneService;
use Exception;
use Illuminate\Auth\Events\Registered;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Tymon\JWTAuth\Facades\JWTAuth;

class RegisterService{

    protected $model;

    protected OperationResult $result;

    public function __construct()
    {
        $this->model = new User();
    }


    protected function store($data)
    {
        $user = $this->model->create($data);

        return $user;
    }


    // protected function sendEmail($user)
    // {
    //     event(new Registered($user));

    //     //Mail::to($user->email)->send(new SendEmailVerification($user->code,$user->name));
    // }

    public function register($request)
        {
    try {
        DB::beginTransaction();

        $data = $request->validated();

        // تشفير كلمة المرور
        $data['password'] = bcrypt($data['password']);

        // إنشاء المستخدم
        $user = $this->store($data);

        // إرسال البريد الإلكتروني (تفعيل)
        // $this->sendEmail($user);

        // توليد توكن JWT لهذا المستخدم الجديد
        $token = JWTAuth::fromUser($user);

        DB::commit();

        // إرجاع نتيجة ناجحة مع التوكن
        $this->result = new OperationResult(
            'Your account has been created, please check your email.',
            response([
                'token' => $token,
                'user' => $user,
            ]),
            201
        );

    } catch (QueryException $e) {
        DB::rollBack();

        return $this->result = new OperationResult(
            'Database error: ' . $e->getMessage(),
            response(),
            500
        );

    } catch (Exception $e) {
        DB::rollBack();

        return $this->result = new OperationResult(
            'An error occurred: ' . $e->getMessage(),
            response(),
            500
        );
    }

    return $this->result;
}



}
