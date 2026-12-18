<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\RegistrationSetting;
use App\Services\AdwoaLegalAssistantService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdwoaSettingController extends Controller
{
    public function index()
    {
        abort_unless(Auth::check() && Auth::user()->isSuperAdmin(), 403, 'Only the Main Super Admin can manage Adwoa Chatbot settings.');

        return view('admin.adwoa_settings.index', [
            'adwoa_enabled' => AdwoaLegalAssistantService::isEnabled(),
            'adwoa_guest_daily_quota' => AdwoaLegalAssistantService::guestDailyQuota(),
            'has_external_llm' => AdwoaLegalAssistantService::hasExternalLlmConfigured(),
            'llm_provider' => strtolower((string) config('services.adwoa.provider', 'auto')),
        ]);
    }

    public function update(Request $request)
    {
        abort_unless(Auth::check() && Auth::user()->isSuperAdmin(), 403, 'Only the Main Super Admin can manage Adwoa Chatbot settings.');

        $validated = $request->validate([
            'adwoa_guest_daily_quota' => 'required|integer|min:' . AdwoaLegalAssistantService::MIN_GUEST_DAILY_QUOTA . '|max:' . AdwoaLegalAssistantService::MAX_GUEST_DAILY_QUOTA,
        ]);

        $enabled = $request->has('adwoa_enabled') ? '1' : '0';

        RegistrationSetting::set(AdwoaLegalAssistantService::SETTING_ENABLED_KEY, $enabled);
        RegistrationSetting::set(AdwoaLegalAssistantService::SETTING_GUEST_QUOTA_KEY, (string) $validated['adwoa_guest_daily_quota']);

        $statusLabel = $enabled === '1' ? 'enabled and visible across the platform' : 'disabled and hidden from the platform';

        return redirect()
            ->route('admin.adwoa-settings.index')
            ->with('success', "Adwoa AI Chatbot is now {$statusLabel}. Guest daily quota is set to {$validated['adwoa_guest_daily_quota']} question(s)/day.");
    }
}
