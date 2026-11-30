<!-- Advertise With Us Modal -->
<div id="advertiseWithUsModal" class="lf-ad-modal-backdrop" style="display: none;">
    <div class="lf-ad-modal-dialog">
        <div class="lf-ad-modal-content">
            <!-- Modal Header -->
            <div class="lf-ad-modal-header">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(15, 118, 110, 0.15); border: 1px solid rgba(15, 118, 110, 0.35); display: flex; align-items: center; justify-content: center; color: #0f766e; font-size: 20px;">
                        <i class="fa-solid fa-bullhorn"></i>
                    </div>
                    <div>
                        <h4 style="margin: 0; font-size: 18px; font-weight: 800; color: #fff; letter-spacing: -0.3px;">Advertise With Us</h4>
                        <p style="margin: 2px 0 0; font-size: 12.5px; color: #94a3b8;">Reach thousands of legal professionals, researchers, and students.</p>
                    </div>
                </div>
                <button type="button" class="lf-ad-modal-close" onclick="closeAdvertiseModal()">&times;</button>
            </div>

            <!-- Modal Body -->
            <div class="lf-ad-modal-body">
                <!-- Step 1: Form View -->
                <div id="adFormStep">
                    <form id="adSubmissionForm" enctype="multipart/form-data">
                        @csrf

                        <!-- 1. Upload Ad Image -->
                        <div class="lf-form-group">
                            <label class="lf-form-label">
                                <span>1. Ad Banner Image <strong style="color: #ef4444;">*</strong></span>
                                <span style="font-size: 11px; font-weight: 500; color: #94a3b8;">Only 1 image accepted (JPG, PNG, WebP &bull; Max 5MB)</span>
                            </label>
                            
                            <div class="lf-upload-zone" id="adUploadZone" onclick="document.getElementById('adImageInput').click()">
                                <input type="file" id="adImageInput" name="image" accept="image/jpeg,image/png,image/webp,image/gif" style="display: none;" onchange="handleAdImageSelect(this)">
                                <div id="adUploadPlaceholder" style="text-align: center; padding: 20px 14px;">
                                    <div style="width: 50px; height: 50px; border-radius: 50%; background: rgba(59, 130, 246, 0.12); border: 1px dashed rgba(59, 130, 246, 0.4); display: inline-flex; align-items: center; justify-content: center; color: #60a5fa; font-size: 22px; margin-bottom: 8px;">
                                        <i class="fa-solid fa-cloud-arrow-up"></i>
                                    </div>
                                    <div style="color: #fff; font-weight: 600; font-size: 13.5px; margin-bottom: 4px;">Click to select or drop ad image</div>
                                    <div style="color: #64748b; font-size: 11.5px;">Recommended resolution: 600 &times; 450 or rectangular sidebar banner</div>
                                </div>
                                <div id="adImagePreviewWrap" style="display: none; position: relative; text-align: center;">
                                    <img id="adImagePreview" src="" alt="Ad Image Preview" style="max-height: 200px; max-width: 100%; border-radius: 10px; object-fit: contain; box-shadow: 0 4px 15px rgba(0,0,0,0.4);">
                                    <button type="button" class="btn-change-image" onclick="event.stopPropagation(); document.getElementById('adImageInput').click();" style="position: absolute; top: 10px; right: 10px; background: rgba(15, 23, 42, 0.85); border: 1px solid rgba(255,255,255,0.2); color: #fff; border-radius: 6px; padding: 4px 10px; font-size: 11px; cursor: pointer;">
                                        <i class="fa-solid fa-rotate mr-1"></i> Change Image
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- 2. Embedded Destination Link -->
                        <div class="lf-form-group">
                            <label class="lf-form-label">
                                <span>2. Embedded Link <strong style="color: #ef4444;">*</strong></span>
                                <span style="font-size: 11px; font-weight: 500; color: #94a3b8;">When clicked, leads to your website or social media handle</span>
                            </label>
                            <div class="lf-input-icon-wrap">
                                <i class="fa-solid fa-link" style="color: #60a5fa;"></i>
                                <input type="url" name="target_url" id="adTargetUrl" placeholder="https://yourwebsite.com or https://instagram.com/yourhandle" required>
                            </div>
                        </div>

                        <!-- 3. Duration & Amount (Set by Admin) -->
                        <div class="lf-form-group">
                            <label class="lf-form-label">
                                <span>3. Duration & Charged Amount <strong style="color: #ef4444;">*</strong></span>
                                <span style="font-size: 11px; font-weight: 500; color: #0f766e;">Rates configured by Admin</span>
                            </label>
                            
                            <div class="lf-duration-grid" id="adDurationGrid">
                                @forelse($adDurationPackages ?? [] as $index => $pkg)
                                    <label class="lf-duration-card {{ $index === 0 ? 'selected' : '' }}" onclick="selectAdDuration(this, {{ $pkg->id }}, {{ $pkg->price }}, '{{ $pkg->currency ?: 'GHS' }}', '{{ $pkg->name }}')">
                                        <input type="radio" name="ad_duration_id" value="{{ $pkg->id }}" {{ $index === 0 ? 'checked' : '' }} style="display: none;">
                                        <div class="lf-duration-check"><i class="fa-solid fa-check"></i></div>
                                        <div class="lf-duration-title">{{ $pkg->name }}</div>
                                        <div class="lf-duration-price">{{ $pkg->currency ?: 'GHS' }} {{ number_format($pkg->price, 2) }}</div>
                                        <div class="lf-duration-badge">{{ $pkg->days }} Days Live</div>
                                    </label>
                                @empty
                                    <div style="grid-column: 1 / -1; padding: 12px; background: rgba(255,255,255,0.04); border-radius: 8px; color: #94a3b8; font-size: 13px;">
                                        Loading duration packages...
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- 4. Advertiser Info (Name, Email for reminders, Phone) -->
                        <div class="lf-form-group" style="background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(255, 255, 255, 0.06); padding: 16px; border-radius: 12px;">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                                <label class="lf-form-label" style="margin: 0;">
                                    <span>4. Advertiser Information</span>
                                </label>
                                @guest
                                    <span style="font-size: 11px; color: #0f766e; background: rgba(15, 118, 110, 0.12); border: 1px solid rgba(15, 118, 110, 0.3); padding: 2px 8px; border-radius: 6px;">
                                        <i class="fa-solid fa-user-secret mr-1"></i> Guest Advertiser
                                    </span>
                                @else
                                    <span style="font-size: 11px; color: #10b981; background: rgba(16, 185, 129, 0.12); border: 1px solid rgba(16, 185, 129, 0.3); padding: 2px 8px; border-radius: 6px;">
                                        <i class="fa-solid fa-circle-check mr-1"></i> Logged in as {{ Auth::user()->name }}
                                    </span>
                                @endguest
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                                <div>
                                    <label style="font-size: 11.5px; font-weight: 600; color: #cbd5e1; display: block; margin-bottom: 4px;">
                                        Full Name <strong style="color: #ef4444;">*</strong>
                                    </label>
                                    <div class="lf-input-icon-wrap">
                                        <i class="fa-solid fa-user" style="color: #94a3b8;"></i>
                                        <input type="text" name="advertiser_name" id="adAdvertiserName" value="{{ Auth::check() ? (Auth::user()->name . (Auth::user()->lname ? ' ' . Auth::user()->lname : '')) : '' }}" placeholder="e.g. John Doe / Law Firm Ltd" required>
                                    </div>
                                </div>

                                <div>
                                    <label style="font-size: 11.5px; font-weight: 600; color: #cbd5e1; display: block; margin-bottom: 4px;">
                                        Email Address <strong style="color: #ef4444;">*</strong>
                                    </label>
                                    <div class="lf-input-icon-wrap">
                                        <i class="fa-solid fa-envelope" style="color: #94a3b8;"></i>
                                        <input type="email" name="advertiser_email" id="adAdvertiserEmail" value="{{ Auth::check() ? Auth::user()->email : '' }}" placeholder="your-email@example.com" required>
                                    </div>
                                </div>
                            </div>

                            <div style="margin-top: 10px;">
                                <label style="font-size: 11.5px; font-weight: 600; color: #cbd5e1; display: block; margin-bottom: 4px;">
                                    Phone / WhatsApp Number (Optional)
                                </label>
                                <div class="lf-input-icon-wrap">
                                    <i class="fa-solid fa-phone" style="color: #94a3b8;"></i>
                                    <input type="text" name="advertiser_phone" id="adAdvertiserPhone" value="{{ Auth::check() ? (Auth::user()->phone ?? '') : '' }}" placeholder="+233 xx xxx xxxx">
                                </div>
                            </div>

                            <div style="margin-top: 10px; font-size: 11.5px; color: #94a3b8; line-height: 1.4; display: flex; align-items: flex-start; gap: 6px;">
                                <i class="fa-solid fa-bell" style="color: #0f766e; margin-top: 2px;"></i>
                                <span>When your ad is about to expire, a reminder will be sent to your email with quick options to renew or terminate your slot.</span>
                            </div>
                        </div>

                        <!-- Total Payable Banner -->
                        <div class="lf-pay-banner">
                            <div>
                                <span style="font-size: 12px; color: #94a3b8; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;">Total Amount To Pay</span>
                                <div style="font-size: 26px; font-weight: 900; color: #fff; letter-spacing: -0.5px;" id="adPayableAmountDisplay">
                                    @if(isset($adDurationPackages) && count($adDurationPackages) > 0)
                                        {{ $adDurationPackages[0]->currency ?: 'GHS' }} {{ number_format($adDurationPackages[0]->price, 2) }}
                                    @else
                                        GHS 150.00
                                    @endif
                                </div>
                            </div>
                            <div style="text-align: right;">
                                <span id="adSelectedDurationLabel" style="display: block; font-size: 12px; color: #60a5fa; font-weight: 700;">
                                    @if(isset($adDurationPackages) && count($adDurationPackages) > 0)
                                        {{ $adDurationPackages[0]->name }}
                                    @else
                                        7 Days
                                    @endif
                                </span>
                                <span style="font-size: 11px; color: #94a3b8;">Pending Admin Review</span>
                            </div>
                        </div>

                        <!-- Form Error Alert -->
                        <div id="adFormErrorAlert" style="display: none; background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.35); color: #f87171; padding: 10px 14px; border-radius: 8px; font-size: 12.5px; margin-bottom: 16px;"></div>

                        <!-- Submit Button -->
                        <div style="display: flex; gap: 12px; align-items: center;">
                            <button type="submit" class="btn-ad-submit" id="btnSubmitAd">
                                <i class="fa-solid fa-lock mr-2"></i> Pay &amp; Submit For Approval
                            </button>
                            <button type="button" class="btn-ad-cancel" onclick="closeAdvertiseModal()">Cancel</button>
                        </div>
                    </form>
                </div>

                <!-- Step 2: Payment & Processing View -->
                <div id="adPaymentStep" style="display: none; text-align: center; padding: 20px 10px;">
                    <div style="width: 70px; height: 70px; border-radius: 50%; background: rgba(59, 130, 246, 0.15); border: 2px solid #3b82f6; display: inline-flex; align-items: center; justify-content: center; font-size: 30px; color: #60a5fa; margin-bottom: 16px;">
                        <i class="fa-solid fa-credit-card"></i>
                    </div>
                    <h4 style="color: #fff; font-size: 20px; font-weight: 800; margin-bottom: 6px;">Complete Payment</h4>
                    <p style="color: #94a3b8; font-size: 13.5px; max-width: 440px; margin: 0 auto 20px;">
                        Please complete the payment of <strong style="color: #fff;" id="paymentModalAmount">GHS 0.00</strong> to submit your ad for admin review.
                    </p>

                    <div style="display: flex; flex-direction: column; gap: 10px; max-width: 320px; margin: 0 auto;">
                        <button type="button" class="btn-ad-submit" id="btnLaunchFlutterwave" onclick="triggerFlutterwaveCheckout()">
                            <i class="fa-solid fa-shield-halved mr-2"></i> Pay with Flutterwave
                        </button>
                        <button type="button" class="btn-ad-test-pay" id="btnSimulateTestPay" onclick="simulateTestPayment()">
                            <i class="fa-solid fa-flask mr-2"></i> Simulate Payment (Test Mode)
                        </button>
                        <button type="button" class="btn-ad-cancel" onclick="returnToAdForm()">Back to Details</button>
                    </div>
                </div>

                <!-- Step 3: Success Confirmation View -->
                <div id="adSuccessStep" style="display: none; text-align: center; padding: 30px 14px;">
                    <div style="width: 70px; height: 70px; border-radius: 50%; background: rgba(16, 185, 129, 0.15); border: 2px solid #10b981; display: inline-flex; align-items: center; justify-content: center; font-size: 32px; color: #10b981; margin-bottom: 16px;">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <h4 style="color: #fff; font-size: 22px; font-weight: 800; margin-bottom: 8px;">Ad Request Submitted!</h4>
                    <p style="color: #94a3b8; font-size: 14px; max-width: 480px; margin: 0 auto 20px; line-height: 1.6;">
                        Your payment has been received and your ad request has been forwarded to the admin for review. Once approved, your advertisement banner will go live across the platform.
                    </p>
                    <div style="background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 12px; padding: 14px; max-width: 380px; margin: 0 auto 24px; text-align: left; font-size: 13px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
                            <span style="color: #94a3b8;">Status:</span>
                            <span style="color: #0f766e; font-weight: 700;"><i class="fa-solid fa-clock mr-1"></i> Pending Admin Approval</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
                            <span style="color: #94a3b8;">Advertiser:</span>
                            <span style="color: #fff;" id="successAdvertiserName">-</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
                            <span style="color: #94a3b8;">Email for Reminders:</span>
                            <span style="color: #fff;" id="successAdvertiserEmail">-</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #94a3b8;">Duration:</span>
                            <span style="color: #60a5fa; font-weight: 600;" id="successDurationName">-</span>
                        </div>
                    </div>
                    <button type="button" class="btn-ad-submit" style="max-width: 220px; margin: 0 auto;" onclick="closeAdvertiseModal()">
                        Done
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Modal Backdrop & Dialog */
.lf-ad-modal-backdrop {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    bottom: 0 !important;
    width: 100vw !important;
    height: 100vh !important;
    background: rgba(4, 8, 16, 0.88) !important;
    backdrop-filter: blur(10px) !important;
    -webkit-backdrop-filter: blur(10px) !important;
    z-index: 999999999 !important;
    display: none !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 16px !important;
    overflow-y: auto !important;
    margin: 0 !important;
}
.lf-ad-modal-backdrop.show,
.lf-ad-modal-backdrop.active {
    display: flex !important;
}
.lf-ad-modal-dialog {
    width: 100% !important;
    max-width: 640px !important;
    max-height: 90vh !important;
    display: flex !important;
    flex-direction: column !important;
    margin: auto !important;
    position: relative !important;
    z-index: 1000000000 !important;
}
.lf-ad-modal-content {
    background: #0d1527;
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 18px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.7);
    display: flex;
    flex-direction: column;
    overflow: hidden;
}
.lf-ad-modal-header {
    padding: 20px 24px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: rgba(255, 255, 255, 0.02);
}
.lf-ad-modal-close {
    background: none;
    border: none;
    color: #94a3b8;
    font-size: 28px;
    cursor: pointer;
    line-height: 1;
    transition: color 0.2s;
}
.lf-ad-modal-close:hover {
    color: #fff;
}
.lf-ad-modal-body {
    padding: 22px 24px;
    overflow-y: auto;
    max-height: calc(90vh - 85px);
}
.lf-form-group {
    margin-bottom: 20px;
}
.lf-form-label {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 12.5px;
    font-weight: 700;
    color: #f1f5f9;
    margin-bottom: 8px;
    letter-spacing: 0.2px;
}
.lf-upload-zone {
    border: 2px dashed rgba(59, 130, 246, 0.35);
    background: rgba(59, 130, 246, 0.04);
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.2s ease;
}
.lf-upload-zone:hover {
    border-color: #3b82f6;
    background: rgba(59, 130, 246, 0.08);
}
.lf-input-icon-wrap {
    position: relative;
    display: flex;
    align-items: center;
}
.lf-input-icon-wrap i {
    position: absolute;
    left: 14px;
    font-size: 14px;
    pointer-events: none;
}
.lf-input-icon-wrap input {
    width: 100%;
    padding: 10px 14px 10px 40px;
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 10px;
    color: #fff;
    font-size: 13.5px;
    outline: none;
    transition: border-color 0.2s;
}
.lf-input-icon-wrap input:focus {
    border-color: #3b82f6;
    background: rgba(255, 255, 255, 0.07);
}
.lf-duration-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
}
@media (max-width: 540px) {
    .lf-duration-grid {
        grid-template-columns: 1fr;
    }
}
.lf-duration-card {
    position: relative;
    padding: 12px 14px;
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    flex-direction: column;
}
.lf-duration-card:hover {
    border-color: rgba(59, 130, 246, 0.4);
    background: rgba(255, 255, 255, 0.06);
}
.lf-duration-card.selected {
    border-color: #0f766e;
    background: rgba(15, 118, 110, 0.08);
    box-shadow: 0 0 16px rgba(15, 118, 110, 0.15);
}
.lf-duration-check {
    position: absolute;
    top: 10px;
    right: 10px;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
    color: transparent;
}
.lf-duration-card.selected .lf-duration-check {
    background: #0f766e;
    color: #000;
}
.lf-duration-title {
    font-size: 13.5px;
    font-weight: 700;
    color: #fff;
    margin-bottom: 2px;
}
.lf-duration-price {
    font-size: 16px;
    font-weight: 800;
    color: #0f766e;
    margin-bottom: 4px;
}
.lf-duration-badge {
    font-size: 11px;
    color: #94a3b8;
}
.lf-pay-banner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: linear-gradient(135deg, rgba(15, 118, 110, 0.12), rgba(59, 130, 246, 0.1));
    border: 1px solid rgba(15, 118, 110, 0.3);
    border-radius: 14px;
    padding: 14px 18px;
    margin-bottom: 20px;
}
.btn-ad-submit {
    flex: 1;
    background: linear-gradient(135deg, #0f766e, #0d645d);
    color: #070a13;
    font-weight: 800;
    font-size: 13.5px;
    padding: 12px 20px;
    border-radius: 10px;
    border: none;
    cursor: pointer;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.btn-ad-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(15, 118, 110, 0.35);
}
.btn-ad-submit:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}
.btn-ad-cancel {
    padding: 12px 18px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: #cbd5e1;
    border-radius: 10px;
    font-weight: 600;
    font-size: 13px;
    cursor: pointer;
}
.btn-ad-test-pay {
    background: rgba(59, 130, 246, 0.15);
    border: 1px solid rgba(59, 130, 246, 0.35);
    color: #60a5fa;
    padding: 10px 16px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
}
.btn-ad-test-pay:hover {
    background: rgba(59, 130, 246, 0.25);
    color: #fff;
}
</style>

<!-- Flutterwave v3 Checkout Script -->
<script src="https://checkout.flutterwave.com/v3.js"></script>

<script>
window.currentAdCampaignData = null;

function ensureAdModalInBody() {
    var modals = document.querySelectorAll('#advertiseWithUsModal');
    if (modals.length > 1) {
        for (var i = 1; i < modals.length; i++) {
            if (modals[i].parentNode) {
                modals[i].parentNode.removeChild(modals[i]);
            }
        }
    }
    var modal = document.getElementById('advertiseWithUsModal');
    if (modal && modal.parentElement !== document.body) {
        document.body.appendChild(modal);
    }
}

// Automatically relocate modal to direct child of <body> to break out of any transformed sidebars
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', ensureAdModalInBody);
} else {
    ensureAdModalInBody();
}
setTimeout(ensureAdModalInBody, 50);
setTimeout(ensureAdModalInBody, 200);

function openAdvertiseModal() {
    ensureAdModalInBody();
    var modal = document.getElementById('advertiseWithUsModal');
    if (modal) {
        modal.classList.add('show');
        modal.style.setProperty('display', 'flex', 'important');
        document.body.style.overflow = 'hidden';
        if (typeof returnToAdForm === 'function') {
            returnToAdForm();
        }
    }
}

function closeAdvertiseModal() {
    var modal = document.getElementById('advertiseWithUsModal');
    if (modal) {
        modal.classList.remove('show');
        modal.style.setProperty('display', 'none', 'important');
        document.body.style.overflow = '';
    }
}

// Close on Escape or click outside dialog
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' || e.key === 'Esc') {
        closeAdvertiseModal();
    }
});

document.addEventListener('click', function(e) {
    var modal = document.getElementById('advertiseWithUsModal');
    if (modal && e.target === modal) {
        closeAdvertiseModal();
    }
});

function handleAdImageSelect(input) {
    if (input.files && input.files[0]) {
        var file = input.files[0];
        if (file.size > 5 * 1024 * 1024) {
            alert('Image file size must not exceed 5MB.');
            input.value = '';
            return;
        }
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('adImagePreview').src = e.target.result;
            document.getElementById('adUploadPlaceholder').style.display = 'none';
            document.getElementById('adImagePreviewWrap').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
}

function selectAdDuration(card, durationId, price, currency, name) {
    document.querySelectorAll('.lf-duration-card').forEach(function(c) {
        c.classList.remove('selected');
        var r = c.querySelector('input[type="radio"]');
        if (r) r.checked = false;
    });

    card.classList.add('selected');
    var radio = card.querySelector('input[type="radio"]');
    if (radio) radio.checked = true;

    var formattedPrice = (currency || 'GHS') + ' ' + parseFloat(price).toFixed(2);
    document.getElementById('adPayableAmountDisplay').innerText = formattedPrice;
    document.getElementById('adSelectedDurationLabel').innerText = name;
}

function returnToAdForm() {
    document.getElementById('adFormStep').style.display = 'block';
    document.getElementById('adPaymentStep').style.display = 'none';
    document.getElementById('adSuccessStep').style.display = 'none';
    document.getElementById('adFormErrorAlert').style.display = 'none';
    var btn = document.getElementById('btnSubmitAd');
    if (btn) btn.disabled = false;
}

// Handle Form Submission
document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('adSubmissionForm');
    if (!form) return;

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        var errorAlert = document.getElementById('adFormErrorAlert');
        errorAlert.style.display = 'none';

        var imgInput = document.getElementById('adImageInput');
        if (!imgInput.files || !imgInput.files[0]) {
            errorAlert.innerText = 'Please select an advertisement banner image.';
            errorAlert.style.display = 'block';
            return;
        }

        var btn = document.getElementById('btnSubmitAd');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin mr-2"></i> Creating Ad Request...';

        var formData = new FormData(form);

        fetch("{{ route('ads.submit') }}", {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : ''
            },
            body: formData
        })
        .then(function(res) {
            return res.json().then(function(data) {
                if (!res.ok) throw data;
                return data;
            });
        })
        .then(function(data) {
            if (data.success && data.campaign) {
                window.currentAdCampaignData = data;
                document.getElementById('adFormStep').style.display = 'none';
                document.getElementById('adPaymentStep').style.display = 'block';

                var amtStr = data.campaign.currency + ' ' + parseFloat(data.campaign.amount).toFixed(2);
                document.getElementById('paymentModalAmount').innerText = amtStr;

                // Automatically trigger Flutterwave popup if public key exists
                if (data.payment && data.payment.public_key) {
                    triggerFlutterwaveCheckout();
                }
            } else {
                throw new Error(data.message || 'Failed to create ad request.');
            }
        })
        .catch(function(err) {
            console.error('Ad submission error:', err);
            errorAlert.innerText = (err && err.message) ? err.message : 'An error occurred while submitting your ad. Please check all fields.';
            errorAlert.style.display = 'block';
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-lock mr-2"></i> Pay &amp; Submit For Approval';
        });
    });

    // Make any button with class .btn-advertise-with-us open modal
    document.addEventListener('click', function(e) {
        var btn = e.target.closest('.btn-advertise-with-us, a[href*="mailto:advertise@legalsforum.com"]');
        if (btn) {
            e.preventDefault();
            openAdvertiseModal();
        }
    });
});

function triggerFlutterwaveCheckout() {
    if (!window.currentAdCampaignData) return;

    var c = window.currentAdCampaignData.campaign;
    var p = window.currentAdCampaignData.payment;
    var pubKey = (p && p.public_key) ? p.public_key : "{{ \App\PaymentSetting::getPublicKey() ?: config('services.flutterwave.public_key', '') }}";

    if (!pubKey || typeof FlutterwaveCheckout === 'undefined') {
        alert('Flutterwave gateway is not ready or keys are missing. You can complete the demo using the "Simulate Payment" button.');
        return;
    }

    FlutterwaveCheckout({
        public_key: pubKey,
        tx_ref: c.tx_ref,
        amount: c.amount,
        currency: c.currency || "GHS",
        payment_options: "card,mobilemoney,ussd",
        customer: {
            email: c.customer_email,
            phone_number: c.customer_phone || "",
            name: c.customer_name,
        },
        customizations: {
            title: "Legals Forum Advertisement",
            description: "Ad placement for " + c.duration_name,
        },
        callback: function(data) {
            console.log("Flutterwave ad payment callback:", data);
            confirmAdPayment(c.id, data.transaction_id, data.tx_ref, false);
        },
        onclose: function() {
            console.log("Payment window closed");
        }
    });
}

function simulateTestPayment() {
    if (!window.currentAdCampaignData) return;
    var c = window.currentAdCampaignData.campaign;
    confirmAdPayment(c.id, 'TEST-TX-' + Date.now(), c.tx_ref, true);
}

function confirmAdPayment(campaignId, transactionId, txRef, isSimulation) {
    var csrf = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : '';

    fetch('/ads/verify-payment/' + campaignId, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrf
        },
        body: JSON.stringify({
            transaction_id: transactionId,
            tx_ref: txRef,
            is_simulation: isSimulation ? 1 : 0
        })
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
        if (data.success) {
            var c = window.currentAdCampaignData.campaign;
            document.getElementById('successAdvertiserName').innerText = c.customer_name;
            document.getElementById('successAdvertiserEmail').innerText = c.customer_email;
            document.getElementById('successDurationName').innerText = c.duration_name + ' (' + c.duration_days + ' days)';

            document.getElementById('adPaymentStep').style.display = 'none';
            document.getElementById('adSuccessStep').style.display = 'block';
        } else {
            alert(data.message || 'Failed to verify payment.');
        }
    })
    .catch(function(err) {
        console.error('Payment confirmation error:', err);
        alert('Could not verify payment. Please contact support.');
    });
}
</script>
