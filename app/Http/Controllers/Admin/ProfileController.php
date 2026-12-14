<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\User;
use App\AdminTwoFactorCode;

class ProfileController extends Controller
{
    /**
     * Show the admin profile management page.
     */
    public function index()
    {
        $admin = Auth::user();
        $twoFactorEnabled = AdminTwoFactorCode::isEnabled();
        return view('admin.profile.index', compact('admin', 'twoFactorEnabled'));
    }

    /**
     * Update the admin's personal profile information.
     */
    public function updateProfile(Request $request)
    {
        $admin = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'lname' => 'nullable|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $admin->id,
            'phone' => 'nullable|string|max:40',
            'country' => 'nullable|string|max:100',
        ]);

        $admin->name = $request->name;
        $admin->lname = $request->lname;
        $admin->email = $request->email;
        $admin->phone = $request->phone;
        $admin->country = $request->country;
        $admin->save();

        return redirect()->route('admin.profile.index')
            ->with('success', 'Admin profile information updated successfully.');
    }

    /**
     * Update the admin's security password.
     */
    public function updatePassword(Request $request)
    {
        $admin = Auth::user();

        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if (!Hash::check($request->current_password, $admin->password)) {
            return redirect()->back()
                ->withErrors(['current_password' => 'The provided current password does not match our records.'])
                ->withInput();
        }

        $admin->password = Hash::make($request->password);
        $admin->save();

        return redirect()->route('admin.profile.index')
            ->with('success', 'Security password changed successfully.');
    }

    /**
     * Enable or disable Admin Two-Factor Authentication globally.
     */
    public function updateTwoFactor(Request $request)
    {
        $enabled = $request->input('admin_2fa_enabled') === '1' || $request->boolean('admin_2fa_enabled');
        AdminTwoFactorCode::setEnabled($enabled);

        if ($enabled) {
            session(['admin_2fa_verified' => true]);
        } else {
            session()->forget(['admin_2fa_pending', 'admin_2fa_dev_code']);
        }

        return redirect()->to(route('admin.profile.index') . '#two-factor-auth')
            ->with('success', $enabled
                ? 'Admin Two-Factor Authentication has been enabled.'
                : 'Admin Two-Factor Authentication has been disabled.');
    }
}
