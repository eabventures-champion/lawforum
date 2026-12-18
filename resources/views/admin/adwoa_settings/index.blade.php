@extends('layouts.admin')

@section('title', 'Adwoa AI Chatbot Settings')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Adwoa AI Legal Chatbot</h1>
        <p class="page-subtitle">Control platform-wide visibility of Adwoa and manage the daily question quota for guest visitors. Signed-in users have unlimited access.</p>
    </div>
</div>

{{-- Status Overview Strip --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div class="card-table" style="padding: 18px 20px; display: flex; align-items: center; gap: 14px;">
        <div style="width: 42px; height: 42px; border-radius: 11px; background: {{ $adwoa_enabled ? 'rgba(16, 185, 129, 0.14)' : 'rgba(239, 68, 68, 0.14)' }}; display: flex; align-items: center; justify-content: center;">
            <i class="fa-solid fa-gavel" style="color: {{ $adwoa_enabled ? '#10b981' : '#ef4444' }}; font-size: 18px;"></i>
        </div>
        <div>
            <div style="font-size: 12px; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.05em;">Platform Status</div>
            <div style="font-size: 16px; font-weight: 700; color: {{ $adwoa_enabled ? '#10b981' : '#ef4444' }}; margin-top: 2px;">
                {{ $adwoa_enabled ? 'Active & Visible' : 'Disabled & Hidden' }}
            </div>
        </div>
    </div>

    <div class="card-table" style="padding: 18px 20px; display: flex; align-items: center; gap: 14px;">
        <div style="width: 42px; height: 42px; border-radius: 11px; background: rgba(59, 130, 246, 0.12); display: flex; align-items: center; justify-content: center;">
            <i class="fa-solid fa-user-clock" style="color: #3b82f6; font-size: 18px;"></i>
        </div>
        <div>
            <div style="font-size: 12px; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.05em;">Guest Daily Quota</div>
            <div style="font-size: 16px; font-weight: 700; color: var(--text-primary); margin-top: 2px;">
                {{ $adwoa_guest_daily_quota }} Question{{ $adwoa_guest_daily_quota === 1 ? '' : 's' }} / Day
            </div>
        </div>
    </div>

    <div class="card-table" style="padding: 18px 20px; display: flex; align-items: center; gap: 14px;">
        <div style="width: 42px; height: 42px; border-radius: 11px; background: rgba(245, 158, 11, 0.14); display: flex; align-items: center; justify-content: center;">
            <i class="fa-solid fa-infinity" style="color: #f59e0b; font-size: 18px;"></i>
        </div>
        <div>
            <div style="font-size: 12px; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.05em;">Registered Users</div>
            <div style="font-size: 16px; font-weight: 700; color: var(--text-primary); margin-top: 2px;">Unlimited Daily Access</div>
        </div>
    </div>

    <div class="card-table" style="padding: 18px 20px; display: flex; align-items: center; gap: 14px;">
        <div style="width: 42px; height: 42px; border-radius: 11px; background: rgba(139, 92, 246, 0.14); display: flex; align-items: center; justify-content: center;">
            <i class="fa-solid fa-scale-balanced" style="color: #8b5cf6; font-size: 18px;"></i>
        </div>
        <div>
            <div style="font-size: 12px; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.05em;">Knowledge Engine</div>
            <div style="font-size: 14px; font-weight: 700; color: var(--text-primary); margin-top: 2px;">
                Platform Legal DB{{ $has_external_llm ? ' + ' . strtoupper($llm_provider) . ' LLM' : '' }}
            </div>
        </div>
    </div>
</div>

<div class="card-table" style="padding: 32px;">
    <form action="{{ route('admin.adwoa-settings.update') }}" method="POST">
        @csrf

        {{-- Enable / Disable Toggle --}}
        <div style="margin-bottom: 28px; display: flex; align-items: center; justify-content: space-between; max-width: 600px; padding: 20px 24px; background: var(--bg-secondary); border: 1px solid var(--border-color); border-radius: 14px; gap: 16px;">
            <div style="display: flex; align-items: center; gap: 14px;">
                <div style="width: 46px; height: 46px; border-radius: 12px; background: rgba(16, 185, 129, 0.12); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i class="fa-solid fa-robot" style="color: #10b981; font-size: 20px;"></i>
                </div>
                <div>
                    <div style="font-size: 15px; font-weight: 600; color: var(--text-primary);">Show Adwoa Chatbot on Platform</div>
                    <div style="font-size: 13px; color: var(--text-secondary); margin-top: 3px;">
                        When disabled, Adwoa's bottom-right gavel launcher is hidden across the entire site and chat requests are blocked.
                    </div>
                </div>
            </div>
            <label style="position: relative; display: inline-block; width: 52px; height: 28px; cursor: pointer; flex-shrink: 0;">
                <input type="checkbox" name="adwoa_enabled" value="1" {{ $adwoa_enabled ? 'checked' : '' }} style="opacity: 0; width: 0; height: 0;">
                <span style="position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: {{ $adwoa_enabled ? '#10b981' : '#374151' }}; transition: 0.3s; border-radius: 28px;" onclick="
                    const cb = this.previousElementSibling;
                    setTimeout(() => {
                        this.style.backgroundColor = cb.checked ? '#10b981' : '#374151';
                        const dot = this.querySelector('span');
                        dot.style.transform = cb.checked ? 'translateX(24px)' : 'translateX(0)';
                    }, 10);
                ">
                    <span style="position: absolute; content: ''; height: 22px; width: 22px; left: 3px; bottom: 3px; background-color: white; transition: 0.3s; border-radius: 50%; transform: {{ $adwoa_enabled ? 'translateX(24px)' : 'translateX(0)' }};"></span>
                </span>
            </label>
        </div>

        {{-- Guest Daily Quota Setting --}}
        <div style="margin-bottom: 28px; max-width: 600px; padding: 20px 24px; background: var(--bg-secondary); border: 1px solid var(--border-color); border-radius: 14px;">
            <label for="adwoa_guest_daily_quota" style="display: block; font-size: 15px; font-weight: 600; color: var(--text-primary); margin-bottom: 6px;">
                Guest Daily Question Quota
            </label>
            <p style="font-size: 13px; color: var(--text-secondary); margin: 0 0 14px;">
                Maximum number of questions an unauthenticated guest visitor can ask Adwoa per calendar day before being prompted to sign up or log in. Allowed range: {{ \App\Services\AdwoaLegalAssistantService::MIN_GUEST_DAILY_QUOTA }}–{{ \App\Services\AdwoaLegalAssistantService::MAX_GUEST_DAILY_QUOTA }}.
            </p>
            <div style="display: flex; align-items: center; gap: 12px;">
                <input
                    type="number"
                    id="adwoa_guest_daily_quota"
                    name="adwoa_guest_daily_quota"
                    value="{{ old('adwoa_guest_daily_quota', $adwoa_guest_daily_quota) }}"
                    min="{{ \App\Services\AdwoaLegalAssistantService::MIN_GUEST_DAILY_QUOTA }}"
                    max="{{ \App\Services\AdwoaLegalAssistantService::MAX_GUEST_DAILY_QUOTA }}"
                    required
                    style="width: 120px; padding: 10px 14px; border-radius: 10px; border: 1px solid var(--border-color); background: var(--bg-card); color: var(--text-primary); font-size: 15px; font-weight: 700;"
                >
                <span style="font-size: 13px; color: var(--text-secondary);">questions per guest per day (tracked by IP &amp; browser cookie)</span>
            </div>
            @error('adwoa_guest_daily_quota')
                <div style="color: #ef4444; font-size: 13px; margin-top: 8px;">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" style="background: #10b981; color: #fff; border: none; padding: 12px 28px; border-radius: 10px; font-size: 14px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-floppy-disk"></i>
            Save Adwoa Settings
        </button>
    </form>
</div>
@endsection
