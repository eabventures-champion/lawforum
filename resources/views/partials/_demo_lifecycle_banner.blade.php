@php
    $dlUser = auth()->user();
    $dlStatus = isset($demoLifecycleStatus)
        ? $demoLifecycleStatus
        : ($dlUser ? \App\Services\DemoLifecycleService::evaluateUser($dlUser) : ['phase' => 'none']);
    $dlPhase = $dlStatus['phase'] ?? 'none';
    $dlDaysLeft = (int) ($dlStatus['days_left'] ?? 0);
    $dlExtDays = (int) ($dlStatus['extension_days'] ?? 15);
    $dlEndDate = $dlStatus['end_date'] ?? null;
@endphp

@if(in_array($dlPhase, ['demo_expiring_soon', 'extension_active', 'extension_expiring_soon', 'extension_expired'], true))
    @php
        $bannerBg = '#f0fdfa';
        $bannerBorder = '#99f6e4';
        $bannerAccent = '#0f766e';
        $bannerTitle = '';
        $bannerText = '';
        $bannerBtn = 'View Premium Plan';

        if ($dlPhase === 'demo_expiring_soon') {
            $bannerBg = '#fffbeb';
            $bannerBorder = '#fde68a';
            $bannerAccent = '#b45309';
            $bannerTitle = "Demo Duration Expiring in {$dlDaysLeft} " . ($dlDaysLeft === 1 ? 'Day' : 'Days');
            $bannerText = "Your Demo Duration ends on " . ($dlEndDate ? $dlEndDate->format('M d, Y') : 'soon') . ". Your {$dlExtDays}-day Extension Duration will activate automatically upon expiry, or you can subscribe to the Premium Plan anytime.";
        } elseif ($dlPhase === 'extension_active') {
            $bannerBg = '#eff6ff';
            $bannerBorder = '#bfdbfe';
            $bannerAccent = '#1d4ed8';
            $bannerTitle = "Extension Duration Active ({$dlDaysLeft} " . ($dlDaysLeft === 1 ? 'Day' : 'Days') . ' Remaining)';
            $bannerText = "Your Demo Duration has ended and your {$dlExtDays}-day Extension Duration is active until " . ($dlEndDate ? $dlEndDate->format('M d, Y') : 'soon') . '.';
            $bannerBtn = 'Explore Premium Plan';
        } elseif ($dlPhase === 'extension_expiring_soon') {
            $bannerBg = '#fef2f2';
            $bannerBorder = '#fecaca';
            $bannerAccent = '#b91c1c';
            $bannerTitle = "Extension Duration Expiring in {$dlDaysLeft} " . ($dlDaysLeft === 1 ? 'Day' : 'Days');
            $bannerText = "Your Extension Duration ends on " . ($dlEndDate ? $dlEndDate->format('M d, Y') : 'soon') . '. Your account will not be suspended — subscribe to the Premium Plan to keep uninterrupted access & team collaboration.';
            $bannerBtn = 'Subscribe to Premium';
        } elseif ($dlPhase === 'extension_expired') {
            $bannerBg = '#f5f3ff';
            $bannerBorder = '#ddd6fe';
            $bannerAccent = '#6d28d9';
            $bannerTitle = 'Demo Extension Ended — Subscribe to Premium Plan';
            $bannerText = 'Your Extension Duration has ended. Your account remains active and is NOT suspended — the next step is to subscribe to the Premium Plan to continue full research & team collaboration.';
            $bannerBtn = 'Subscribe to Premium Plan';
        }
    @endphp
    <div style="background: {{ $bannerBg }}; border: 1px solid {{ $bannerBorder }}; border-left: 4px solid {{ $bannerAccent }}; border-radius: 14px; padding: 14px 18px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px; box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);">
        <div style="display: flex; align-items: flex-start; gap: 12px; flex: 1 1 320px; min-width: 0;">
            <div style="width: 38px; height: 38px; border-radius: 10px; background: #ffffff; border: 1px solid {{ $bannerBorder }}; color: {{ $bannerAccent }}; display: inline-flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                <i class="fa-solid {{ $dlPhase === 'extension_expired' ? 'fa-crown' : 'fa-clock-rotate-left' }}"></i>
            </div>
            <div>
                <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 2px;">{{ $bannerTitle }}</div>
                <div style="font-size: 13px; color: #334155; line-height: 1.5;">{{ $bannerText }}</div>
            </div>
        </div>
        <a href="{{ route('subscription.index', ['plan' => 'premium']) }}" style="display: inline-flex; align-items: center; gap: 7px; padding: 10px 18px; border-radius: 10px; background: {{ $bannerAccent }}; color: #ffffff !important; font-size: 13px; font-weight: 700; text-decoration: none !important; white-space: nowrap; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12);">
            <span>{{ $bannerBtn }}</span>
            <i class="fa-solid fa-arrow-right" style="font-size: 11px;"></i>
        </a>
    </div>
@endif
