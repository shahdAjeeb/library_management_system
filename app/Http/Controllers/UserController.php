<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Mail\OtpMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'phone'    => ['required', 'string', 'regex:/^(09)\d{8}$/', 'unique:users,phone'],
            'password' => 'required|string|min:8|confirmed',
        ]);

        $otp = rand(100000, 999999);

        $user = User::create([
            'name'           => $request->name,
            'email'          => $request->email,
            'phone'          => $request->phone,
            'password'       => Hash::make($request->password),
            'otp'            => $otp,
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        try {
            Mail::to($user->email)->send(new OtpMail($otp));
        } catch (\Throwable $e) {
            Log::error('OTP mail failed: ' . $e->getMessage());
            return response()->json(['message' => __('messages.otp_mail_failed')], 503);
        }

        return response()->json([
            'message' => __('messages.register_success'),
            'user'    => $user,
        ], 201);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp'   => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if ((string) $user->otp !== (string) $request->otp || now()->greaterThan($user->otp_expires_at)) {
            return response()->json(['message' => __('messages.otp_invalid')], 400);
        }

        $user->email_verified_at = now();
        $user->otp = null;
        $user->otp_expires_at = null;
        $user->save();

        return response()->json(['message' => __('messages.account_verified')], 200);
    }

    public function login(Request $request)
    {
        $request->validate([
            'phone'    => ['required', 'string', 'regex:/^09\d{8}$/'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('phone', $request->phone)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => __('messages.invalid_credentials')], 401);
        }

        if (!$user->email_verified_at) {
            return response()->json(['message' => __('messages.verify_account_first')], 403);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => __('messages.login_success'),
            'user'    => $user,
            'token'   => $token,
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => __('messages.logout_success')], 200);
    }

    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if ($user) {
            $otp = random_int(100000, 999999);

            $user->otp = $otp;
            $user->otp_expires_at = now()->addMinutes(10);
            $user->save();

            try {
                Mail::to($user->email)->send(new OtpMail($otp));
            } catch (\Throwable $e) {
                Log::error('OTP mail failed: ' . $e->getMessage());
                return response()->json(['message' => __('messages.otp_mail_failed')], 503);
            }
        }

        // نفس الرد سواء الإيميل موجود أو لا (ما منكشف الحسابات)
        return response()->json(['message' => __('messages.forgot_sent')], 200);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'otp'      => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::where('email', $request->email)->first();

        if (
            !$user ||
            !$user->otp ||
            now()->greaterThan($user->otp_expires_at) ||
            (string) $user->otp !== (string) $request->otp
        ) {
            return response()->json(['message' => __('messages.otp_invalid')], 400);
        }

        $user->password = $request->password; // الـ cast 'hashed' بيعمل التشفير
        $user->otp = null;
        $user->otp_expires_at = null;
        $user->save();

        $user->tokens()->delete();

        return response()->json(['message' => __('messages.password_reset_success')], 200);
    }

    // بيانات المستخدم الحالي
    public function GetUser()
    {
        return new UserResource(Auth::user());
    }

    // كل المستخدمين - لازم تكون الـ route ضمن مجموعة ['auth:sanctum','admin']
    public function GetUsers()
    {
        return UserResource::collection(User::all());
    }
}
