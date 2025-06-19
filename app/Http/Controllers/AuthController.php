<?php
// AuthController.php
namespace App\Http\Controllers;

use App\Models\HrAccount;
use App\Models\Intern;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{


    public function register(Request $request)
    {


        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:hr_accounts',
            'password' => 'required|string|min:8',
        ]);

        // Create a new HR account
        $hrAccount = HrAccount::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Hash the password
            'subscription_type' => 'free', // Default subscription type
            'subscription_active' => true, // Subscription is active by default
        ]);


        // Log in the user after registration
        Auth::guard('hr')->login($hrAccount);
        session(['hr_name' => $hrAccount->first_name . ' ' . $hrAccount->last_name]);
        return redirect()->route('hr.login'); // Redirect to HR dashboard
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8',
        ]);

        // Use the correct guard (hr guard defined in config/auth.php)
        if (Auth::guard('hr')->attempt([
            'email' => $request->email,
            'password' => $request->password
        ])) {
            $hrAccount = Auth::guard('hr')->user();
            session(['hr_name' => $hrAccount->first_name . ' ' . $hrAccount->last_name]);
            return redirect()->route('hr.dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    // === INTERN REGISTER ===
    public function internRegister(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|string|email|max:255|unique:interns,email',
            'password'   => [
                'required',
                'string',
                'min:8',
                'regex:/[a-z]/',      // ตัวพิมพ์เล็ก
                'regex:/[A-Z]/',      // ตัวพิมพ์ใหญ่
                'regex:/[0-9]/',      // ตัวเลข
                'regex:/[@$!%*?&#^()\-_=+{}[\]:;"\'<>,.~]/', // อักขระพิเศษ
            ],
        ], [
            'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.',
            'email.unique' => 'This email has already been registered.',
        ]);


        $existing = Intern::where('email', $request->email)->first();

        if ($existing) {
            if ($existing->password) {
                // มี email และมี password แล้ว ➔ ห้ามสมัคร
                return back()->withErrors(['email' => 'This email has already been registered.']);
            } else {
                // มี email แต่ยังไม่มี password ➔ อัปเดตข้อมูล
                $existing->update([
                    'first_name' => $request->first_name,
                    'last_name'  => $request->last_name,
                    'password'   => Hash::make($request->password),
                ]);
                Auth::guard('intern')->login($existing);
                return redirect()->route('intern.registration.success');
            }
        }

        // ไม่มี email นี้ ➔ สร้างใหม่
        $intern = Intern::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
        ]);

        Auth::guard('intern')->login($intern);
        return redirect()->route('intern.registration.success');
    }

    // === INTERN LOGIN ===
    public function internLogin(Request $request)
    {
        $request->validate([
            'email'    => 'required|string|email|max:255',
            'password' => 'required|string|min:8',
        ]);

        $remember = $request->has('remember');

        if (Auth::guard('intern')->attempt([
            'email'    => $request->email,
            'password' => $request->password
        ], $remember)) {
            $intern = Auth::guard('intern')->user();

            session(['intern_name' => $intern->first_name . ' ' . $intern->last_name]);

            // 🔍 ตรวจสอบ application ของ intern ว่ามี application_id และ status success หรือไม่
            $hasSuccessApplication = Application::where('intern_id', $intern->id)
                ->whereNotNull('application_id')
                ->where('status', 'success')
                ->exists();

            if ($hasSuccessApplication) {
                return redirect()->route('intern.dashboard.after_approve.onboard.home');
            } else {
                return redirect()->route('intern.dashboard.before_approve.home');
            }
        }

        return back()->withErrors(['email' => 'Invalid Intern credentials'])->onlyInput('email');
    }
}
