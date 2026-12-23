@extends('layouts.admin')

@section('title', 'Footer Contact Settings')

@section('content')
@php
    $checkedVisible = session()->hasOldInput() ? (bool) old('footer_contact_us_visible') : $footer_contact_visible;
@endphp

<div class="page-header">
    <div>
        <h1 class="page-title">Footer Contact Us</h1>
        <p class="page-subtitle">Only the Main Super Admin can show or hide the footer Contact Us phone link and manage the phone number displayed on the homepage.</p>
    </div>
</div>

{{-- Status Overview Strip --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div class="card-table" style="padding: 18px 20px; display: flex; align-items: center; gap: 14px;">
        <div style="width: 42px; height: 42px; border-radius: 11px; background: {{ $footer_contact_active ? 'rgba(16, 185, 129, 0.14)' : 'rgba(239, 68, 68, 0.14)' }}; display: flex; align-items: center; justify-content: center;">
            <i class="fa-solid {{ $footer_contact_active ? 'fa-eye' : 'fa-eye-slash' }}" style="color: {{ $footer_contact_active ? '#10b981' : '#ef4444' }}; font-size: 18px;"></i>
        </div>
        <div>
            <div style="font-size: 12px; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.05em;">Footer Visibility</div>
            <div style="font-size: 16px; font-weight: 700; color: {{ $footer_contact_active ? '#10b981' : '#ef4444' }}; margin-top: 2px;">
                {{ $footer_contact_active ? 'Visible on Homepage' : 'Hidden from Homepage' }}
            </div>
        </div>
    </div>

    <div class="card-table" style="padding: 18px 20px; display: flex; align-items: center; gap: 14px;">
        <div style="width: 42px; height: 42px; border-radius: 11px; background: rgba(56, 189, 248, 0.14); display: flex; align-items: center; justify-content: center;">
            <i class="fa-solid fa-phone" style="color: #38bdf8; font-size: 18px;"></i>
        </div>
        <div>
            <div style="font-size: 12px; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.05em;">Configured Phone Number</div>
            <div style="font-size: 16px; font-weight: 700; color: {{ $footer_contact_phone !== '' ? 'var(--text-primary)' : 'var(--text-secondary)' }}; margin-top: 2px;">
                {{ $footer_contact_phone !== '' ? $footer_contact_phone : 'Not set' }}
            </div>
        </div>
    </div>
</div>

<div class="card-table" style="padding: 32px;">
    <form action="{{ route('admin.footer-contact.update') }}" method="POST">
        @csrf

        {{-- Show / Hide Toggle --}}
        <div style="margin-bottom: 28px; display: flex; align-items: center; justify-content: space-between; max-width: 600px; padding: 20px 24px; background: var(--bg-secondary); border: 1px solid var(--border-color); border-radius: 14px; gap: 16px;">
            <div style="display: flex; align-items: center; gap: 14px;">
                <div style="width: 46px; height: 46px; border-radius: 12px; background: rgba(56, 189, 248, 0.12); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i class="fa-solid fa-phone-volume" style="color: #38bdf8; font-size: 20px;"></i>
                </div>
                <div>
                    <div style="font-size: 15px; font-weight: 600; color: var(--text-primary);">Show "Contact Us" in Footer</div>
                    <div style="font-size: 13px; color: var(--text-secondary); margin-top: 3px;">
                        When disabled, the Contact Us phone link is hidden from the homepage footer. Enable it after entering a valid contact phone number below.
                    </div>
                </div>
            </div>
            <label style="position: relative; display: inline-block; width: 52px; height: 28px; cursor: pointer; flex-shrink: 0;">
                <input
                    type="checkbox"
                    id="footer_contact_us_visible"
                    name="footer_contact_us_visible"
                    value="1"
                    {{ $checkedVisible ? 'checked' : '' }}
                    style="opacity: 0; width: 0; height: 0;"
                    onchange="updateFooterContactToggle(this)"
                >
                <span id="footer-contact-toggle-track" style="position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: {{ $checkedVisible ? '#10b981' : '#374151' }}; transition: 0.3s; border-radius: 28px;">
                    <span id="footer-contact-toggle-knob" style="position: absolute; content: ''; height: 22px; width: 22px; left: 3px; bottom: 3px; background-color: white; transition: 0.3s; border-radius: 50%; transform: {{ $checkedVisible ? 'translateX(24px)' : 'translateX(0)' }};"></span>
                </span>
            </label>
        </div>

        {{-- Phone Number Input --}}
        <div style="margin-bottom: 28px; max-width: 600px; padding: 20px 24px; background: var(--bg-secondary); border: 1px solid var(--border-color); border-radius: 14px;">
            <label for="footer_contact_phone" style="display: block; font-size: 15px; font-weight: 600; color: var(--text-primary); margin-bottom: 6px;">
                Contact Phone Number
            </label>
            <p style="font-size: 13px; color: var(--text-secondary); margin: 0 0 14px;">
                This number powers the <code style="color: #93c5fd;">Contact Us</code> (<code style="color: #93c5fd;">tel:</code>) link in the homepage footer. It is required whenever visibility is turned on.
            </p>
            <input
                type="tel"
                id="footer_contact_phone"
                name="footer_contact_phone"
                value="{{ old('footer_contact_phone', $footer_contact_phone) }}"
                placeholder="e.g. +233 55 068 8597"
                maxlength="40"
                style="width: 100%; max-width: 340px; padding: 11px 14px; border-radius: 10px; border: 1px solid var(--border-color); background: var(--bg-card); color: var(--text-primary); font-size: 15px; font-weight: 600;"
            >
            @error('footer_contact_phone')
                <div style="color: #ef4444; font-size: 13px; margin-top: 8px;">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" style="background: #10b981; color: #fff; border: none; padding: 12px 28px; border-radius: 10px; font-size: 14px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-floppy-disk"></i>
            Save Footer Contact Settings
        </button>
    </form>
</div>

<script>
    function updateFooterContactToggle(checkbox) {
        const track = document.getElementById('footer-contact-toggle-track');
        const knob = document.getElementById('footer-contact-toggle-knob');
        if (!track || !knob) return;
        track.style.backgroundColor = checkbox.checked ? '#10b981' : '#374151';
        knob.style.transform = checkbox.checked ? 'translateX(24px)' : 'translateX(0)';
    }
</script>
@endsection
