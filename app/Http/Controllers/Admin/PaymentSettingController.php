<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\PaymentSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class PaymentSettingController extends Controller
{
    /**
     * Show the main Payment Gateway settings page (gateway selector + Flutterwave settings).
     */
    public function index()
    {
        $activeGateway = PaymentSetting::getActiveGateway();

        // Flutterwave data
        $mode = PaymentSetting::getMode();
        $test_public_key = PaymentSetting::get('flutterwave_test_public_key', env('FLUTTERWAVE_TEST_PUBLIC_KEY', env('FLUTTERWAVE_PUBLIC_KEY', '')));
        $test_secret_key = PaymentSetting::get('flutterwave_test_secret_key', env('FLUTTERWAVE_TEST_SECRET_KEY', env('FLUTTERWAVE_SECRET_KEY', '')));
        $test_encryption_key = PaymentSetting::get('flutterwave_test_encryption_key', env('FLUTTERWAVE_TEST_ENCRYPTION_KEY', env('FLUTTERWAVE_ENCRYPTION_KEY', '')));

        $live_public_key = PaymentSetting::get('flutterwave_live_public_key', env('FLUTTERWAVE_LIVE_PUBLIC_KEY', ''));
        $live_secret_key = PaymentSetting::get('flutterwave_live_secret_key', env('FLUTTERWAVE_LIVE_SECRET_KEY', ''));
        $live_encryption_key = PaymentSetting::get('flutterwave_live_encryption_key', env('FLUTTERWAVE_LIVE_ENCRYPTION_KEY', ''));

        $active_public_key = PaymentSetting::getPublicKey();
        $is_live = PaymentSetting::isLiveMode();

        // Check if .env is currently synced
        $envPublicKey = env('FLUTTERWAVE_PUBLIC_KEY');
        $is_env_synced = ($envPublicKey === $active_public_key);

        return view('admin.payment_settings.index', compact(
            'activeGateway',
            'mode',
            'test_public_key',
            'test_secret_key',
            'test_encryption_key',
            'live_public_key',
            'live_secret_key',
            'live_encryption_key',
            'active_public_key',
            'is_live',
            'is_env_synced'
        ));
    }

    /**
     * Update all Flutterwave keys and active mode, syncing directly to .env.
     */
    public function update(Request $request)
    {
        $request->validate([
            'flutterwave_mode'                => 'required|in:test,live',
            'flutterwave_test_public_key'     => 'nullable|string|max:255',
            'flutterwave_test_secret_key'     => 'nullable|string|max:255',
            'flutterwave_test_encryption_key' => 'nullable|string|max:255',
            'flutterwave_live_public_key'     => 'nullable|string|max:255',
            'flutterwave_live_secret_key'     => 'nullable|string|max:255',
            'flutterwave_live_encryption_key' => 'nullable|string|max:255',
        ]);

        $mode = $request->input('flutterwave_mode');
        PaymentSetting::set('flutterwave_mode', $mode);
        PaymentSetting::set('flutterwave_test_public_key', trim($request->input('flutterwave_test_public_key', '')));
        PaymentSetting::set('flutterwave_test_secret_key', trim($request->input('flutterwave_test_secret_key', '')));
        PaymentSetting::set('flutterwave_test_encryption_key', trim($request->input('flutterwave_test_encryption_key', '')));
        PaymentSetting::set('flutterwave_live_public_key', trim($request->input('flutterwave_live_public_key', '')));
        PaymentSetting::set('flutterwave_live_secret_key', trim($request->input('flutterwave_live_secret_key', '')));
        PaymentSetting::set('flutterwave_live_encryption_key', trim($request->input('flutterwave_live_encryption_key', '')));

        // Write directly into .env
        PaymentSetting::syncToEnv();

        $modeLabel = ($mode === 'live') ? 'LIVE (Production)' : 'TEST (Sandbox)';

        return redirect()->route('admin.payment-settings.index')
            ->with('success', "Flutterwave settings updated and synced to .env successfully! Currently active mode: {$modeLabel}.");
    }

    /**
     * Quick toggle to alternate between Test and Live mode for Flutterwave.
     */
    public function toggleMode(Request $request)
    {
        if ($request->isMethod('get')) {
            return redirect()->route('admin.payment-settings.index');
        }

        $currentMode = PaymentSetting::getMode();
        $targetMode = ($currentMode === 'live') ? 'test' : 'live';

        // Check if switching to live and live keys are empty
        if ($targetMode === 'live') {
            $livePub = PaymentSetting::get('flutterwave_live_public_key');
            if (empty($livePub)) {
                $msg = 'Cannot switch to Live mode yet: Please configure your Live Public Key and Secret Key first.';
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => $msg], 422);
                }
                return back()->with('error', $msg);
            }
        }

        PaymentSetting::set('flutterwave_mode', $targetMode);
        PaymentSetting::syncToEnv();

        $label = ($targetMode === 'live') ? 'LIVE (Production)' : 'TEST (Sandbox)';
        $msg = "Flutterwave environment switched to {$label} and synced to .env successfully!";

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'mode' => $targetMode,
                'active_public_key' => PaymentSetting::getPublicKey(),
            ]);
        }

        return back()->with('success', $msg);
    }

    // ─────────────────────────────────────────────────────────────
    //  ACTIVE GATEWAY SWITCHING
    // ─────────────────────────────────────────────────────────────

    /**
     * Switch the active payment gateway between Flutterwave and Alexpay.
     */
    public function switchGateway(Request $request)
    {
        $request->validate([
            'gateway' => 'required|in:flutterwave,alexpay',
        ]);

        $gateway = $request->input('gateway');

        // Verify the target gateway has keys configured
        if ($gateway === 'alexpay') {
            $pubKey = PaymentSetting::getAlexpayPublicKey();
            $secKey = PaymentSetting::getAlexpaySecretKey();
            if (empty($pubKey) || empty($secKey)) {
                $msg = 'Cannot switch to Alexpay: Please configure your Alexpay Public Key and Secret Key first.';
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => $msg], 422);
                }
                return back()->with('error', $msg);
            }
        } elseif ($gateway === 'flutterwave') {
            $pubKey = PaymentSetting::getPublicKey();
            if (empty($pubKey)) {
                $msg = 'Cannot switch to Flutterwave: Please configure your Flutterwave Public Key first.';
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => $msg], 422);
                }
                return back()->with('error', $msg);
            }
        }

        PaymentSetting::set('active_payment_gateway', $gateway);
        PaymentSetting::syncToEnv();

        $gatewayLabel = ($gateway === 'alexpay') ? 'Alexpay' : 'Flutterwave';
        $msg = "Active payment gateway switched to {$gatewayLabel} and synced to .env successfully!";

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'gateway' => $gateway,
            ]);
        }

        return back()->with('success', $msg);
    }

    // ─────────────────────────────────────────────────────────────
    //  ALEXPAY SETTINGS
    // ─────────────────────────────────────────────────────────────

    /**
     * Show the Alexpay payment gateway settings.
     */
    public function alexpayIndex()
    {
        $activeGateway = PaymentSetting::getActiveGateway();
        $alexpayMode = PaymentSetting::getAlexpayMode();

        $alexpay_test_public_key = PaymentSetting::get('alexpay_test_public_key', env('ALEXPAY_TEST_PUBLIC_KEY', ''));
        $alexpay_test_secret_key = PaymentSetting::get('alexpay_test_secret_key', env('ALEXPAY_TEST_SECRET_KEY', ''));

        $alexpay_live_public_key = PaymentSetting::get('alexpay_live_public_key', env('ALEXPAY_LIVE_PUBLIC_KEY', ''));
        $alexpay_live_secret_key = PaymentSetting::get('alexpay_live_secret_key', env('ALEXPAY_LIVE_SECRET_KEY', ''));

        $alexpay_api_base_url = PaymentSetting::getAlexpayApiBaseUrl();
        $alexpay_active_public_key = PaymentSetting::getAlexpayPublicKey();
        $alexpay_is_live = PaymentSetting::isAlexpayLiveMode();

        return view('admin.payment_settings.alexpay', compact(
            'activeGateway',
            'alexpayMode',
            'alexpay_test_public_key',
            'alexpay_test_secret_key',
            'alexpay_live_public_key',
            'alexpay_live_secret_key',
            'alexpay_api_base_url',
            'alexpay_active_public_key',
            'alexpay_is_live'
        ));
    }

    /**
     * Update Alexpay keys and mode, syncing directly to .env.
     */
    public function alexpayUpdate(Request $request)
    {
        $request->validate([
            'alexpay_mode'              => 'required|in:test,live',
            'alexpay_test_public_key'   => 'nullable|string|max:255',
            'alexpay_test_secret_key'   => 'nullable|string|max:255',
            'alexpay_live_public_key'   => 'nullable|string|max:255',
            'alexpay_live_secret_key'   => 'nullable|string|max:255',
            'alexpay_api_base_url'      => 'nullable|string|url|max:500',
        ]);

        $mode = $request->input('alexpay_mode');
        PaymentSetting::set('alexpay_mode', $mode);
        PaymentSetting::set('alexpay_test_public_key', trim($request->input('alexpay_test_public_key', '')));
        PaymentSetting::set('alexpay_test_secret_key', trim($request->input('alexpay_test_secret_key', '')));
        PaymentSetting::set('alexpay_live_public_key', trim($request->input('alexpay_live_public_key', '')));
        PaymentSetting::set('alexpay_live_secret_key', trim($request->input('alexpay_live_secret_key', '')));

        if ($request->filled('alexpay_api_base_url')) {
            PaymentSetting::set('alexpay_api_base_url', trim($request->input('alexpay_api_base_url')));
        }

        // Write directly into .env
        PaymentSetting::syncToEnv();

        $modeLabel = ($mode === 'live') ? 'LIVE (Production)' : 'TEST (Sandbox)';

        return redirect()->route('admin.payment-settings.alexpay')
            ->with('success', "Alexpay settings updated and synced to .env successfully! Currently active mode: {$modeLabel}.");
    }

    /**
     * Quick toggle Alexpay mode between Test and Live.
     */
    public function alexpayToggleMode(Request $request)
    {
        if ($request->isMethod('get')) {
            return redirect()->route('admin.payment-settings.alexpay');
        }

        $currentMode = PaymentSetting::getAlexpayMode();
        $targetMode = ($currentMode === 'live') ? 'test' : 'live';

        if ($targetMode === 'live') {
            $livePub = PaymentSetting::get('alexpay_live_public_key');
            $liveSec = PaymentSetting::get('alexpay_live_secret_key');
            if (empty($livePub) || empty($liveSec)) {
                $msg = 'Cannot switch to Live mode yet: Please configure your Alexpay Live Public Key and Secret Key first.';
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => $msg], 422);
                }
                return back()->with('error', $msg);
            }
        }

        PaymentSetting::set('alexpay_mode', $targetMode);
        PaymentSetting::syncToEnv();

        $label = ($targetMode === 'live') ? 'LIVE (Production)' : 'TEST (Sandbox)';
        $msg = "Alexpay environment switched to {$label} and synced to .env successfully!";

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'mode' => $targetMode,
                'active_public_key' => PaymentSetting::getAlexpayPublicKey(),
            ]);
        }

        return back()->with('success', $msg);
    }
}
