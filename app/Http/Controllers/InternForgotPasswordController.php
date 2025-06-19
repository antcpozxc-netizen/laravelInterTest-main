<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class InternForgotPasswordController extends Controller
{
    public function sendCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $intern = DB::table('interns')->where('email', $request->email)->first();

        if (!$intern) {
            return response()->json(['message' => 'Email not found'], 404);
        }

        $code = random_int(10000, 99999);
        Cache::put('intern_password_reset_' . $request->email, $code, now()->addMinutes(5)); // เก็บ 5 นาที

        Mail::raw('Your password reset code is: ' . $code, function ($message) use ($request) {
            $message->to($request->email)
                    ->subject('InternPlus Password Reset Code');
        });

        return response()->json(['message' => 'Reset code sent successfully']);
    }

    public function verifyCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|digits:5',
        ]);

        $cacheKey = 'intern_password_reset_' . $request->email;
        $cachedCode = Cache::get($cacheKey);

        if (!$cachedCode || $cachedCode != $request->code) {
            return response()->json(['message' => 'Invalid or expired code'], 400);
        }

        return response()->json(['message' => 'Code verified']);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $intern = DB::table('interns')->where('email', $request->email)->first();

        if (!$intern) {
            return response()->json(['message' => 'Email not found'], 404);
        }

        DB::table('interns')->where('email', $request->email)->update([
            'password' => Hash::make($request->password),
        ]);

        Cache::forget('intern_password_reset_' . $request->email);

        return response()->json(['message' => 'Password reset successfully']);
    }
}
