<?php

namespace App\Http\Controllers;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Mail\AdminDeletionCode;
use Illuminate\Support\Facades\Mail;

class AdminController extends Controller
{
    public function index()
    {
        $admins = Admin::all();

        return view('admins.index', compact('admins'));
    }

    public function show($id)
    {
        $admin = Admin::findOrFail($id);

        return view('admins.show', compact('admin'));
    }

    public function create()
    {
        return view('admins.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'unique:Admin,Username'],
            'email' => ['required', 'email', 'max:150', 'unique:Admin,Email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        Admin::create([
            'Full_Name' => $validated['full_name'],
            'Username' => $validated['username'],
            'Email' => $validated['email'],
            'Password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admins.index')
            ->with('success', 'Admin created successfully!');
    }
    
    public function sendDeletionCode(Request $request)    
    {

        $validated = $request->validate([
        'admin_id' => ['required', 'integer', 'exists:Admin,Admin_ID'],
        ]);

        $admin = Admin::findOrFail($validated['admin_id']);

        if ($admin->isMainAdmin()) {
            return back()->with('error', 'The main administrator cannot be deleted.');
        }

        $mainAdmin = Admin::where('Username', 'admin')->firstOrFail();

        $code = (string) random_int(100000, 999999);

        cache()->put(
            'admin_deletion_code_' . $admin->Admin_ID,
            Hash::make($code),
            now()->addMinutes(5)
        );


        Mail::to($mainAdmin->Email)->send(
            new AdminDeletionCode($code)
        );

        return back()->with([
            'verification_sent' => true,
            'verification_email' => $mainAdmin->Email,
        ]);  
    }


    public function destroy($id)
    {
        $admin = Admin::findOrFail($id);

        // Prevent deleting the main admin
        if ($admin->isMainAdmin()) {
            return redirect()->route('admins.index')
            ->with('error', 'The main administrator cannot be deleted.');
        }

        // Prevent deleting admins with existing records
      if ($admin->bloodRequests()->exists()) {
            return redirect()->route('admins.index')
            ->with('error', 'This admin has existing blood requests and cannot be deleted.');
        }

        if ($admin->bloodDonations()->exists()) {
            return redirect()->route('admins.index')
            ->with('error', 'This admin has existing blood donations and cannot be deleted.');
        }

        $admin->delete();

        return redirect()->route('admins.index')
            ->with('success', 'Admin deleted successfully!');
    }

    public function verifyDeletion(Request $request)
    {
        $validated = $request->validate([
        'code' => ['required', 'digits:6'],
        'admin_id' => ['required', 'integer', 'exists:Admin,Admin_ID'],
        ]);

        $storedCode = cache()->get(
            'admin_deletion_code_' . $validated['admin_id']
        );    
    
        if (!$storedCode) {
            return back()->with('error', 'The verification code has expired. Please request a new one.');
        }

        if (!Hash::check($validated['code'], $storedCode)) {
            $mainAdmin = Admin::where('Username', 'admin')->firstOrFail();

            return back()->with([
                'error' => 'Invalid verification code. Please try again.',
                'verification_email' => $mainAdmin->Email,
            ]);
    }

        cache()->forget(
        'admin_deletion_code_' . $validated['admin_id']
        );

        return $this->destroy($validated['admin_id']);
    }

    public function cancelDeletion(Request $request)
    {
        $validated = $request->validate([
            'admin_id' => ['required', 'integer', 'exists:Admin,Admin_ID'],
        ]);
        $admin = Admin::findOrFail($validated['admin_id']);

        if ($admin->isMainAdmin()) {
            return redirect()->route('admins.index')
                ->with('error', 'Invalid cancellation request.');
        }

        cache()->forget(
            'admin_deletion_code_' . $validated['admin_id']
        );

        return redirect()->route('admins.index')
            ->with('success', 'Admin deletion cancelled.');
    }
}
