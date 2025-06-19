<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\Intern;
use App\Models\HrAccount;
use App\Models\Application;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SocialLoginController extends Controller
{
    // === GOOGLE ===
    public function redirectToGoogle(Request $request)
    {
        session(['social_login_role' => $request->role]);
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')->stateless()->user();

        $role = session('social_login_role', 'intern');

        if ($role === 'intern') {
            $user = Intern::firstOrCreate(
                ['email' => $googleUser->getEmail()],
                [
                    'first_name'   => $googleUser->getName(),
                    'last_name'    => '',
                    'provider'     => 'google',
                    'provider_id'  => $googleUser->getId(),
                ]
            );

            //  โหลด avatar ใหม่จาก Google
            $imageContent = file_get_contents($googleUser->getAvatar());
            $filename = 'avatars/' . uniqid() . '.jpg';
            Storage::disk('public')->put($filename, $imageContent);

            //  ลบรูปเก่าออกจาก storage ถ้ามี
            if ($user->avatar_url && Storage::disk('public')->exists(str_replace('/storage/', '', $user->avatar_url))) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $user->avatar_url));
            }

            //  บันทึกรูปใหม่ลง avatar_url
            $user->avatar_url = 'storage/' . $filename;
            $user->save();

            Auth::guard('intern')->login($user);

            //  ตรวจสอบว่า intern มี application ที่ status = 'success' หรือไม่
            $hasSuccessApplication = Application::where('intern_id', $user->id)
                ->whereNotNull('application_id')
                ->where('status', 'success')
                ->exists();

            if ($hasSuccessApplication) {
                return redirect()->route('intern.dashboard.after_approve.onboard.home');
            } else {
                return redirect()->route('intern.dashboard.before_approve.home');
            }
        } else if ($role === 'hr') {
            $user = HrAccount::firstOrCreate(
                ['email' => $googleUser->getEmail()],
                [
                    'first_name'   => $googleUser->getName(),
                    'last_name'    => '',
                    'provider'     => 'google',
                    'provider_id'  => $googleUser->getId(),
                    'avatar_url'   => $googleUser->getAvatar(),
                ]
            );
            Auth::guard('hr')->login($user);
            return redirect()->route('hr.dashboard');
        }

        return redirect('/login')->withErrors('Invalid role.');
    }



    // === FACEBOOK ===
    public function redirectToFacebook(Request $request)
    {
        session(['social_login_role' => $request->role]);
        return Socialite::driver('facebook')->redirect();
    }

    public function handleFacebookCallback()
    {
        $facebookUser = Socialite::driver('facebook')->stateless()->user();

        $role = session('social_login_role', 'intern'); // ค่า default = intern

        if ($role === 'intern') {
            $user = Intern::updateOrCreate(
                ['email' => $facebookUser->getEmail()],
                [
                    'first_name'  => $facebookUser->getName(),
                    'last_name'   => '',
                    'provider'    => 'facebook',
                    'provider_id' => $facebookUser->getId(),
                ]
            );

            //  โหลด avatar ใหม่จาก Facebook
            $imageContent = file_get_contents($facebookUser->getAvatar());
            $filename = 'avatars/' . uniqid() . '.jpg';
            Storage::disk('public')->put($filename, $imageContent);

            //  ลบรูปเก่า (ถ้ามี)
            if ($user->avatar_url && Storage::disk('public')->exists(str_replace('storage/', '', $user->avatar_url))) {
                Storage::disk('public')->delete(str_replace('storage/', '', $user->avatar_url));
            }

            //  อัปเดต avatar_url
            $user->avatar_url = 'storage/' . $filename;
            $user->save();

            Auth::guard('intern')->login($user);

            //  ตรวจสอบว่า intern มี application ที่ status = 'success' หรือไม่
            $hasSuccessApplication = Application::where('intern_id', $user->id)
                ->whereNotNull('application_id')
                ->where('status', 'success')
                ->exists();

            if ($hasSuccessApplication) {
                return redirect()->route('intern.dashboard.after_approve.onboard.home');
            } else {
                return redirect()->route('intern.dashboard.before_approve.home');
            }
        } elseif ($role === 'hr') {
            $user = HrAccount::firstOrCreate(
                ['email' => $facebookUser->getEmail()],
                [
                    'first_name'  => $facebookUser->getName(),
                    'last_name'   => '',
                    'password'    => Hash::make(uniqid()),
                    'provider'    => 'facebook',
                    'provider_id' => $facebookUser->getId(),
                    'avatar_url'  => $facebookUser->getAvatar(),
                ]
            );

            Auth::guard('hr')->login($user);
            return redirect()->route('hr.dashboard');
        }

        return redirect('/login')->withErrors('Invalid role.');
    }
}
