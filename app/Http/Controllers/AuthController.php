<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use App\Mail\AdminLoginCode;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

       $admin = Admin::where('Username', $validated['username'])->first();

        if (!$admin) {
            return redirect()->route('login')
                ->withErrors(['login' => 'There is no user with this username.'])
                ->withInput();

        } elseif (!Hash::check($validated['password'], $admin->Password)) {

            return redirect()->route('login')
                ->withErrors(['login' => 'Incorrect password.'])
                ->withInput();

        } else {

            if ($admin->isMainAdmin()) {

                    $code = random_int(100000, 999999);

                    Cache::put(
                        'main_admin_login_code_' . $admin->Admin_ID,
                        Hash::make($code),
                        now()->addMinutes(5)
                    );

                    Mail::to($admin->Email)->send(new AdminLoginCode($code));

                    $request->session()->put('pending_main_admin_id', $admin->Admin_ID);

                    return redirect()->route('login')->with([
                        'show_main_admin_verification' => true,
                        'verification_email' => $admin->Email,
                    ]);
                } 
                $request->session()->regenerate();
                $request->session()->put('username', $admin->Username);
                $request->session()->put('admin_id', $admin->Admin_ID);
                $request->session()->put('logged_in', true);

                return redirect()->intended('/')
                    ->with('success', 'Login successful!');
            }
    }

    public function verifyMainAdmin(Request $request)
    {
        $request->validate([
            'code' => 'required|digits:6',
        ]);

        $adminId = $request->session()->get('pending_main_admin_id');

        if (!$adminId) {
            return redirect()->route('login')
                ->withErrors(['code' => 'Your verification session has expired. Please log in again.']);
        }

        $storedCode = Cache::get('main_admin_login_code_' . $adminId);

        if (!$storedCode || !Hash::check($request->code, $storedCode)) {
            return redirect()->route('login')->with([
                'show_main_admin_verification' => true,
                'verification_email' => Admin::find($adminId)?->Email,
            ])->withErrors([
                'code' => 'Invalid or expired verification code.',
            ]);
        }

        $admin = Admin::find($adminId);

        if (!$admin || !$admin->isMainAdmin()) {
            return redirect()->route('login')
                ->withErrors(['login' => 'Invalid verification request.']);
        }

        Cache::forget('main_admin_login_code_' . $adminId);

        $request->session()->regenerate();

        $request->session()->put('username', $admin->Username);
        $request->session()->put('admin_id', $admin->Admin_ID);
        $request->session()->put('logged_in', true);

        $request->session()->forget('pending_main_admin_id');

        return redirect()->intended('/')
            ->with('success', 'Login successful!');
    }


    public function cancelMainAdminVerification(Request $request)
    {
        $adminId = $request->session()->get('pending_main_admin_id');

        if ($adminId) {
            Cache::forget('main_admin_login_code_' . $adminId);
        }

        $request->session()->forget('pending_main_admin_id');

        return redirect()->route('login')
            ->with('error', 'Main Admin login verification cancelled.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('logged_in');
        $request->session()->forget('username');
        $request->session()->forget('admin_id');

        return redirect()->route('login');
    }
}
