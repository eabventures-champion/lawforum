{{-- Shared mobile nav-auth links for all pages --}}
@guest
    <a href="/pricing">Pricing</a>
    <a href="/">Why Choose Us</a>
    @if(!request()->cookie('guest_access'))
        <a href="{{ (function_exists('is_researcher_event_mode') && is_researcher_event_mode()) ? route('register', ['role' => 'researcher']) : '/get-started' }}" style="color: var(--accent-light);">Sign Up</a>
    @endif
@else
    @php
        $uType = Auth::user()->user_type;
        $roleLabel = 'Dashboard';
        $roleIcon = 'fa-circle-user';
        $roleUrl = '/home';
        if (Auth::user()->isAdmin()) {
            $roleLabel = 'Admin Portal';
            $roleIcon = 'fa-shield-halved';
            $roleUrl = '/admin';
        } elseif ($uType === 'student') { 
            $roleLabel = 'Student Portal'; 
            $roleIcon = 'fa-graduation-cap'; 
        } elseif ($uType === 'lawyer') { 
            $roleLabel = 'Lawyer Portal'; 
            $roleIcon = 'fa-gavel'; 
        } elseif ($uType === 'researcher') { 
            $roleLabel = 'Researcher Portal'; 
            $roleIcon = 'fa-microscope'; 
        }
    @endphp
    <a href="{{ $roleUrl }}"><i class="fa-solid {{ $roleIcon }}" style="margin-right: 6px;"></i> {{ $roleLabel }}</a>
    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="color: #f43f5e;"><i class="fa-solid fa-power-off" style="margin-right: 6px;"></i> Sign Out</a>
@endguest
