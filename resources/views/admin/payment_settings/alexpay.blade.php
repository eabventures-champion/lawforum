@extends('layouts.admin')

@section('title', 'Payment Gateway (Alexpay) Settings')

@section('content')
{{-- ACTIVE GATEWAY SELECTOR --}}
<div class="card-table" style="padding: 20px 24px; margin-bottom: 24px; border-radius: 16px; background: linear-gradient(135deg, rgba(13, 20, 38, 0.7), rgba(8, 12, 28, 0.85)); border: 1px solid rgba(139, 92, 246, 0.3);">
    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
        <div style="display: flex; align-items: center; gap: 14px;">
            <div style="width: 42px; height: 42px; border-radius: 12px; background: rgba(139, 92, 246, 0.15); border: 1px solid rgba(139, 92, 246, 0.3); display: flex; align-items: center; justify-content: center; font-size: 18px; color: #a78bfa; flex-shrink: 0;">
                <i class="fa-solid fa-shuffle"></i>
            </div>
            <div>
                <div style="font-size: 14px; font-weight: 700; color: #fff; margin-bottom: 3px;">Active Payment Gateway</div>
                <div style="font-size: 12.5px; color: var(--text-secondary);">
                    Currently processing payments via:
                    <strong style="color: {{ $activeGateway === 'alexpay' ? '#a78bfa' : '#60a5fa' }};">
                        {{ $activeGateway === 'alexpay' ? 'Alexpay' : 'Flutterwave' }}
                    </strong>
                </div>
            </div>
        </div>
        <div style="display: flex; align-items: center; gap: 10px;">
            @if($activeGateway === 'alexpay')
                <span style="display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 100px; font-size: 12px; font-weight: 700; background: rgba(139, 92, 246, 0.15); color: #a78bfa; border: 1px solid rgba(139, 92, 246, 0.35);">
                    <span style="width: 8px; height: 8px; border-radius: 50%; background: #8b5cf6; box-shadow: 0 0 10px #8b5cf6;"></span>
                    Alexpay Active
                </span>
                <form action="{{ route('admin.payment-settings.switch-gateway') }}" method="POST" style="margin: 0;" id="switchToFlutterwaveForm">
                    @csrf
                    <input type="hidden" name="gateway" value="flutterwave">
                    <button type="button" onclick="confirmSwitchGateway('Flutterwave', 'switchToFlutterwaveForm')" class="btn" style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; border-radius: 10px; font-size: 12px; font-weight: 700; cursor: pointer; background: rgba(59, 130, 246, 0.15); border: 1px solid rgba(59, 130, 246, 0.4); color: #60a5fa; transition: all 0.2s ease;">
                        <i class="fa-solid fa-repeat"></i> Switch to Flutterwave
                    </button>
                </form>
            @else
                <span style="display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 100px; font-size: 12px; font-weight: 700; background: rgba(59, 130, 246, 0.15); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.35);">
                    <span style="width: 8px; height: 8px; border-radius: 50%; background: #3b82f6; box-shadow: 0 0 10px #3b82f6;"></span>
                    Flutterwave Active
                </span>
                <form action="{{ route('admin.payment-settings.switch-gateway') }}" method="POST" style="margin: 0;" id="switchToAlexpayForm">
                    @csrf
                    <input type="hidden" name="gateway" value="alexpay">
                    <button type="button" onclick="confirmSwitchGateway('Alexpay', 'switchToAlexpayForm')" class="btn" style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; border-radius: 10px; font-size: 12px; font-weight: 700; cursor: pointer; background: rgba(139, 92, 246, 0.15); border: 1px solid rgba(139, 92, 246, 0.4); color: #a78bfa; transition: all 0.2s ease;">
                        <i class="fa-solid fa-repeat"></i> Switch to Alexpay
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>

<div class="page-header" style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px; margin-bottom: 24px;">
    <div>
        <h1 class="page-title" style="display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-wallet" style="color: #8b5cf6; font-size: 24px;"></i>
            Payment Gateway (Alexpay) Settings
        </h1>
        <p class="page-subtitle">Configure Live and Test Alexpay credentials and alternate between environments. Changes update the database and sync directly to your <code>.env</code> file.</p>
    </div>
    <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
        <!-- Quick Mode Indicator Pill -->
        <span style="display: inline-flex; align-items: center; gap: 7px; padding: 7px 14px; border-radius: 100px; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; {{ $alexpayMode === 'live' ? 'background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.35);' : 'background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.35);' }}">
            <span style="width: 8px; height: 8px; border-radius: 50%; background: {{ $alexpayMode === 'live' ? '#10b981' : '#f59e0b' }}; box-shadow: 0 0 10px {{ $alexpayMode === 'live' ? '#10b981' : '#f59e0b' }};"></span>
            {{ $alexpayMode === 'live' ? 'Live Mode Active' : 'Test Mode Active' }}
        </span>

        <!-- Quick 1-Click Alternate Mode Button -->
        <button type="button" id="quickToggleModeBtn" onclick="toggleAlexpayMode()" class="btn" style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer; transition: all 0.2s ease; {{ $alexpayMode === 'live' ? 'background: rgba(245, 158, 11, 0.15); border: 1px solid rgba(245, 158, 11, 0.4); color: #fbbf24;' : 'background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.4); color: #34d399;' }}">
            <i class="fa-solid fa-repeat"></i>
            <span>Switch to {{ $alexpayMode === 'live' ? 'Test Mode' : 'Live Mode' }}</span>
        </button>

        <a href="{{ route('admin.payment-settings.index') }}" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; border-radius: 10px; background: rgba(255, 255, 255, 0.05); border: 1px solid var(--border-color); color: var(--text-primary); text-decoration: none; font-size: 13px; font-weight: 600;">
            <i class="fa-solid fa-credit-card"></i> Flutterwave Settings
        </a>
    </div>
</div>

<!-- Active Gateway Status Overview Banner -->
<div class="card-table" style="padding: 20px 24px; margin-bottom: 24px; border-radius: 16px; background: linear-gradient(135deg, rgba(13, 20, 38, 0.7), rgba(8, 12, 28, 0.85)); border: 1px solid {{ $alexpayMode === 'live' ? 'rgba(16, 185, 129, 0.3)' : 'rgba(245, 158, 11, 0.3)' }};">
    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
        <div style="display: flex; align-items: center; gap: 16px;">
            <div style="width: 48px; height: 48px; border-radius: 14px; background: {{ $alexpayMode === 'live' ? 'rgba(16, 185, 129, 0.15)' : 'rgba(245, 158, 11, 0.15)' }}; border: 1px solid {{ $alexpayMode === 'live' ? 'rgba(16, 185, 129, 0.3)' : 'rgba(245, 158, 11, 0.3)' }}; display: flex; align-items: center; justify-content: center; font-size: 20px; color: {{ $alexpayMode === 'live' ? '#34d399' : '#fbbf24' }}; flex-shrink: 0;">
                <i class="fa-solid {{ $alexpayMode === 'live' ? 'fa-bolt' : 'fa-flask' }}"></i>
            </div>
            <div>
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                    <span style="font-size: 15px; font-weight: 700; color: #fff;">
                        Active Environment: {{ $alexpayMode === 'live' ? 'Live / Production Mode' : 'Test / Sandbox Mode' }}
                    </span>
                    <span style="font-size: 11px; padding: 2px 8px; border-radius: 6px; font-weight: 700; background: rgba(59, 130, 246, 0.15); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.3);">
                        <i class="fa-solid fa-file-code" style="font-size: 10px; margin-right: 4px;"></i> .env Synced
                    </span>
                </div>
                <div style="font-size: 13px; color: var(--text-secondary); display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                    <span>Active Public Key:</span>
                    <code style="background: rgba(0, 0, 0, 0.4); color: {{ $alexpayMode === 'live' ? '#34d399' : '#fbbf24' }}; padding: 3px 8px; border-radius: 6px; font-size: 12px; font-family: monospace;">
                        {{ $alexpay_active_public_key ?: 'No public key configured' }}
                    </code>
                    @if($alexpay_active_public_key)
                    <button type="button" onclick="navigator.clipboard.writeText('{{ $alexpay_active_public_key }}'); this.innerText='Copied!'; setTimeout(() => this.innerText='Copy', 1500);" style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.15); color: #cbd5e1; font-size: 11px; padding: 2px 8px; border-radius: 5px; cursor: pointer;">
                        Copy
                    </button>
                    @endif
                </div>
            </div>
        </div>

        <div style="display: flex; align-items: center; gap: 8px;">
            <span style="font-size: 12px; color: var(--text-secondary);">
                {{ $alexpayMode === 'live' ? 'Real payments will be charged' : 'Simulated dummy test payments only' }}
            </span>
        </div>
    </div>
</div>

<form action="{{ route('admin.payment-settings.alexpay.update') }}" method="POST" id="alexpaySettingsForm">
    @csrf

    {{-- SECTION 1: ENVIRONMENT MODE SELECTOR --}}
    <div class="card-table" style="padding: 28px; margin-bottom: 28px; border-radius: 16px;">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 14px;">
            <div style="width: 36px; height: 36px; border-radius: 10px; background: rgba(139, 92, 246, 0.15); display: flex; align-items: center; justify-content: center; color: #8b5cf6;">
                <i class="fa-solid fa-toggle-on" style="font-size: 16px;"></i>
            </div>
            <div>
                <h3 style="color: #fff; font-size: 16px; font-weight: 700; margin: 0;">Select Active Environment</h3>
                <p style="color: var(--text-secondary); font-size: 12.5px; margin: 2px 0 0;">Alternate between Test and Live credentials. The selected mode's keys will be written to <code>ALEXPAY_*</code> variables in your <code>.env</code>.</p>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px; margin-bottom: 12px;">
            <!-- Option 1: Test Mode Card -->
            <label class="mode-card {{ $alexpayMode === 'test' ? 'selected' : '' }}" style="display: block; position: relative; padding: 22px 24px; border-radius: 14px; background: rgba(255, 255, 255, 0.02); border: 2px solid {{ $alexpayMode === 'test' ? '#f59e0b' : 'rgba(255, 255, 255, 0.08)' }}; cursor: pointer; transition: all 0.25s ease;" id="modeCardTest">
                <input type="radio" name="alexpay_mode" value="test" {{ $alexpayMode === 'test' ? 'checked' : '' }} style="position: absolute; opacity: 0; pointer-events: none;" onchange="updateModeSelection('test')">
                <div style="display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 12px;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 36px; height: 36px; border-radius: 10px; background: rgba(245, 158, 11, 0.15); color: #fbbf24; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                            <i class="fa-solid fa-flask"></i>
                        </div>
                        <div>
                            <div style="font-size: 16px; font-weight: 700; color: #fff;">Test Mode (Sandbox)</div>
                            <span style="font-size: 11.5px; color: #fbbf24; font-weight: 600;">Safe Testing Environment</span>
                        </div>
                    </div>
                    <span class="mode-radio-dot" style="width: 20px; height: 20px; border-radius: 50%; border: 2px solid {{ $alexpayMode === 'test' ? '#f59e0b' : '#64748b' }}; display: flex; align-items: center; justify-content: center;">
                        <span style="width: 10px; height: 10px; border-radius: 50%; background: #f59e0b; display: {{ $alexpayMode === 'test' ? 'block' : 'none' }};" id="radioDotTest"></span>
                    </span>
                </div>
                <p style="font-size: 13px; color: var(--text-secondary); line-height: 1.5; margin: 0;">
                    Uses Alexpay Test API credentials. Transactions are simulated and no actual money will be debited or deposited.
                </p>
            </label>

            <!-- Option 2: Live Mode Card -->
            <label class="mode-card {{ $alexpayMode === 'live' ? 'selected' : '' }}" style="display: block; position: relative; padding: 22px 24px; border-radius: 14px; background: rgba(255, 255, 255, 0.02); border: 2px solid {{ $alexpayMode === 'live' ? '#10b981' : 'rgba(255, 255, 255, 0.08)' }}; cursor: pointer; transition: all 0.25s ease;" id="modeCardLive">
                <input type="radio" name="alexpay_mode" value="live" {{ $alexpayMode === 'live' ? 'checked' : '' }} style="position: absolute; opacity: 0; pointer-events: none;" onchange="updateModeSelection('live')">
                <div style="display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 12px;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 36px; height: 36px; border-radius: 10px; background: rgba(16, 185, 129, 0.15); color: #34d399; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                            <i class="fa-solid fa-bolt"></i>
                        </div>
                        <div>
                            <div style="font-size: 16px; font-weight: 700; color: #fff;">Live Mode (Production)</div>
                            <span style="font-size: 11.5px; color: #34d399; font-weight: 600;">Real Payment Gateway</span>
                        </div>
                    </div>
                    <span class="mode-radio-dot" style="width: 20px; height: 20px; border-radius: 50%; border: 2px solid {{ $alexpayMode === 'live' ? '#10b981' : '#64748b' }}; display: flex; align-items: center; justify-content: center;">
                        <span style="width: 10px; height: 10px; border-radius: 50%; background: #10b981; display: {{ $alexpayMode === 'live' ? 'block' : 'none' }};" id="radioDotLive"></span>
                    </span>
                </div>
                <p style="font-size: 13px; color: var(--text-secondary); line-height: 1.5; margin: 0;">
                    Uses Alexpay Live API credentials. Processes real customer payments via Mobile Money (MTN, Vodafone, AirtelTigo) and Card.
                </p>
            </label>
        </div>
    </div>

    {{-- SECTION 2: TEST CREDENTIALS (SANDBOX) --}}
    <div class="card-table" style="padding: 28px; margin-bottom: 28px; border-radius: 16px; border-left: 4px solid #f59e0b;">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 14px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 10px; background: rgba(245, 158, 11, 0.15); display: flex; align-items: center; justify-content: center; color: #fbbf24;">
                    <i class="fa-solid fa-flask" style="font-size: 16px;"></i>
                </div>
                <div>
                    <h3 style="color: #fff; font-size: 16px; font-weight: 700; margin: 0;">Test Credentials (Sandbox Keys)</h3>
                    <p style="color: var(--text-secondary); font-size: 12.5px; margin: 2px 0 0;">Obtained from your Alexpay Merchant Dashboard while in Test Mode.</p>
                </div>
            </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 18px;">
            <!-- Test Public Key -->
            <div>
                <label style="display: block; font-size: 13.5px; font-weight: 600; color: var(--text-primary); margin-bottom: 8px;">
                    <i class="fa-solid fa-key" style="color: #f59e0b; margin-right: 6px;"></i>
                    Test Public Key (ALEXPAY_TEST_PUBLIC_KEY)
                </label>
                <div style="position: relative;">
                    <input type="text" name="alexpay_test_public_key" value="{{ old('alexpay_test_public_key', $alexpay_test_public_key) }}" placeholder="Your Alexpay test public key" style="width: 100%; padding: 12px 16px; background: var(--bg-secondary); border: 1px solid var(--border-color); border-radius: 10px; color: var(--text-primary); font-size: 13.5px; font-family: monospace; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#f59e0b'" onblur="this.style.borderColor='var(--border-color)'">
                </div>
            </div>

            <!-- Test Secret Key -->
            <div>
                <label style="display: block; font-size: 13.5px; font-weight: 600; color: var(--text-primary); margin-bottom: 8px;">
                    <i class="fa-solid fa-lock" style="color: #f59e0b; margin-right: 6px;"></i>
                    Test Secret Key (ALEXPAY_TEST_SECRET_KEY)
                </label>
                <div style="position: relative;">
                    <input type="password" id="field_test_secret" name="alexpay_test_secret_key" value="{{ old('alexpay_test_secret_key', $alexpay_test_secret_key) }}" placeholder="Your Alexpay test secret key" style="width: 100%; padding: 12px 48px 12px 16px; background: var(--bg-secondary); border: 1px solid var(--border-color); border-radius: 10px; color: var(--text-primary); font-size: 13.5px; font-family: monospace; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#f59e0b'" onblur="this.style.borderColor='var(--border-color)'">
                    <button type="button" onclick="togglePasswordVisibility('field_test_secret', this)" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #94a3b8; cursor: pointer; padding: 6px;">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- SECTION 3: LIVE CREDENTIALS (PRODUCTION) --}}
    <div class="card-table" style="padding: 28px; margin-bottom: 28px; border-radius: 16px; border-left: 4px solid #10b981;">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 14px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 10px; background: rgba(16, 185, 129, 0.15); display: flex; align-items: center; justify-content: center; color: #34d399;">
                    <i class="fa-solid fa-bolt" style="font-size: 16px;"></i>
                </div>
                <div>
                    <h3 style="color: #fff; font-size: 16px; font-weight: 700; margin: 0;">Live Credentials (Production Keys)</h3>
                    <p style="color: var(--text-secondary); font-size: 12.5px; margin: 2px 0 0;">Obtained from your live verified Alexpay merchant account.</p>
                </div>
            </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 18px;">
            <!-- Live Public Key -->
            <div>
                <label style="display: block; font-size: 13.5px; font-weight: 600; color: var(--text-primary); margin-bottom: 8px;">
                    <i class="fa-solid fa-key" style="color: #10b981; margin-right: 6px;"></i>
                    Live Public Key (ALEXPAY_LIVE_PUBLIC_KEY)
                </label>
                <div style="position: relative;">
                    <input type="text" name="alexpay_live_public_key" value="{{ old('alexpay_live_public_key', $alexpay_live_public_key) }}" placeholder="Your Alexpay live public key" style="width: 100%; padding: 12px 16px; background: var(--bg-secondary); border: 1px solid var(--border-color); border-radius: 10px; color: var(--text-primary); font-size: 13.5px; font-family: monospace; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#10b981'" onblur="this.style.borderColor='var(--border-color)'">
                </div>
                <small style="display: block; color: var(--text-secondary); margin-top: 6px;">
                    Live public key sent as <code>public-key</code> header in Alexpay API requests.
                </small>
            </div>

            <!-- Live Secret Key -->
            <div>
                <label style="display: block; font-size: 13.5px; font-weight: 600; color: var(--text-primary); margin-bottom: 8px;">
                    <i class="fa-solid fa-lock" style="color: #10b981; margin-right: 6px;"></i>
                    Live Secret Key (ALEXPAY_LIVE_SECRET_KEY)
                </label>
                <div style="position: relative;">
                    <input type="password" id="field_live_secret" name="alexpay_live_secret_key" value="{{ old('alexpay_live_secret_key', $alexpay_live_secret_key) }}" placeholder="Your Alexpay live secret key" style="width: 100%; padding: 12px 48px 12px 16px; background: var(--bg-secondary); border: 1px solid var(--border-color); border-radius: 10px; color: var(--text-primary); font-size: 13.5px; font-family: monospace; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#10b981'" onblur="this.style.borderColor='var(--border-color)'">
                    <button type="button" onclick="togglePasswordVisibility('field_live_secret', this)" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #94a3b8; cursor: pointer; padding: 6px;">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
                <small style="display: block; color: var(--text-secondary); margin-top: 6px;">
                    Secret key sent as <code>secret-key</code> header to verify payment callbacks and transactions.
                </small>
            </div>
        </div>
    </div>

    {{-- SECTION 4: API BASE URL --}}
    <div class="card-table" style="padding: 28px; margin-bottom: 28px; border-radius: 16px; border-left: 4px solid #8b5cf6;">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 14px;">
            <div style="width: 36px; height: 36px; border-radius: 10px; background: rgba(139, 92, 246, 0.15); display: flex; align-items: center; justify-content: center; color: #a78bfa;">
                <i class="fa-solid fa-globe" style="font-size: 16px;"></i>
            </div>
            <div>
                <h3 style="color: #fff; font-size: 16px; font-weight: 700; margin: 0;">API Configuration</h3>
                <p style="color: var(--text-secondary); font-size: 12.5px; margin: 2px 0 0;">The base URL for all Alexpay API requests. Usually you don't need to change this.</p>
            </div>
        </div>

        <div>
            <label style="display: block; font-size: 13.5px; font-weight: 600; color: var(--text-primary); margin-bottom: 8px;">
                <i class="fa-solid fa-link" style="color: #8b5cf6; margin-right: 6px;"></i>
                API Base URL (ALEXPAY_API_BASE_URL)
            </label>
            <input type="text" name="alexpay_api_base_url" value="{{ old('alexpay_api_base_url', $alexpay_api_base_url) }}" placeholder="https://api.alexpay.com/" style="width: 100%; padding: 12px 16px; background: var(--bg-secondary); border: 1px solid var(--border-color); border-radius: 10px; color: var(--text-primary); font-size: 13.5px; font-family: monospace; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#8b5cf6'" onblur="this.style.borderColor='var(--border-color)'">
        </div>
    </div>

    <!-- Integration Information -->
    <div class="card-table" style="padding: 24px 28px; margin-bottom: 28px; border-radius: 16px; background: rgba(139, 92, 246, 0.04); border: 1px solid rgba(139, 92, 246, 0.18);">
        <div style="display: flex; gap: 14px; align-items: flex-start;">
            <div style="width: 36px; height: 36px; border-radius: 10px; background: rgba(139, 92, 246, 0.15); color: #a78bfa; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                <i class="fa-solid fa-circle-info"></i>
            </div>
            <div style="flex: 1;">
                <h4 style="color: #fff; font-size: 14.5px; font-weight: 700; margin: 0 0 6px;">How Alexpay Payment Flow Works:</h4>
                <ul style="color: var(--text-secondary); font-size: 13px; line-height: 1.7; margin: 0; padding-left: 20px;">
                    <li>Alexpay uses a <strong>redirect-based</strong> payment flow. When a user subscribes, they are redirected to the Alexpay checkout page.</li>
                    <li>After payment (success or failure), the user is redirected back to the platform where the payment is verified via API.</li>
                    <li>Both <strong>public-key</strong> and <strong>secret-key</strong> are sent as request headers (not in the body).</li>
                    <li>Alexpay supports <strong>Mobile Money</strong> (MTN, Vodafone, AirtelTigo) and <strong>Card</strong> payments.</li>
                    <li>A <strong>webhook URL</strong> is automatically sent with each payment for server-to-server confirmation.</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Save Button Floating Action Bar -->
    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px; padding: 18px 24px; background: rgba(8, 12, 28, 0.95); border: 1px solid var(--border-color); border-radius: 16px; position: sticky; bottom: 20px; z-index: 50; backdrop-filter: blur(12px);">
        <div style="display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-circle-check" style="color: #10b981; font-size: 15px;"></i>
            <span style="font-size: 13px; color: var(--text-secondary);">Saving will automatically update the database and write the active keys into <code>.env</code>.</span>
        </div>
        <button type="submit" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 28px; border-radius: 10px; background: #8b5cf6; color: #fff; font-size: 14px; font-weight: 700; border: none; cursor: pointer; box-shadow: 0 4px 14px rgba(139, 92, 246, 0.35); transition: all 0.2s ease;">
            <i class="fa-solid fa-floppy-disk"></i>
            <span>Save & Sync to .env</span>
        </button>
    </div>
</form>

<script>
    function updateModeSelection(mode) {
        const cardTest = document.getElementById('modeCardTest');
        const cardLive = document.getElementById('modeCardLive');
        const dotTest = document.getElementById('radioDotTest');
        const dotLive = document.getElementById('radioDotLive');

        if (mode === 'test') {
            cardTest.style.borderColor = '#f59e0b';
            cardLive.style.borderColor = 'rgba(255, 255, 255, 0.08)';
            dotTest.style.display = 'block';
            dotLive.style.display = 'none';
        } else {
            cardLive.style.borderColor = '#10b981';
            cardTest.style.borderColor = 'rgba(255, 255, 255, 0.08)';
            dotLive.style.display = 'block';
            dotTest.style.display = 'none';
        }
    }

    function togglePasswordVisibility(fieldId, btn) {
        const input = document.getElementById(fieldId);
        if (!input) return;
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    function toggleAlexpayMode() {
        const isLive = '{{ $alexpayMode }}' === 'live';
        const targetLabel = isLive ? 'Test (Sandbox)' : 'Live (Production)';

        if (!confirm('Are you sure you want to alternate to ' + targetLabel + ' mode? This will sync your .env file.')) {
            return;
        }

        const btn = document.getElementById('quickToggleModeBtn');
        btn.disabled = true;
        btn.style.opacity = '0.7';
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Switching...';

        fetch('{{ route("admin.payment-settings.alexpay.toggle-mode") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(async response => {
            const data = await response.json();
            if (!response.ok || !data.success) {
                alert(data.message || 'Error alternating mode.');
                btn.disabled = false;
                btn.style.opacity = '1';
                btn.innerHTML = '<i class="fa-solid fa-repeat"></i> Switch to ' + (isLive ? 'Test Mode' : 'Live Mode');
                return;
            }
            window.location.href = '{{ route("admin.payment-settings.alexpay") }}';
        })
        .catch(() => {
            setTimeout(() => {
                window.location.href = '{{ route("admin.payment-settings.alexpay") }}';
            }, 800);
        });
    }

    function confirmSwitchGateway(gatewayName, formId) {
        if (!confirm('Are you sure you want to switch the active payment gateway to ' + gatewayName + '? All new subscription payments will be processed through ' + gatewayName + '.')) {
            return;
        }
        document.getElementById(formId).submit();
    }
</script>
@endsection
