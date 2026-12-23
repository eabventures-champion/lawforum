<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\RegistrationSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FooterContactSettingController extends Controller
{
    public function index()
    {
        abort_unless(Auth::check() && Auth::user()->isSuperAdmin(), 403, 'Only the Main Super Admin can manage Footer Contact settings.');

        return view('admin.footer_contact.index', [
            'footer_contact_visible' => RegistrationSetting::isFooterContactVisible(),
            'footer_contact_phone' => RegistrationSetting::getFooterContactPhone(),
            'footer_contact_active' => RegistrationSetting::shouldDisplayFooterContact(),
        ]);
    }

    public function update(Request $request)
    {
        abort_unless(Auth::check() && Auth::user()->isSuperAdmin(), 403, 'Only the Main Super Admin can manage Footer Contact settings.');

        $validated = $request->validate([
            'footer_contact_phone' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+\-\s().]*$/'],
        ], [
            'footer_contact_phone.regex' => 'Please enter a valid phone number using digits, spaces, +, -, or parentheses.',
        ]);

        $visible = $request->has('footer_contact_us_visible');
        $phone = trim((string) ($validated['footer_contact_phone'] ?? ''));
        $sanitized = (string) preg_replace('/(?!^\+)[^\d]/', '', $phone);

        if ($visible && !preg_match('/\d{7,}/', $sanitized)) {
            return redirect()
                ->route('admin.footer-contact.index')
                ->withErrors([
                    'footer_contact_phone' => 'Please enter a valid contact phone number (at least 7 digits) before showing Contact Us in the footer.',
                ])
                ->withInput();
        }

        if (!$visible && $phone !== '' && !preg_match('/\d{7,}/', $sanitized)) {
            return redirect()
                ->route('admin.footer-contact.index')
                ->withErrors([
                    'footer_contact_phone' => 'Please enter a valid contact phone number (at least 7 digits), or leave it blank to clear.',
                ])
                ->withInput();
        }

        RegistrationSetting::set(RegistrationSetting::FOOTER_CONTACT_VISIBLE_KEY, $visible ? '1' : '0');
        RegistrationSetting::set(RegistrationSetting::FOOTER_CONTACT_PHONE_KEY, $phone);

        $message = $visible
            ? "Footer Contact Us is now visible on the homepage using {$phone}."
            : 'Footer Contact Us is now hidden from the homepage.';

        return redirect()
            ->route('admin.footer-contact.index')
            ->with('success', $message);
    }
}
