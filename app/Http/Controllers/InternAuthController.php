<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Intern;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class InternAuthController extends Controller
{
    //  Register แบบ Local
    public function register(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|string|email|unique:interns',
            'password' => 'required|string|min:8',
        ]);

        $intern = Intern::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'application_id' => uniqid('APP-'),
            'provider'   => 'local',
            'status'     => 'pending',
        ]);

        return response()->json(['message' => 'Intern registered successfully', 'intern' => $intern], 201);
    }

    //  Login แบบ Local
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|string|email',
            'password' => 'required|string'
        ]);

        $intern = Intern::where('email', $request->email)->first();

        if (!$intern || !Hash::check($request->password, $intern->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        Auth::login($intern); // หรือ generate token แทนถ้าใช้ Sanctum/JWT

        return response()->json(['message' => 'Login successful', 'intern' => $intern]);
    }

    //  Social Login (Google/Facebook)
    public function socialLogin(Request $request)
    {
        $request->validate([
            'provider'     => 'required|in:google,facebook',
            'provider_id'  => 'required|string',
            'email'        => 'required|email',
            'first_name'   => 'required|string',
            'last_name'    => 'required|string',
            'avatar_url'   => 'nullable|string'
        ]);

        $intern = Intern::firstOrCreate(
            [
                'provider'    => $request->provider,
                'provider_id' => $request->provider_id
            ],
            [
                'first_name'     => $request->first_name,
                'last_name'      => $request->last_name,
                'email'          => $request->email,
                'application_id' => uniqid('APP-'),
                'status'         => 'pending',
                'avatar_url'     => $request->avatar_url,
            ]
        );

        // Auth::login($intern); // หรือ generate token

        return response()->json(['message' => 'Social login successful', 'intern' => $intern]);
    }

    
}
