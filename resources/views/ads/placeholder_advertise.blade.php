@php
    $approvedAds = $activeApprovedAds ?? collect();
    $displaySeconds = $adDisplaySeconds ?? 8;
@endphp

@if($approvedAds->isNotEmpty())
    {{-- Active Approved User Advertisements (Automated Rotator if Multiple) --}}
    <div class="card lf-live-ad-card mb-3" style="background: #0f172a; border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 14px; overflow: hidden; box-shadow: 0 6px 25px rgba(0,0,0,0.35); position: relative; margin-bottom: 20px !important;">
        <!-- Top Meta Bar -->
        <div style="display: flex; align-items: center; justify-content: space-between; padding: 8px 12px; background: rgba(0, 0, 0, 0.4); border-bottom: 1px solid rgba(255, 255, 255, 0.06); font-size: 11px;">
            <div style="display: flex; align-items: center; gap: 6px;">
                <span style="background: rgba(245, 158, 11, 0.2); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.35); font-weight: 800; padding: 1px 6px; border-radius: 4px; font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px;">
                    Sponsored
                </span>
                @if($approvedAds->count() > 1)
                    <span style="color: #64748b; font-size: 10.5px;" id="lfAdIndicator">1 of {{ $approvedAds->count() }}</span>
                @endif
            </div>

            <a href="javascript:void(0)" onclick="openAdvertiseModal()" style="color: #94a3b8; text-decoration: none; font-size: 11px; display: flex; align-items: center; gap: 4px; transition: color 0.2s;" onmouseover="this.style.color='#f59e0b'" onmouseout="this.style.color='#94a3b8'" title="Advertise your product on Legals Forum">
                <i class="fa-solid fa-bullhorn" style="font-size: 10px;"></i> Advertise With Us
            </a>
        </div>

        <!-- Ad Banner Rotator Container -->
        <div class="lf-ad-slider-container" style="position: relative; min-height: 180px; max-height: 320px; overflow: hidden; background: #070a13;" id="lfAdSlider">
            @foreach($approvedAds as $idx => $liveAd)
                <div class="lf-ad-slide {{ $idx === 0 ? 'active' : '' }}" 
                     data-index="{{ $idx }}" 
                     style="display: {{ $idx === 0 ? 'block' : 'none' }}; width: 100%; transition: opacity 0.5s ease-in-out;">
                    <a href="{{ route('ads.click', $liveAd->id) }}" target="_blank" rel="noopener noreferrer" style="display: block; width: 100%; height: 100%; text-decoration: none;">
                        <img src="{{ $liveAd->image_url }}" alt="{{ $liveAd->advertiser_name }}" style="width: 100%; height: auto; display: block; object-fit: contain; max-height: 320px; margin: 0 auto;">
                    </a>
                </div>
            @endforeach
        </div>

        @if($approvedAds->count() > 1)
            <!-- Slider Dots Progress -->
            <div style="display: flex; align-items: center; justify-content: center; gap: 6px; padding: 6px; background: rgba(0,0,0,0.5);">
                @foreach($approvedAds as $idx => $liveAd)
                    <span class="lf-ad-dot {{ $idx === 0 ? 'active' : '' }}" 
                          onclick="goToAdSlide({{ $idx }})" 
                          style="width: 7px; height: 7px; border-radius: 50%; background: {{ $idx === 0 ? '#f59e0b' : 'rgba(255,255,255,0.25)' }}; cursor: pointer; transition: all 0.2s ease;"></span>
                @endforeach
            </div>
        @endif
    </div>

    @if($approvedAds->count() > 1)
        <script>
        (function() {
            var slides = document.querySelectorAll('#lfAdSlider .lf-ad-slide');
            var dots = document.querySelectorAll('.lf-ad-dot');
            var indicator = document.getElementById('lfAdIndicator');
            var total = slides.length;
            var current = 0;
            var intervalSecs = {{ (int) $displaySeconds }} || 8;
            var timer = null;

            window.goToAdSlide = function(index) {
                if (!slides.length) return;
                slides[current].style.opacity = '0';
                slides[current].style.display = 'none';
                if (dots[current]) dots[current].style.background = 'rgba(255,255,255,0.25)';

                current = (index + total) % total;

                slides[current].style.display = 'block';
                setTimeout(function() { slides[current].style.opacity = '1'; }, 20);
                if (dots[current]) dots[current].style.background = '#f59e0b';
                if (indicator) indicator.innerText = (current + 1) + ' of ' + total;
            };

            function nextSlide() {
                window.goToAdSlide(current + 1);
            }

            function startTimer() {
                if (timer) clearInterval(timer);
                timer = setInterval(nextSlide, intervalSecs * 1000);
            }

            var container = document.getElementById('lfAdSlider');
            if (container) {
                container.addEventListener('mouseenter', function() { clearInterval(timer); });
                container.addEventListener('mouseleave', function() { startTimer(); });
            }

            startTimer();
        })();
        </script>
    @endif

@else
    {{-- Default Placeholder Ad Card --}}
<div class="card premium-placeholder-ad" style="background: linear-gradient(135deg, #0f172a, #1e293b); border: 1px dashed rgba(245, 158, 11, 0.25); border-radius: 12px; overflow: hidden; padding: 24px; text-align: center; box-shadow: 0 4px 20px rgba(0,0,0,0.25); transition: all 0.3s ease; margin-bottom: 20px !important;">
        <div class="placeholder-icon mb-3" style="display: inline-flex; align-items: center; justify-content: center; width: 60px; height: 60px; border-radius: 50%; background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.2);">
            <i class="fa-solid fa-rectangle-ad text-warning" style="font-size: 24px;"></i>
        </div>
        
        <h5 class="text-white" style="font-weight: 700; font-size: 15px; letter-spacing: 0.5px; margin-bottom: 8px;">ADVERTISE YOUR PRODUCT</h5>
        
        <p style="color: #94a3b8; font-size: 12px; line-height: 1.5; margin-bottom: 20px;">
            Sponsor this premium sidebar slot to get your brand, product, or services in front of thousands of legal practitioners, scholars, and researchers.
        </p>
        
        <button type="button" 
                onclick="openAdvertiseModal()" 
                class="btn btn-outline-warning btn-sm btn-block btn-advertise-with-us" 
                style="border-radius: 8px; font-weight: 600; font-size: 12px; padding: 8px 12px; transition: all 0.2s ease; border: 1px solid var(--gold, #f59e0b); color: var(--gold, #f59e0b); background: transparent; cursor: pointer;"
                onmouseover="this.style.background='var(--accent-gradient, linear-gradient(135deg, #f59e0b, #d97706))'; this.style.color='#fff'; this.style.borderColor='transparent';"
                onmouseout="this.style.background='transparent'; this.style.color='var(--gold, #f59e0b)'; this.style.borderColor='var(--gold, #f59e0b)';">
            <i class="fa-solid fa-bullhorn mr-1"></i> Advertise With Us
        </button>
    </div>
@endif

@once
    @include('partials._advertise_modal')
@endonce
