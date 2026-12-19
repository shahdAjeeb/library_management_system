<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Mail\OtpMail;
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

    // توليد كود من 6 أرقام
    $otp = rand(100000, 999999);

    $user = User::create([
        'name'           => $request->name,
        'email'          => $request->email,
        'phone'          => $request->phone,
        'password'       => Hash::make($request->password),
        'otp'            => $otp,
        'otp_expires_at' => now()->addMinutes(10),
    ]);

    // إرسال الإيميل
    Mail::to($user->email)->send(new OtpMail($otp));

    return response()->json([
        'message' => 'تم إنشاء الحساب بنجاح، يرجى إدخال كود التحقق المرسل إلى بريدك الإلكتروني',
        'user'    => $user
    ], 201);
}

public function verifyOtp(Request $request)
{
    $request->validate([
        'email' => 'required|email|exists:users,email',
        'otp'   => 'required|string',
    ]);

    $user = User::where('email', $request->email)->first();

    // التحقق من صحة الكود وصلاحيته
    if ($user->otp !== $request->otp || now()->greaterThan($user->otp_expires_at)) {
        return response()->json(['message' => 'كود التحقق غير صحيح أو منتهي الصلاحية'], 400);
    }

    // تفعيل الحساب وتصفير الكود
    $user->email_verified_at = now();
    $user->otp = null;
    $user->otp_expires_at = null;
    $user->save();

    return response()->json(['message' => 'تم تأكيد الحساب بنجاح، يمكنك الآن تسجيل الدخول'], 200);
}


  public function login(Request $request)
{
    $request->validate([
        'phone'    => ['required', 'string', 'regex:/^09\d{8}$/'],
        'password' => ['required', 'string'],
    ]);

    $user = User::where('phone', $request->phone)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Invalid login credentials'], 401);
    }


    if (!$user->email_verified_at) {
        return response()->json(['message' => 'يرجى تأكيد الحساب أولاً'], 403);
    }

    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'message' => 'Login successful',
        'user'    => $user,
        'token'   => $token,
    ], 200);
}




   public function logout(Request $request){
    $request->user()->currentAccessToken()->delete();
    return response()->json(['message'=>'logout successfully']);


   }

   public function forgotPassword(Request $request)
{
    $request->validate([
        'email' => 'required|email',
    ]);

    $user = User::where('email', $request->email)->first();

    // نفس الرد دايماً حتى ما حدا يعرف إذا الإيميل مسجل
    if ($user) {
        $otp = random_int(100000, 999999);

        $user->otp = $otp;
        $user->otp_expires_at = now()->addMinutes(10);
        $user->save();

        Mail::to($user->email)->send(new OtpMail($otp));
    }

    return response()->json([
        'message' => 'إذا كان الإيميل مسجلاً، تم إرسال كود التحقق إليه',
    ], 200);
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
    return response()->json(['message' => 'كود التحقق غير صحيح أو منتهي الصلاحية'], 400);
}

    $user->password = $request->password; // الـ cast 'hashed' بيشفرها تلقائياً
    $user->otp = null;
    $user->otp_expires_at = null;
    $user->save();

    // إلغاء كل التوكنات القديمة
    $user->tokens()->delete();

    return response()->json(['message' => 'تم تغيير كلمة المرور بنجاح'], 200);
}
}
