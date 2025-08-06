<?php

namespace App\Http\Controllers\Auth\User;


use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\Admin;
use App\Services\User\Auth\LoginService;
use App\Services\User\Auth\RegisterService;
use App\Services\EmailVerificationService;
use App\Traits\ResetPasswordTrait;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    use ResetPasswordTrait;

    public function register(RegisterRequest $request)
    {
        $result = (new RegisterService())->register($request);

        return response()->json([
            'data' => $result->data,
            'message' => $result->message,
            'token' => $result->token,
        ], $result->status);
    }

    public function login(LoginRequest $request)
    {
        $result = (new LoginService())->login($request);

        return response()->json([
        'message' => $result->message,
        'data' => $result->data,
        'token' => $result->token,
        ], $result->status);
    }

    public function logout()
    {
        if (auth('user')->check()) {

            auth('user')->logout();

            return response()->json([
                'message' => 'Logged out successfully',
            ], 200);

        }

        return response()->json([
            'message' => 'Unauthorized',
        ], 401);
    }

    // public function verify(Request $request)
    // {
    //     return (new EmailVerificationService())->verify($request);
    // }

    // public function redirectToAuth()
    // {
    //     return response()->json([
    //         'url' => Socialite::driver('google')
    //             ->stateless()
    //             ->redirect()
    //             ->getTargetUrl(),
    //     ]);
    // }

    // public function handleAuthCallback()
    // {
    //     try {
    //         /** @var SocialiteUser $socialiteUser */
    //         $socialiteUser = Socialite::driver('google')->stateless()->user();
    //     } catch (ClientException $e) {
    //         return response()->json(['error' => 'Invalid credentials provided.'], 422);
    //     }

    //     /** @var Admin $user */
    //     $user = Admin::query()
    //         ->firstOrCreate(
    //             [
    //                 'email' => $socialiteUser->getEmail(),
    //             ],
    //             [
    //                 'email_verified_at' => now(),
    //                 'name' => $socialiteUser->getName(),
    //                 'google_id' => $socialiteUser->getId(),
    //                 'avatar' => $socialiteUser->getAvatar(),
    //                 'password' => bcrypt($socialiteUser->getName().$socialiteUser->getId())
    //             ]
    //         );

    //     $token = Auth::guard('admin')->attempt([
    //         'email' => $user->email,
    //         'password'=> $socialiteUser->getName().$socialiteUser->getId(),
    //     ]);

    //     return response()->json([
    //         'user' => $user,
    //         'access_token' => $token,
    //         'token_type' => 'Bearer',
    //     ]);
    // }
}
