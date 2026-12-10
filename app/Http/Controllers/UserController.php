<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserController extends Controller
{



  public function register(Request $request){
   $request->validate([
    'name' => 'required|string|max:255',
    'email' => 'required|string|email|max:255|unique:users',
    'phone' => ['required', 'string', 'regex:/^(09)\d{8}$/'],
    'password' => 'required|string|min:8|confirmed',
    ]);
    $user=User::create([
        'name'=>$request->name,
        'email'=>$request->email,
        'phone'=>$request->phone,
        'password'=>Hash::make($request->password)
    ]);
    return response()->json(['message'=>'User registered successfully','user'=>$user],201);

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
}
