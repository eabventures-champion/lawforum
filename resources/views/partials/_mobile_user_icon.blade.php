{{-- Mobile User Role Status Icon Badge (Authenticated Users & Active Guests Only) --}}
@if(Auth::check() || request()->cookie('guest_access'))
@php
    $roleIcon = 'fa-user-secret';
    $roleBg = 'rgba(16, 185, 129, 0.15)';
    $roleColor = '#10b981';
    $roleBorder = 'rgba(16, 185, 129, 0.3)';
    $roleTitle = 'Guest User';
    $roleLink = 'javascript:void(0);';
    $roleOnClick = 'onclick="openLoginModal()"';

    if (Auth::check()) {
        $roleOnClick = '';
        $userType = Auth::user()->user_type;
        $roleLink = '/home';
        if (Auth::user()->isAdmin()) {
            $roleIcon = 'fa-shield-halved';
            $roleBg = 'rgba(239, 68, 68, 0.15)';
            $roleColor = '#f87171';
            $roleBorder = 'rgba(239, 68, 68, 0.3)';
            $roleTitle = 'Administrator';
            $roleLink = '/admin';
        } elseif ($userType === 'student') {
            $roleIcon = 'fa-graduation-cap';
            $roleBg = 'rgba(59, 130, 246, 0.15)';
            $roleColor = '#60a5fa';
            $roleBorder = 'rgba(59, 130, 246, 0.3)';
            $roleTitle = 'Student User';
        } elseif ($userType === 'lawyer') {
            $roleIcon = 'fa-gavel';
            $roleBg = 'rgba(15, 118, 110, 0.15)';
            $roleColor = '#0f766e';
            $roleBorder = 'rgba(15, 118, 110, 0.3)';
            $roleTitle = 'Lawyer User';
        } elseif ($userType === 'researcher') {
            $roleIcon = 'fa-microscope';
            $roleBg = 'rgba(139, 92, 246, 0.15)';
            $roleColor = '#a78bfa';
            $roleBorder = 'rgba(139, 92, 246, 0.3)';
            $roleTitle = 'Researcher User';
        } else {
            $roleIcon = 'fa-circle-user';
            $roleBg = 'rgba(59, 130, 246, 0.15)';
            $roleColor = '#60a5fa';
            $roleBorder = 'rgba(59, 130, 246, 0.3)';
            $roleTitle = Auth::user()->name;
        }
    }
@endphp

<a href="{{ $roleLink }}" {!! $roleOnClick !!} class="mobile-user-role-badge" title="{{ $roleTitle }}" style="background: {{ $roleBg }}; color: {{ $roleColor }}; border: 1px solid {{ $roleBorder }}; cursor: pointer;">
    <i class="fa-solid {{ $roleIcon }}"></i>
</a>
@endif
