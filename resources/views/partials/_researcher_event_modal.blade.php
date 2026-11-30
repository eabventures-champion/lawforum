{{-- Researcher Event Mode Welcome Modal --}}
@guest
@if(function_exists('is_researcher_event_mode') && is_researcher_event_mode())
<div id="researcher-event-modal" style="display: none; position: fixed; inset: 0; z-index: 99999; background: rgba(3, 7, 18, 0.75); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); align-items: center; justify-content: center; opacity: 0; transition: opacity 0.35s cubic-bezier(0.16, 1, 0.3, 1); padding: 20px;">
    <div id="researcher-event-modal-card" style="background: linear-gradient(145deg, #0d1527 0%, #080d1a 100%); border: 1px solid rgba(139, 92, 246, 0.3); border-radius: 24px; width: 500px; max-width: 100%; box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.7), 0 0 40px rgba(139, 92, 246, 0.15); transform: translateY(30px) scale(0.96); transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1); position: relative; overflow: hidden; padding: 36px 32px 32px 32px; text-align: center;">

        <!-- Top Glowing Line -->
        <div style="position: absolute; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, #3b82f6, #8b5cf6, #ec4899);"></div>
        
        <!-- Ambient Radial Glow Behind Card -->
        <div style="position: absolute; top: -60px; left: 50%; transform: translateX(-50%); width: 220px; height: 140px; background: radial-gradient(circle, rgba(139, 92, 246, 0.3) 0%, transparent 70%); filter: blur(30px); pointer-events: none;"></div>


        <!-- Celebratory Gift Box Pop Container -->
        <div class="celebration-gift-wrapper" style="position: relative; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 22px;">
            <!-- Celebratory Shockwave Ripples -->
            <span class="celebration-shockwave wave-1"></span>
            <span class="celebration-shockwave wave-2"></span>

            <!-- Celebratory Floating Sparkles & Confetti Stars -->
            <span class="celebration-sparkle sparkle-1">🎉</span>
            <span class="celebration-sparkle sparkle-2">✨</span>
            <span class="celebration-sparkle sparkle-3">⭐</span>
            <span class="celebration-sparkle sparkle-4">✨</span>

            <!-- Main Gift Badge -->
            <div class="celebration-gift-badge">
                <i class="fa-solid fa-gift celebration-gift-icon"></i>
            </div>
        </div>

        <!-- Event Pill -->
        <div style="margin-bottom: 12px;">
            <span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; border-radius: 20px; background: rgba(139, 92, 246, 0.15); border: 1px solid rgba(139, 92, 246, 0.35); color: #c4b5fd; font-size: 11px; font-weight: 700; letter-spacing: 0.5px; text-transform: uppercase;">
                <span style="width: 6px; height: 6px; border-radius: 50%; background: #a78bfa; animation: pulseEventDot 1.8s infinite;"></span>
                Special Event Offer
            </span>
        </div>

        <!-- Main Heading -->
        <h2 style="font-size: 24px; font-weight: 800; color: #ffffff; letter-spacing: -0.5px; margin: 0 0 10px 0; line-height: 1.25;">
            Welcome to Legals Forum!
        </h2>

        <!-- Prominent Offer Banner -->
        <div style="background: rgba(139, 92, 246, 0.08); border: 1px solid rgba(139, 92, 246, 0.25); border-radius: 14px; padding: 16px 20px; margin: 16px 0 20px 0;">
            <div style="font-size: 19px; font-weight: 800; color: #f1f5f9; letter-spacing: -0.3px; display: flex; align-items: center; justify-content: center; gap: 8px;">
                <span style="color: #10b981;">🎉</span>
                <span>Sign up and get 1 month for free</span>
            </div>
            <p style="font-size: 13px; color: #94a3b8; margin: 8px 0 0 0; line-height: 1.5;">
                Join our exclusive legal research network for free access to verified case laws, interactive chatrooms, marketplace, and legal jobs.
            </p>
        </div>

        <!-- Call to Action Button -->
        <div style="display: flex; flex-direction: column; gap: 12px;">
            <a href="{{ route('register', ['role' => 'researcher']) }}" style="display: inline-flex; align-items: center; justify-content: center; gap: 10px; width: 100%; padding: 14px 24px; border-radius: 12px; background: linear-gradient(135deg, #8b5cf6 0%, #3b82f6 100%); color: #ffffff; font-size: 15px; font-weight: 700; text-decoration: none; border: none; cursor: pointer; box-shadow: 0 8px 24px rgba(139, 92, 246, 0.4); transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 12px 30px rgba(139, 92, 246, 0.6)';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 8px 24px rgba(139, 92, 246, 0.4)';">
                <span>Sign Up</span>
                <i class="fa-solid fa-arrow-right" style="font-size: 13px;"></i>
            </a>
        </div>

    </div>
</div>

<!-- Canvas Confetti Library for Celebratory Burst -->
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

<style>
/* Celebratory Pop & Floating Elements */
.celebration-gift-wrapper {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.celebration-gift-badge {
    position: relative;
    z-index: 3;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 76px;
    height: 76px;
    border-radius: 24px;
    background: linear-gradient(135deg, #8b5cf6 0%, #3b82f6 50%, #ec4899 100%);
    box-shadow: 0 12px 35px rgba(139, 92, 246, 0.5), 0 0 25px rgba(236, 72, 153, 0.35);
    border: 2px solid rgba(255, 255, 255, 0.25);
    transform: scale(0);
    opacity: 0;
}

.celebration-gift-icon {
    font-size: 36px;
    color: #ffffff;
    filter: drop-shadow(0 4px 12px rgba(0, 0, 0, 0.35));
    display: inline-block;
}

/* Modal Open: Pop Animation Trigger */
#researcher-event-modal.modal-active .celebration-gift-badge {
    animation: giftCelebratePop 0.85s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
}

#researcher-event-modal.modal-active .celebration-gift-icon {
    animation: giftJoyBounce 2.8s ease-in-out infinite 0.9s;
}

@keyframes giftCelebratePop {
    0% {
        opacity: 0;
        transform: scale(0) rotate(-35deg);
    }
    50% {
        opacity: 1;
        transform: scale(1.4) rotate(15deg);
    }
    70% {
        transform: scale(0.9) rotate(-8deg);
    }
    85% {
        transform: scale(1.12) rotate(4deg);
    }
    100% {
        opacity: 1;
        transform: scale(1) rotate(0deg);
    }
}

@keyframes giftJoyBounce {
    0%, 65%, 100% {
        transform: rotate(0deg) scale(1);
    }
    70% {
        transform: rotate(-15deg) scale(1.15) translateY(-4px);
    }
    75% {
        transform: rotate(15deg) scale(1.15) translateY(-4px);
    }
    80% {
        transform: rotate(-10deg) scale(1.08) translateY(-2px);
    }
    85% {
        transform: rotate(10deg) scale(1.08) translateY(-2px);
    }
    90% {
        transform: rotate(0deg) scale(1);
    }
}

/* Expanding Shockwave Waves */
.celebration-shockwave {
    position: absolute;
    width: 76px;
    height: 76px;
    border-radius: 24px;
    border: 2px solid rgba(167, 139, 250, 0.6);
    pointer-events: none;
    z-index: 1;
    opacity: 0;
}

#researcher-event-modal.modal-active .celebration-shockwave.wave-1 {
    animation: shockwavePulse 2.2s cubic-bezier(0.215, 0.61, 0.355, 1) infinite 0.3s;
}

#researcher-event-modal.modal-active .celebration-shockwave.wave-2 {
    animation: shockwavePulse 2.2s cubic-bezier(0.215, 0.61, 0.355, 1) infinite 1.1s;
    border-color: rgba(236, 72, 153, 0.5);
}

@keyframes shockwavePulse {
    0% {
        transform: scale(0.85);
        opacity: 0.9;
        box-shadow: 0 0 15px rgba(139, 92, 246, 0.6);
    }
    60% {
        opacity: 0.3;
    }
    100% {
        transform: scale(2.3);
        opacity: 0;
        box-shadow: 0 0 30px rgba(139, 92, 246, 0);
    }
}

/* Sparkle / Confetti Particle Bursts around Gift */
.celebration-sparkle {
    position: absolute;
    z-index: 2;
    pointer-events: none;
    opacity: 0;
    line-height: 1;
    user-select: none;
}

.celebration-sparkle.sparkle-1 {
    font-size: 24px;
    --spark-x: -46px;
    --spark-y: -36px;
}
.celebration-sparkle.sparkle-2 {
    font-size: 22px;
    --spark-x: 46px;
    --spark-y: -34px;
}
.celebration-sparkle.sparkle-3 {
    font-size: 20px;
    --spark-x: -48px;
    --spark-y: 26px;
}
.celebration-sparkle.sparkle-4 {
    font-size: 22px;
    --spark-x: 48px;
    --spark-y: 28px;
}

#researcher-event-modal.modal-active .celebration-sparkle {
    animation: sparklePopBurst 0.9s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards 0.2s, sparkleFloat 3s ease-in-out infinite 1.1s;
}

@keyframes sparklePopBurst {
    0% {
        opacity: 0;
        transform: translate(0, 0) scale(0);
    }
    60% {
        opacity: 1;
        transform: translate(var(--spark-x), var(--spark-y)) scale(1.3);
    }
    100% {
        opacity: 1;
        transform: translate(var(--spark-x), var(--spark-y)) scale(1);
    }
}

@keyframes sparkleFloat {
    0%, 100% {
        transform: translate(var(--spark-x), var(--spark-y)) scale(1);
    }
    50% {
        transform: translate(var(--spark-x), calc(var(--spark-y) - 6px)) scale(1.1);
    }
}

@keyframes pulseEventDot {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.4; transform: scale(0.85); }
}

body.researcher-modal-open {
    overflow: hidden !important;
}
</style>

<script>
    function triggerCelebrationConfetti() {
        if (typeof confetti === 'function') {
            // Main burst right on the modal gift
            confetti({
                particleCount: 70,
                spread: 75,
                origin: { y: 0.42 },
                colors: ['#a78bfa', '#60a5fa', '#f472b6', '#10b981', '#34d399', '#ffffff'],
                zIndex: 100002
            });

            // Secondary celebratory sparkles
            setTimeout(function() {
                confetti({
                    particleCount: 35,
                    angle: 60,
                    spread: 60,
                    origin: { x: 0.35, y: 0.42 },
                    colors: ['#10b981', '#8b5cf6', '#ec4899'],
                    zIndex: 100002
                });
                confetti({
                    particleCount: 35,
                    angle: 120,
                    spread: 60,
                    origin: { x: 0.65, y: 0.42 },
                    colors: ['#3b82f6', '#10b981', '#10b981'],
                    zIndex: 100002
                });
            }, 220);
        }
    }

    function openResearcherEventModal() {
        const modal = document.getElementById('researcher-event-modal');
        const card = document.getElementById('researcher-event-modal-card');
        if (!modal || !card) return;

        modal.style.display = 'flex';
        document.body.classList.add('researcher-modal-open');
        
        requestAnimationFrame(() => {
            modal.style.opacity = '1';
            card.style.transform = 'translateY(0) scale(1)';
            modal.classList.add('modal-active');
            // Trigger celebratory confetti burst
            triggerCelebrationConfetti();
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Auto-open modal on visit - non-dismissible (requires signup first)
        setTimeout(function() {
            openResearcherEventModal();
        }, 600);
    });
</script>
@endif
@endguest
