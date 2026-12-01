<!-- Advertise With Us Modal -->
<div id="advertiseWithUsModal" class="lf-ad-modal-backdrop" style="display: none;">
    <div class="lf-ad-modal-dialog">
        <div class="lf-ad-modal-content">
            <!-- Modal Header -->
            <div class="lf-ad-modal-header">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 44px; height: 44px; border-radius: 12px; background: #f0fdfa; border: 1px solid #ccfbf1; display: flex; align-items: center; justify-content: center; color: #0f766e; font-size: 19px; flex-shrink: 0;">
                        <i class="fa-solid fa-bullhorn"></i>
                    </div>
                    <div>
                        <h4 style="margin: 0; font-size: 18px; font-weight: 800; color: #0f172a; letter-spacing: -0.02em; font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;">Advertise With Us</h4>
                        <p style="margin: 2px 0 0; font-size: 12.5px; color: #64748b;">Reach thousands of legal professionals, researchers, and students.</p>
                    </div>
                </div>
                <button type="button" class="lf-ad-modal-close" onclick="closeAdvertiseModal()" aria-label="Close">&times;</button>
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
                                <span>1. Ad Banner Image <strong style="color: #dc2626;">*</strong></span>
                                <span style="font-size: 11px; font-weight: 500; color: #64748b;">Only 1 image accepted (JPG, PNG, WebP &bull; Max 5MB)</span>
                            </label>
                            
                            <div class="lf-upload-zone" id="adUploadZone" onclick="document.getElementById('adImageInput').click()">
                                <input type="file" id="adImageInput" name="image" accept="image/jpeg,image/png,image/webp,image/gif" style="display: none;" onchange="handleAdImageSelect(this)">
                                <div id="adUploadPlaceholder" style="text-align: center; padding: 22px 14px;">
                                    <div style="width: 50px; height: 50px; border-radius: 50%; background: #f0fdfa; border: 1px solid #ccfbf1; display: inline-flex; align-items: center; justify-content: center; color: #0f766e; font-size: 20px; margin-bottom: 10px;">
                                        <i class="fa-solid fa-cloud-arrow-up"></i>
                                    </div>
                                    <div style="color: #0f172a; font-weight: 700; font-size: 13.5px; margin-bottom: 4px;">Click to select or drop ad image</div>
                                    <div style="color: #64748b; font-size: 11.5px;">Recommended resolution: 600 &times; 450 or rectangular sidebar banner</div>
                                </div>
                                <div id="adImagePreviewWrap" style="display: none; position: relative; text-align: center; padding: 10px;">
                                    <img id="adImagePreview" src="" alt="Ad Image Preview" style="max-height: 200px; max-width: 100%; border-radius: 10px; object-fit: contain; box-shadow: 0 6px 18px rgba(15, 23, 42, 0.12);">
                                    <button type="button" class="btn-change-image" onclick="event.stopPropagation(); document.getElementById('adImageInput').click();" style="position: absolute; top: 14px; right: 14px; background: #161925; border: 1px solid #161925; color: #ffffff; border-radius: 7px; padding: 5px 10px; font-size: 11px; font-weight: 600; cursor: pointer;">
                                        <i class="fa-solid fa-rotate mr-1"></i> Change Image
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- 2. Embedded Destination Link -->
                        <div class="lf-form-group">
                            <label class="lf-form-label">
                                <span>2. Embedded Link <strong style="color: #dc2626;">*</strong></span>
                                <span style="font-size: 11px; font-weight: 500; color: #64748b;">When clicked, leads to your website or social media handle</span>
                            </label>
                            <div class="lf-input-icon-wrap">
                                <i class="fa-solid fa-link" style="color: #0f766e;"></i>
                                <input type="url" name="target_url" id="adTargetUrl" placeholder="https://yourwebsite.com or https://instagram.com/yourhandle" required>
                            </div>
                        </div>

                        <!-- 3. Duration & Amount (Set by Admin) -->
                        <div class="lf-form-group">
                            <label class="lf-form-label">
                                <span>3. Duration &amp; Charged Amount <strong style="color: #dc2626;">*</strong></span>
                                <span style="font-size: 11px; font-weight: 600; color: #0f766e;">Rates configured by Admin</span>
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
                                    <div style="grid-column: 1 / -1; padding: 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; color: #64748b; font-size: 13px;">
                                        Loading duration packages...
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- 4. Advertiser Info (Name, Email for reminders, Phone) -->
                        <div class="lf-form-group lf-advertiser-box">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; flex-wrap: wrap; gap: 8px;">
                                <label class="lf-form-label" style="margin: 0;">
                                    <span>4. Advertiser Information</span>
                                </label>
                                @guest
                                    <span style="font-size: 11px; font-weight: 700; color: #0f766e; background: #f0fdfa; border: 1px solid #ccfbf1; padding: 3px 9px; border-radius: 999px;">
                                        <i class="fa-solid fa-user-secret mr-1"></i> Guest Advertiser
                                    </span>
                                @else
                                    <span style="font-size: 11px; font-weight: 700; color: #0f766e; background: #f0fdfa; border: 1px solid #ccfbf1; padding: 3px 9px; border-radius: 999px;">
                                        <i class="fa-solid fa-circle-check mr-1"></i> Logged in as {{ Auth::user()->name }}
                                    </span>
                                @endguest
                            </div>

                            <div class="lf-advertiser-grid">
                                <div>
                                    <label style="font-size: 11.5px; font-weight: 600; color: #334155; display: block; margin-bottom: 5px;">
                                        Full Name <strong style="color: #dc2626;">*</strong>
                                    </label>
                                    <div class="lf-input-icon-wrap">
                                        <i class="fa-solid fa-user" style="color: #64748b;"></i>
                                        <input type="text" name="advertiser_name" id="adAdvertiserName" value="{{ Auth::check() ? (Auth::user()->name . (Auth::user()->lname ? ' ' . Auth::user()->lname : '')) : '' }}" placeholder="e.g. John Doe / Law Firm Ltd" required>
                                    </div>
                                </div>

                                <div>
                                    <label style="font-size: 11.5px; font-weight: 600; color: #334155; display: block; margin-bottom: 5px;">
                                        Email Address <strong style="color: #dc2626;">*</strong>
                                    </label>
                                    <div class="lf-input-icon-wrap">
                                        <i class="fa-solid fa-envelope" style="color: #64748b;"></i>
                                        <input type="email" name="advertiser_email" id="adAdvertiserEmail" value="{{ Auth::check() ? Auth::user()->email : '' }}" placeholder="your-email@example.com" required>
                                    </div>
                                </div>
                            </div>

                            <div style="margin-top: 10px;">
                                <label style="font-size: 11.5px; font-weight: 600; color: #334155; display: block; margin-bottom: 5px;">
                                    Phone / WhatsApp Number (Optional)
                                </label>
                                <div class="lf-input-icon-wrap">
                                    <i class="fa-solid fa-phone" style="color: #64748b;"></i>
                                    <input type="text" name="advertiser_phone" id="adAdvertiserPhone" value="{{ Auth::check() ? (Auth::user()->phone ?? '') : '' }}" placeholder="+233 xx xxx xxxx">
                                </div>
                            </div>

                            <div style="margin-top: 10px; font-size: 11.5px; color: #64748b; line-height: 1.45; display: flex; align-items: flex-start; gap: 7px;">
                                <i class="fa-solid fa-bell" style="color: #0f766e; margin-top: 2px;"></i>
                                <span>When your ad is about to expire, a reminder will be sent to your email with quick options to renew or terminate your slot.</span>
                            </div>
                        </div>

                        <!-- Total Payable Banner -->
                        <div class="lf-pay-banner">
                            <div>
                                <span style="font-size: 11px; color: #475569; text-transform: uppercase; font-weight: 700; letter-spacing: 0.06em;">Total Amount To Pay</span>
                                <div style="font-size: 25px; font-weight: 800; color: #0f172a; letter-spacing: -0.02em; font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;" id="adPayableAmountDisplay">
                                    @if(isset($adDurationPackages) && count($adDurationPackages) > 0)
                                        {{ $adDurationPackages[0]->currency ?: 'GHS' }} {{ number_format($adDurationPackages[0]->price, 2) }}
                                    @else
                                        GHS 150.00
                                    @endif
                                </div>
                            </div>
                            <div style="text-align: right;">
                                <span id="adSelectedDurationLabel" style="display: block; font-size: 12.5px; color: #0f766e; font-weight: 700;">
                                    @if(isset($adDurationPackages) && count($adDurationPackages) > 0)
                                        {{ $adDurationPackages[0]->name }}
                                    @else
                                        7 Days
                                    @endif
                                </span>
                                <span style="font-size: 11px; color: #64748b;">Pending Admin Review</span>
                            </div>
                        </div>

                        <!-- Form Error Alert -->
                        <div id="adFormErrorAlert" style="display: none; background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 10px 14px; border-radius: 10px; font-size: 12.5px; font-weight: 500; margin-bottom: 16px;"></div>

                        <!-- Submit Button -->
                        <div style="display: flex; gap: 10px; align-items: center;">
                            <button type="submit" class="btn-ad-submit" id="btnSubmitAd">
                                <i class="fa-solid fa-lock mr-2"></i> Pay &amp; Submit For Approval
                            </button>
                            <button type="button" class="btn-ad-cancel" onclick="closeAdvertiseModal()">Cancel</button>
                        </div>
                    </form>
                </div>

                <!-- Step 2: Payment & Processing View -->
                <div id="adPaymentStep" style="display: none; text-align: center; padding: 20px 10px;">
                    <div style="width: 68px; height: 68px; border-radius: 50%; background: #f0fdfa; border: 2px solid #0f766e; display: inline-flex; align-items: center; justify-content: center; font-size: 28px; color: #0f766e; margin-bottom: 16px;">
                        <i class="fa-solid fa-credit-card"></i>
                    </div>
                    <h4 style="color: #0f172a; font-size: 20px; font-weight: 800; margin-bottom: 6px; font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;">Complete Payment</h4>
                    <p style="color: #475569; font-size: 13.5px; max-width: 440px; margin: 0 auto 20px;">
                        Please complete the payment of <strong style="color: #0f172a;" id="paymentModalAmount">GHS 0.00</strong> to submit your ad for admin review.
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
                <div id="adSuccessStep" style="display: none; text-align: center; padding: 28px 14px;">
                    <div style="width: 68px; height: 68px; border-radius: 50%; background: #ecfdf5; border: 2px solid #10b981; display: inline-flex; align-items: center; justify-content: center; font-size: 30px; color: #0f766e; margin-bottom: 16px;">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <h4 style="color: #0f172a; font-size: 21px; font-weight: 800; margin-bottom: 8px; font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;">Ad Request Submitted!</h4>
                    <p style="color: #475569; font-size: 14px; max-width: 480px; margin: 0 auto 20px; line-height: 1.6;">
                        Your payment has been received and your ad request has been forwarded to the admin for review. Once approved, your advertisement banner will go live across the platform.
                    </p>
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px 16px; max-width: 380px; margin: 0 auto 24px; text-align: left; font-size: 13px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
                            <span style="color: #64748b;">Status:</span>
                            <span style="color: #0f766e; font-weight: 700;"><i class="fa-solid fa-clock mr-1"></i> Pending Admin Approval</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
                            <span style="color: #64748b;">Advertiser:</span>
                            <span style="color: #0f172a; font-weight: 600;" id="successAdvertiserName">-</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
                            <span style="color: #64748b;">Email for Reminders:</span>
                            <span style="color: #0f172a; font-weight: 600;" id="successAdvertiserEmail">-</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #64748b;">Duration:</span>
                            <span style="color: #0f766e; font-weight: 700;" id="successDurationName">-</span>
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
/* Modal Backdrop & Dialog (Solid-Color Legals Forum UI) */
.lf-ad-modal-backdrop {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    bottom: 0 !important;
    width: 100vw !important;
    height: 100vh !important;
    background: rgba(15, 23, 42, 0.55) !important;
    backdrop-filter: blur(6px) !important;
    -webkit-backdrop-filter: blur(6px) !important;
    z-index: 999999999 !important;
    display: none !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 16px !important;
    overflow-y: auto !important;
    margin: 0 !important;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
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
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-top: 3px solid #0f766e;
    border-radius: 18px;
    box-shadow: 0 24px 60px rgba(15, 23, 42, 0.22);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    color: #0f172a;
}
.lf-ad-modal-header {
    padding: 18px 22px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #ffffff;
}
.lf-ad-modal-close {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    color: #475569;
    font-size: 22px;
    cursor: pointer;
    line-height: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
}
.lf-ad-modal-close:hover {
    background: #f0fdfa;
    border-color: #0f766e;
    color: #0f766e;
}
.lf-ad-modal-body {
    padding: 20px 22px 22px;
    overflow-y: auto;
    max-height: calc(90vh - 85px);
    background: #ffffff;
}
.lf-form-group {
    margin-bottom: 18px;
}
.lf-form-label {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    flex-wrap: wrap;
    font-size: 12.5px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 8px;
    letter-spacing: 0.01em;
}
.lf-upload-zone {
    border: 2px dashed #cbd5e1;
    background: #f8fafc;
    border-radius: 12px;
    cursor: pointer;
    transition: border-color 0.15s ease, background-color 0.15s ease;
}
.lf-upload-zone:hover {
    border-color: #0f766e;
    background: #f0fdfa;
}
.lf-input-icon-wrap {
    position: relative;
    display: flex;
    align-items: center;
}
.lf-input-icon-wrap i {
    position: absolute;
    left: 14px;
    font-size: 13.5px;
    pointer-events: none;
}
.lf-input-icon-wrap input {
    width: 100%;
    padding: 10px 14px 10px 38px;
    background: #f8fafc;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    color: #0f172a;
    font-size: 13.5px;
    outline: none;
    transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
}
.lf-input-icon-wrap input::placeholder {
    color: #94a3b8;
}
.lf-input-icon-wrap input:focus {
    border-color: #0f766e;
    background: #ffffff;
    box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14);
}
.lf-advertiser-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    padding: 16px;
    border-radius: 12px;
}
.lf-advertiser-box .lf-input-icon-wrap input {
    background: #ffffff;
}
.lf-advertiser-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}
@media (max-width: 540px) {
    .lf-advertiser-grid {
        grid-template-columns: 1fr;
    }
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
    padding: 13px 14px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    cursor: pointer;
    transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
    display: flex;
    flex-direction: column;
    margin: 0;
}
.lf-duration-card:hover {
    border-color: #0f766e;
    background: #f8fafc;
}
.lf-duration-card.selected {
    border: 1.5px solid #0f766e;
    background: #f0fdfa;
    box-shadow: 0 6px 18px rgba(15, 118, 110, 0.10);
}
.lf-duration-check {
    position: absolute;
    top: 11px;
    right: 11px;
    width: 19px;
    height: 19px;
    border-radius: 50%;
    background: #f1f5f9;
    border: 1px solid #cbd5e1;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
    color: transparent;
}
.lf-duration-card.selected .lf-duration-check {
    background: #0f766e;
    border-color: #0f766e;
    color: #ffffff;
}
.lf-duration-title {
    font-size: 13.5px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 2px;
    padding-right: 24px;
}
.lf-duration-price {
    font-size: 16px;
    font-weight: 800;
    color: #0f766e;
    margin-bottom: 3px;
}
.lf-duration-badge {
    font-size: 11px;
    color: #64748b;
    font-weight: 500;
}
.lf-pay-banner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #f0fdfa;
    border: 1px solid #ccfbf1;
    border-radius: 12px;
    padding: 14px 18px;
    margin-bottom: 18px;
}
.btn-ad-submit {
    flex: 1;
    background: #161925;
    color: #ffffff;
    font-weight: 700;
    font-size: 13.5px;
    padding: 12px 20px;
    border-radius: 10px;
    border: 1px solid #161925;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.btn-ad-submit:hover {
    background: #0f766e;
    border-color: #0f766e;
    color: #ffffff;
}
.btn-ad-submit:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
.btn-ad-cancel {
    padding: 12px 18px;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    color: #334155;
    border-radius: 10px;
    font-weight: 600;
    font-size: 13px;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
}
.btn-ad-cancel:hover {
    background: #f8fafc;
    border-color: #94a3b8;
    color: #0f172a;
}
.btn-ad-test-pay {
    background: #f0fdfa;
    border: 1px solid #ccfbf1;
    color: #0f766e;
    padding: 10px 16px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
}
.btn-ad-test-pay:hover {
    background: #0f766e;
    border-color: #0f766e;
    color: #ffffff;
}

/* Dark Theme Support for Advertise With Us Modal */
html[data-theme="dark"] #advertiseWithUsModal.lf-ad-modal-backdrop {
    background: rgba(5, 8, 15, 0.72) !important;
}
html[data-theme="dark"] #advertiseWithUsModal .lf-ad-modal-content,
html[data-theme="dark"] #advertiseWithUsModal .lf-ad-modal-header,
html[data-theme="dark"] #advertiseWithUsModal .lf-ad-modal-body {
    background: #131926 !important;
    border-color: #232b3e !important;
    color: #f8fafc !important;
}
html[data-theme="dark"] #advertiseWithUsModal .lf-ad-modal-content {
    border-top: 3px solid #14b8a6 !important;
    box-shadow: 0 24px 64px rgba(0, 0, 0, 0.6) !important;
}
html[data-theme="dark"] #advertiseWithUsModal .lf-ad-modal-header h4,
html[data-theme="dark"] #advertiseWithUsModal #adPaymentStep h4,
html[data-theme="dark"] #advertiseWithUsModal #adSuccessStep h4,
html[data-theme="dark"] #advertiseWithUsModal #adUploadPlaceholder > div:nth-child(2),
html[data-theme="dark"] #advertiseWithUsModal #adPayableAmountDisplay,
html[data-theme="dark"] #advertiseWithUsModal #paymentModalAmount,
html[data-theme="dark"] #advertiseWithUsModal #successAdvertiserName,
html[data-theme="dark"] #advertiseWithUsModal #successAdvertiserEmail {
    color: #f8fafc !important;
}
html[data-theme="dark"] #advertiseWithUsModal .lf-ad-modal-header p,
html[data-theme="dark"] #advertiseWithUsModal #adPaymentStep p,
html[data-theme="dark"] #advertiseWithUsModal #adSuccessStep p,
html[data-theme="dark"] #advertiseWithUsModal .lf-duration-badge {
    color: #94a3b8 !important;
}
html[data-theme="dark"] #advertiseWithUsModal .lf-ad-modal-header > div:first-child > div:first-child,
html[data-theme="dark"] #advertiseWithUsModal #adUploadPlaceholder > div:first-child {
    background: rgba(20, 184, 166, 0.14) !important;
    border-color: rgba(20, 184, 166, 0.3) !important;
    color: #14b8a6 !important;
}
html[data-theme="dark"] #advertiseWithUsModal .lf-ad-modal-close {
    background: #1a2234 !important;
    border-color: #2b364f !important;
    color: #cbd5e1 !important;
}
html[data-theme="dark"] #advertiseWithUsModal .lf-ad-modal-close:hover {
    background: rgba(20, 184, 166, 0.16) !important;
    border-color: #14b8a6 !important;
    color: #14b8a6 !important;
}
html[data-theme="dark"] #advertiseWithUsModal .lf-form-label,
html[data-theme="dark"] #advertiseWithUsModal .lf-advertiser-box label {
    color: #e2e8f0 !important;
}
html[data-theme="dark"] #advertiseWithUsModal .lf-upload-zone {
    background: #0f1523 !important;
    border-color: #2b364f !important;
}
html[data-theme="dark"] #advertiseWithUsModal .lf-upload-zone:hover {
    background: rgba(20, 184, 166, 0.08) !important;
    border-color: #14b8a6 !important;
}
html[data-theme="dark"] #advertiseWithUsModal .lf-input-icon-wrap input {
    background: #1a2234 !important;
    border-color: #2b364f !important;
    color: #f8fafc !important;
}
html[data-theme="dark"] #advertiseWithUsModal .lf-input-icon-wrap input:focus {
    background: #0f1523 !important;
    border-color: #14b8a6 !important;
    box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.18) !important;
}
html[data-theme="dark"] #advertiseWithUsModal .lf-advertiser-box {
    background: #0f1523 !important;
    border-color: #232b3e !important;
}
html[data-theme="dark"] #advertiseWithUsModal .lf-duration-card {
    background: #0f1523 !important;
    border-color: #232b3e !important;
}
html[data-theme="dark"] #advertiseWithUsModal .lf-duration-card:hover {
    background: #1a2234 !important;
    border-color: #14b8a6 !important;
}
html[data-theme="dark"] #advertiseWithUsModal .lf-duration-card.selected {
    background: rgba(20, 184, 166, 0.14) !important;
    border-color: #14b8a6 !important;
}
html[data-theme="dark"] #advertiseWithUsModal .lf-duration-title {
    color: #f8fafc !important;
}
html[data-theme="dark"] #advertiseWithUsModal .lf-duration-price,
html[data-theme="dark"] #advertiseWithUsModal #adSelectedDurationLabel {
    color: #14b8a6 !important;
}
html[data-theme="dark"] #advertiseWithUsModal .lf-duration-check {
    background: #1a2234 !important;
    border-color: #334155 !important;
}
html[data-theme="dark"] #advertiseWithUsModal .lf-duration-card.selected .lf-duration-check {
    background: #0f766e !important;
    border-color: #0f766e !important;
    color: #ffffff !important;
}
html[data-theme="dark"] #advertiseWithUsModal .lf-pay-banner {
    background: #0f1523 !important;
    border-color: rgba(20, 184, 166, 0.3) !important;
}
html[data-theme="dark"] #advertiseWithUsModal .lf-pay-banner span:first-child {
    color: #94a3b8 !important;
}
html[data-theme="dark"] #advertiseWithUsModal .btn-ad-submit {
    background: #0f766e !important;
    border-color: #0f766e !important;
    color: #ffffff !important;
}
html[data-theme="dark"] #advertiseWithUsModal .btn-ad-submit:hover {
    background: #14b8a6 !important;
    border-color: #14b8a6 !important;
}
html[data-theme="dark"] #advertiseWithUsModal .btn-ad-cancel {
    background: #1a2234 !important;
    border-color: #2b364f !important;
    color: #cbd5e1 !important;
}
html[data-theme="dark"] #advertiseWithUsModal .btn-ad-cancel:hover {
    background: #232e45 !important;
    color: #f8fafc !important;
}
html[data-theme="dark"] #advertiseWithUsModal .btn-ad-test-pay {
    background: rgba(20, 184, 166, 0.14) !important;
    border-color: rgba(20, 184, 166, 0.32) !important;
    color: #14b8a6 !important;
}
html[data-theme="dark"] #advertiseWithUsModal #adSuccessStep > div:nth-child(4) {
    background: #0f1523 !important;
    border-color: #232b3e !important;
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
