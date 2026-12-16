@if(session()->has('impersonated_by'))
@php
    $impersonatedUser = auth()->user();
    $impersonator = \App\User::find(session('impersonated_by'));
    $impersonatorIsSuper = $impersonator && $impersonator->isSuperAdmin();
    $impersonatedDemo = ($impersonatorIsSuper && $impersonatedUser && !$impersonatedUser->isAdmin())
        ? $impersonatedUser->getDemoDurationInfo()
        : null;
@endphp
<div class="impersonation-top-banner">
    <div class="impersonation-content">
        <div class="impersonation-icon-box">
            <i class="fa-solid fa-user-secret"></i>
        </div>
        <div class="impersonation-text">
            <span>Admin Impersonation Mode: Currently viewing as <strong>{{ $impersonatedUser->name }} {{ $impersonatedUser->lname }}</strong> ({{ $impersonatedUser->email }})</span>
        </div>
    </div>

    <div class="impersonation-actions-wrap">
        @if($impersonatorIsSuper && $impersonatedDemo)
            <div class="impersonation-demo-controls">
                <span class="impersonation-demo-pill {{ $impersonatedDemo['is_active'] ? 'is-active' : ($impersonatedDemo['is_expired'] ? 'is-expired' : '') }}" title="Demo Status: {{ $impersonatedDemo['label'] }}">
                    <i class="fa-regular fa-clock"></i>
                    @if($impersonatedDemo['is_active'])
                        Demo: {{ $impersonatedDemo['remaining'] }}d left
                    @elseif($impersonatedDemo['is_expired'])
                        Demo Expired
                    @else
                        Demo: 0/{{ $impersonatedDemo['total_days'] }}d
                    @endif
                </span>

                @foreach([7, 15, 30] as $quickDays)
                    <form action="{{ route('impersonate.update-demo') }}" method="POST" style="margin: 0; display: inline;">
                        @csrf
                        <input type="hidden" name="mode" value="add">
                        <input type="hidden" name="days" value="{{ $quickDays }}">
                        <button type="submit" class="btn-demo-quick" title="Add {{ $quickDays }} demo day(s) for {{ $impersonatedUser->name }}">
                            +{{ $quickDays }}d
                        </button>
                    </form>
                @endforeach

                <button type="button" class="btn-demo-quick btn-demo-custom" onclick="openImpersonateDemoModal()" title="Set custom demo duration">
                    <i class="fa-solid fa-sliders" style="font-size: 10px;"></i>
                    <span>Update Demo</span>
                </button>
            </div>
        @endif

        <form action="{{ route('impersonate.leave') }}" method="POST" class="impersonation-form">
            @csrf
            <button type="submit" class="btn-leave-impersonate">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                <span>Exit to Admin Panel</span>
            </button>
        </form>
    </div>
</div>

@if($impersonatorIsSuper && $impersonatedDemo)
<div id="impersonateDemoModal" class="impersonate-demo-modal-overlay" style="display: none;">
    <div class="impersonate-demo-modal-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <h4 style="margin: 0; font-size: 16px; font-weight: 700; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-clock-rotate-left" style="color: #4f46e5;"></i>
                Update Demo Duration
            </h4>
            <button type="button" onclick="closeImpersonateDemoModal()" style="background: transparent; border: none; color: #64748b; font-size: 20px; cursor: pointer; line-height: 1;">&times;</button>
        </div>

        <p style="margin: 0 0 14px 0; font-size: 13px; color: #475569;">
            Account: <strong>{{ $impersonatedUser->name }} {{ $impersonatedUser->lname }}</strong> ({{ $impersonatedUser->email }}) &bull;
            Current: <strong>{{ $impersonatedDemo['is_active'] ? $impersonatedDemo['remaining'] . ' day(s) remaining' : ($impersonatedDemo['is_expired'] ? 'Expired' : 'Not started') }}</strong>
        </p>

        <form action="{{ route('impersonate.update-demo') }}" method="POST">
            @csrf
            <div style="margin-bottom: 12px;">
                <label style="display: block; font-size: 11.5px; font-weight: 700; text-transform: uppercase; color: #334155; margin-bottom: 5px;">Action</label>
                <select name="mode" id="impDemoModeSelect" onchange="toggleImpDaysInput()" style="width: 100%; height: 38px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 0 10px; font-size: 13.5px; color: #0f172a; background: #fff;">
                    <option value="add">Increase / Grant Extra Days (+Days)</option>
                    <option value="set">Set Exact Days Remaining from Today</option>
                    <option value="expire">Expire Demo Immediately</option>
                </select>
            </div>

            <div id="impDemoDaysWrap" style="margin-bottom: 16px;">
                <label style="display: block; font-size: 11.5px; font-weight: 700; text-transform: uppercase; color: #334155; margin-bottom: 5px;">Number of Days</label>
                <input type="number" name="days" id="impDemoDaysInput" value="30" min="1" max="3650" required style="width: 100%; height: 38px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 0 12px; font-size: 14px; color: #0f172a; box-sizing: border-box;">
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 8px;">
                <button type="button" onclick="closeImpersonateDemoModal()" style="height: 36px; padding: 0 14px; border-radius: 8px; border: 1px solid #cbd5e1; background: #f8fafc; color: #334155; font-size: 13px; font-weight: 600; cursor: pointer;">Cancel</button>
                <button type="submit" style="height: 36px; padding: 0 16px; border-radius: 8px; border: none; background: #4f46e5; color: #ffffff; font-size: 13px; font-weight: 600; cursor: pointer;">Save Demo Update</button>
            </div>
        </form>
    </div>
</div>
<script>
    function openImpersonateDemoModal() {
        var el = document.getElementById('impersonateDemoModal');
        if (el) el.style.display = 'flex';
    }
    function closeImpersonateDemoModal() {
        var el = document.getElementById('impersonateDemoModal');
        if (el) el.style.display = 'none';
    }
    function toggleImpDaysInput() {
        var mode = document.getElementById('impDemoModeSelect').value;
        var wrap = document.getElementById('impDemoDaysWrap');
        var input = document.getElementById('impDemoDaysInput');
        if (mode === 'expire') {
            wrap.style.display = 'none';
            input.required = false;
        } else {
            wrap.style.display = 'block';
            input.required = true;
        }
    }
</script>
@endif

<style>
.impersonation-top-banner {
    position: sticky;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 2147483645;
    background: linear-gradient(90deg, #7c3aed 0%, #4f46e5 50%, #2563eb 100%);
    color: #fff;
    padding: 8px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
    box-sizing: border-box;
    gap: 12px;
    font-family: inherit;
    flex-wrap: wrap;
}

.impersonation-content {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    font-weight: 500;
}

.impersonation-icon-box {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    flex-shrink: 0;
}

.impersonation-text {
    line-height: 1.3;
}

.impersonation-actions-wrap {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.impersonation-demo-controls {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(15, 23, 42, 0.28);
    border: 1px solid rgba(255, 255, 255, 0.22);
    padding: 3px 6px;
    border-radius: 9px;
    flex-wrap: wrap;
}

.impersonation-demo-pill {
    font-size: 11.5px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 6px;
    background: rgba(255, 255, 255, 0.14);
    color: #e2e8f0;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    white-space: nowrap;
}

.impersonation-demo-pill.is-active {
    background: rgba(16, 185, 129, 0.24);
    color: #a7f3d0;
}

.impersonation-demo-pill.is-expired {
    background: rgba(239, 68, 68, 0.26);
    color: #fecaca;
}

.btn-demo-quick {
    background: rgba(255, 255, 255, 0.16);
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.28);
    padding: 3px 8px;
    border-radius: 6px;
    font-size: 11.5px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    transition: all 0.15s ease;
    white-space: nowrap;
}

.btn-demo-quick:hover {
    background: rgba(255, 255, 255, 0.3);
}

.btn-demo-custom {
    background: rgba(245, 158, 11, 0.24);
    border-color: rgba(251, 191, 36, 0.55);
    color: #fef3c7;
}

.impersonation-form {
    margin: 0;
    flex-shrink: 0;
}

.btn-leave-impersonate {
    background: rgba(255, 255, 255, 0.95);
    color: #4338ca;
    border: none;
    padding: 5px 14px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s ease;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
}

.btn-leave-impersonate:hover {
    background: #fff;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
}

.impersonate-demo-modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 2147483647;
    background: rgba(15, 23, 42, 0.65);
    backdrop-filter: blur(6px);
    align-items: center;
    justify-content: center;
    padding: 16px;
}

.impersonate-demo-modal-card {
    background: #ffffff;
    border-radius: 14px;
    width: 100%;
    max-width: 420px;
    padding: 22px 24px;
    box-shadow: 0 24px 48px rgba(15, 23, 42, 0.35);
    font-family: inherit;
}

@media (max-width: 768px) {
    .impersonation-top-banner {
        flex-direction: column;
        align-items: flex-start;
        padding: 8px 12px;
        gap: 8px;
    }
    .impersonation-actions-wrap {
        width: 100%;
    }
    .impersonation-form,
    .btn-leave-impersonate {
        width: 100%;
        justify-content: center;
    }
}
</style>
@endif
