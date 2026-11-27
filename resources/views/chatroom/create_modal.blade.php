<!-- Modal to Create Discussion / Chatroom (Solid White Legals Forum UI) -->
<style>
    .lf-create-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.72);
        z-index: 250000;
        align-items: center;
        justify-content: center;
        padding: 20px 16px;
        overflow-y: auto;
    }

    .lf-create-modal-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        width: 100%;
        max-width: 560px;
        max-height: calc(100vh - 40px);
        display: flex;
        flex-direction: column;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.28);
        overflow: hidden;
        margin: auto;
        color: #0f172a;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    .lf-create-modal-header {
        padding: 18px 22px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-shrink: 0;
        background: #ffffff;
    }

    .lf-create-modal-body {
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
        flex: 1;
        padding: 20px 22px 22px;
    }

    .lf-create-label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
        letter-spacing: 0.02em;
    }

    .lf-create-input,
    .lf-create-select,
    .lf-create-textarea {
        width: 100%;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        padding: 10px 13px;
        color: #0f172a;
        font-size: 13.5px;
        font-family: inherit;
        outline: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .lf-create-input::placeholder,
    .lf-create-textarea::placeholder {
        color: #94a3b8;
    }

    .lf-create-input:focus,
    .lf-create-select:focus,
    .lf-create-textarea:focus {
        border-color: #0f766e;
        box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14);
    }

    .lf-create-btn-cancel {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #334155;
        padding: 10px 18px;
        border-radius: 9px;
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .lf-create-btn-cancel:hover {
        background: #f8fafc;
        border-color: #94a3b8;
    }

    .lf-create-btn-submit {
        background: #161925;
        border: 1px solid #161925;
        color: #ffffff;
        padding: 10px 22px;
        border-radius: 9px;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .lf-create-btn-submit:hover {
        background: #0f766e;
        border-color: #0f766e;
    }

    .lf-create-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    @media (max-width: 540px) {
        .lf-create-grid-2 {
            grid-template-columns: 1fr;
        }
        .lf-create-modal-header,
        .lf-create-modal-body {
            padding-left: 16px;
            padding-right: 16px;
        }
    }
</style>

<div id="createChatroomModal"
     class="lf-create-modal-overlay"
     onclick="if(event.target === this) this.style.display='none'">

    <div class="lf-create-modal-card" role="dialog" aria-modal="true" aria-label="Start a Discussion">

        <!-- Modal Pinned Header -->
        <div class="lf-create-modal-header">
            <div style="display: flex; align-items: center; gap: 11px;">
                <div style="width: 38px; height: 38px; border-radius: 10px; background: #0f766e; color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 15px; flex-shrink: 0;">
                    <i class="fa-solid fa-plus"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; font-size: 17px; font-weight: 800; color: #0f172a; margin: 0; letter-spacing: -0.015em;">Start a Discussion</h3>
                    <p style="color: #64748b; font-size: 12.5px; margin: 2px 0 0 0;">Create a new thread or room for the community.</p>
                </div>
            </div>
            <button type="button" onclick="document.getElementById('createChatroomModal').style.display='none'"
                    style="background: #f8fafc; border: 1px solid #e2e8f0; color: #64748b; width: 34px; height: 34px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-size: 14px; cursor: pointer;"
                    aria-label="Close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Scrollable Modal Body -->
        <div class="lf-create-modal-body">
            @auth
                <form action="{{ route('chatroom.store') }}" method="POST">
                    @csrf

                    <!-- Title -->
                    <div style="margin-bottom: 14px;">
                        <label class="lf-create-label">Discussion Topic Title <span style="color: #dc2626;">*</span></label>
                        <input type="text" name="title" required placeholder="e.g. Landmark Ruling on Land Tenure in High Court" class="lf-create-input">
                    </div>

                    <!-- Category -->
                    <div style="margin-bottom: 14px;">
                        <label class="lf-create-label">Select Chatroom Category <span style="color: #dc2626;">*</span></label>
                        <select name="category" required class="lf-create-select">
                            <option value="general">General Room (Public Legal Discussions)</option>
                            @if(auth()->user()->isAdmin() || auth()->user()->user_type === 'student')
                                <option value="student" {{ (isset($category) && $category === 'student') ? 'selected' : '' }}>Student Room (Law Students &amp; Academics)</option>
                            @endif
                            @if(auth()->user()->isAdmin() || auth()->user()->user_type === 'lawyer')
                                <option value="lawyer" {{ (isset($category) && $category === 'lawyer') ? 'selected' : '' }}>Lawyer Room (Practicing Advocates &amp; Counsel)</option>
                            @endif
                            @if(auth()->user()->isAdmin() || auth()->user()->user_type === 'researcher')
                                <option value="researcher" {{ (isset($category) && $category === 'researcher') ? 'selected' : '' }}>Researcher Room (Scholars &amp; Judicial Research)</option>
                            @endif
                        </select>
                    </div>

                    <!-- Initial Topic Message / Description -->
                    <div style="margin-bottom: 16px;">
                        <label class="lf-create-label">Discussion Opening / Prompt <span style="color: #dc2626;">*</span></label>
                        <textarea name="description" rows="3" required placeholder="Share your legal insights, questions, or context for the community..." class="lf-create-textarea" style="resize: vertical;"></textarea>
                    </div>

                    <!-- Premium Toggle -->
                    @php
                        $userRole = strtolower(auth()->user()->user_type ?? '');
                        $canPublishPremium = auth()->user()->hasFullAccess()
                            || auth()->user()->isAdmin()
                            || in_array($userRole, ['researcher', 'lawyer']);
                        $initialCode = 'SEC-' . strtoupper(Str::random(6));
                    @endphp

                    @if($canPublishPremium)
                        <div style="background: #fffbeb; border: 1px solid #fde68a; border-radius: 12px; padding: 13px 14px; margin-bottom: 14px;">
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px;">
                                <div>
                                    <div style="font-weight: 700; color: #b45309; font-size: 13px; display: flex; align-items: center; gap: 6px;">
                                        <i class="fa-solid fa-crown"></i> Publish as Premium Forum Room
                                    </div>
                                    <small style="color: #78350f; font-size: 11.5px;">Features your room with VIP badge, access controls, and highlighted ranking.</small>
                                </div>
                                <input type="checkbox" name="is_premium" id="toggleIsPremium" value="1" onchange="togglePremiumSettings(this.checked)" style="width: 18px; height: 18px; cursor: pointer; accent-color: #d97706;">
                            </div>

                            <!-- Expandable Premium Configuration Settings -->
                            <div id="premiumSettingsContainer" style="display: none; margin-top: 14px; padding-top: 14px; border-top: 1px solid #fde68a;">
                                <label style="display: block; font-size: 11.5px; font-weight: 700; color: #92400e; text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 8px;">
                                    <i class="fa-solid fa-shield-halved"></i> Choose Access Method to Join Thread:
                                </label>

                                <div class="lf-create-grid-2" style="margin-bottom: 12px;">
                                    <label style="background: #ffffff; border: 1.5px solid #d97706; border-radius: 10px; padding: 10px 12px; cursor: pointer; display: flex; align-items: flex-start; gap: 8px;">
                                        <input type="radio" name="access_type" value="security_pass" checked style="accent-color: #d97706; margin-top: 3px;">
                                        <div>
                                            <div style="font-size: 12.5px; font-weight: 700; color: #0f172a; display: flex; align-items: center; gap: 5px;">
                                                <i class="fa-solid fa-key" style="color: #d97706;"></i> Security Pass
                                            </div>
                                            <div style="font-size: 11px; color: #64748b; line-height: 1.35; margin-top: 2px;">
                                                Creator generates a security code. Participants request code to join.
                                            </div>
                                        </div>
                                    </label>

                                    <label style="background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 10px; padding: 10px 12px; cursor: not-allowed; opacity: 0.7; display: flex; align-items: flex-start; gap: 8px;" title="This payment feature is currently under active development">
                                        <input type="radio" name="access_type" value="fee" disabled style="margin-top: 3px;">
                                        <div>
                                            <div style="font-size: 12.5px; font-weight: 700; color: #64748b; display: flex; align-items: center; gap: 5px;">
                                                <i class="fa-solid fa-credit-card"></i> Pay Entry Fee
                                                <span style="background: #fee2e2; color: #b91c1c; font-size: 9px; font-weight: 700; padding: 1px 5px; border-radius: 4px; text-transform: uppercase;">Soon</span>
                                            </div>
                                            <div style="font-size: 11px; color: #94a3b8; line-height: 1.35; margin-top: 2px;">
                                                Monetized participation (under development).
                                            </div>
                                        </div>
                                    </label>
                                </div>

                                <div style="background: #ffffff; border: 1px solid #fde68a; border-radius: 10px; padding: 12px; margin-bottom: 12px;">
                                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                                        <label style="font-size: 12px; font-weight: 700; color: #0f172a;">Discussion Security Code *</label>
                                        <button type="button" onclick="generateNewSecurityCode()" style="background: #fef3c7; border: 1px solid #fde68a; color: #b45309; font-size: 11px; font-weight: 700; padding: 4px 9px; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;">
                                            <i class="fa-solid fa-arrows-rotate"></i> Regenerate
                                        </button>
                                    </div>
                                    <input type="text" name="security_code" id="inputSecurityCode" value="{{ $initialCode }}" class="lf-create-input" style="font-family: monospace; font-weight: 800; letter-spacing: 1.5px; color: #b45309; border-color: #f59e0b;">
                                    <small style="display: block; color: #64748b; font-size: 11px; margin-top: 4px;">
                                        Share this code with participants who request to join your thread.
                                    </small>
                                </div>

                                <div style="margin-bottom: 12px;">
                                    <label class="lf-create-label">Your Channels for Code Requests:</label>
                                    <div class="lf-create-grid-2">
                                        <div>
                                            <div style="display: flex; align-items: center; gap: 5px; font-size: 11.5px; color: #047857; margin-bottom: 4px; font-weight: 600;">
                                                <i class="fa-brands fa-whatsapp"></i> WhatsApp Number
                                            </div>
                                            <input type="text" name="creator_whatsapp" value="{{ auth()->user()->phone ?? '' }}" placeholder="e.g. 0501234567" class="lf-create-input" style="padding: 8px 10px; font-size: 12.5px;">
                                        </div>
                                        <div>
                                            <div style="display: flex; align-items: center; gap: 5px; font-size: 11.5px; color: #1d4ed8; margin-bottom: 4px; font-weight: 600;">
                                                <i class="fa-solid fa-envelope"></i> Request Email
                                            </div>
                                            <input type="email" name="creator_email" value="{{ auth()->user()->email ?? '' }}" placeholder="name@example.com" class="lf-create-input" style="padding: 8px 10px; font-size: 12.5px;">
                                        </div>
                                    </div>
                                </div>

                                <div style="background: #f0fdfa; border: 1px solid #cceae4; border-radius: 8px; padding: 9px 12px; display: flex; align-items: flex-start; gap: 8px;">
                                    <i class="fa-solid fa-clock-rotate-left" style="color: #0f766e; font-size: 13px; margin-top: 2px;"></i>
                                    <div style="font-size: 11.5px; color: #334155; line-height: 1.45;">
                                        <strong style="color: #0f766e;">Validity Duration:</strong> At most <strong>1 month (30 days)</strong>. After 1 month, public discussion locks, but you retain continuous access.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <script>
                            function togglePremiumSettings(isChecked) {
                                const container = document.getElementById('premiumSettingsContainer');
                                if (container) container.style.display = isChecked ? 'block' : 'none';
                            }

                            function generateNewSecurityCode() {
                                const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
                                let code = 'SEC-';
                                for (let i = 0; i < 6; i++) {
                                    code += chars.charAt(Math.floor(Math.random() * chars.length));
                                }
                                const input = document.getElementById('inputSecurityCode');
                                if (input) input.value = code;
                            }
                        </script>
                    @endif

                    @if(auth()->user()->isAdmin())
                        <div style="background: #f0fdfa; border: 1px solid #cceae4; border-radius: 12px; padding: 12px 14px; margin-bottom: 18px; display: flex; align-items: center; justify-content: space-between;">
                            <div>
                                <div style="font-weight: 700; color: #0f766e; font-size: 13px; display: flex; align-items: center; gap: 6px;">
                                    <i class="fa-solid fa-thumbtack"></i> Pin Discussion to Top (Admin)
                                </div>
                                <small style="color: #475569; font-size: 11.5px;">Pins this discussion at the top of category listings.</small>
                            </div>
                            <input type="checkbox" name="is_pinned" value="1" style="width: 18px; height: 18px; cursor: pointer; accent-color: #0f766e;">
                        </div>
                    @endif

                    <div style="display: flex; justify-content: flex-end; gap: 10px; padding-top: 8px; border-top: 1px solid #f1f5f9;">
                        <button type="button" onclick="document.getElementById('createChatroomModal').style.display='none'" class="lf-create-btn-cancel">Cancel</button>
                        <button type="submit" class="lf-create-btn-submit">
                            <i class="fa-solid fa-paper-plane"></i> Start Room
                        </button>
                    </div>
                </form>
            @else
                @php
                    $savedGuestName    = session('guest_chat_name') ?? request()->cookie('guest_chat_name');
                    $savedGuestEmail   = session('guest_chat_email') ?? request()->cookie('guest_chat_email');
                    $savedGuestContact = session('guest_chat_contact') ?? request()->cookie('guest_chat_contact');
                    $isReturningGuest  = !empty($savedGuestEmail);
                @endphp

                <!-- Guest Discussion Form (General Room Only) -->
                <form action="{{ route('chatroom.store') }}" method="POST" id="guestDiscussionForm">
                    @csrf
                    <input type="hidden" name="category" value="general">

                    @if($isReturningGuest)
                        <div style="background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 11px; padding: 12px 14px; margin-bottom: 14px; display: flex; align-items: center; justify-content: space-between; gap: 10px;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 34px; height: 34px; border-radius: 9px; background: #0f766e; color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0;">
                                    <i class="fa-solid fa-user-check"></i>
                                </div>
                                <div>
                                    <div style="font-size: 13px; font-weight: 700; color: #0f172a;">
                                        Posting as <span style="color: #0f766e;">{{ $savedGuestName }}</span>
                                    </div>
                                    <div style="font-size: 11.5px; color: #475569;">
                                        {{ $savedGuestEmail }}@if(!empty($savedGuestContact)) &bull; {{ $savedGuestContact }}@endif
                                    </div>
                                </div>
                            </div>
                            <button type="button" onclick="toggleGuestDetailsEdit()" id="btnToggleGuestEdit"
                                    style="background: #ffffff; border: 1px solid #cbd5e1; color: #334155; padding: 5px 11px; border-radius: 7px; font-size: 11.5px; font-weight: 600; cursor: pointer;">
                                Edit Info
                            </button>
                        </div>

                        <div id="returningGuestHiddenFields">
                            <input type="hidden" name="guest_name" value="{{ $savedGuestName }}">
                            <input type="hidden" name="guest_email" value="{{ $savedGuestEmail }}">
                            <input type="hidden" name="guest_contact" value="{{ $savedGuestContact }}">
                        </div>

                        <div id="returningGuestEditBox" style="display: none; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 11px; padding: 14px; margin-bottom: 14px;">
                            <div style="margin-bottom: 10px;">
                                <label class="lf-create-label">Update Name / Pseudonym</label>
                                <input type="text" id="inputEditName" value="{{ $savedGuestName }}"
                                       oninput="document.querySelector('#returningGuestHiddenFields input[name=guest_name]').value=this.value"
                                       class="lf-create-input">
                            </div>
                            <div class="lf-create-grid-2">
                                <div>
                                    <label class="lf-create-label">Update Email</label>
                                    <input type="email" id="inputEditEmail" value="{{ $savedGuestEmail }}"
                                           oninput="document.querySelector('#returningGuestHiddenFields input[name=guest_email]').value=this.value"
                                           class="lf-create-input">
                                </div>
                                <div>
                                    <label class="lf-create-label">Update Contact</label>
                                    <input type="text" id="inputEditContact" value="{{ $savedGuestContact }}"
                                           oninput="document.querySelector('#returningGuestHiddenFields input[name=guest_contact]').value=this.value"
                                           class="lf-create-input">
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- First Time Guest Setup Banner -->
                        <div style="background: #f0fdfa; border: 1px solid #cceae4; border-radius: 11px; padding: 12px 14px; margin-bottom: 14px; display: flex; align-items: flex-start; gap: 10px;">
                            <i class="fa-solid fa-circle-info" style="color: #0f766e; font-size: 15px; margin-top: 2px; flex-shrink: 0;"></i>
                            <div style="font-size: 12.5px; color: #334155; line-height: 1.5;">
                                <strong style="color: #0f172a;">Initial Guest Verification:</strong> Please provide your details for your first discussion. These will not be requested again for future discussions.
                                <div style="margin-top: 4px; font-size: 12px; color: #64748b;">
                                    Have an account?
                                    <a href="javascript:void(0)" onclick="document.getElementById('createChatroomModal').style.display='none'; openLoginModal();" style="color: #0f766e; text-decoration: underline; font-weight: 700;">Sign in / Register</a>
                                </div>
                            </div>
                        </div>

                        <!-- Full Name / Pseudonym -->
                        <div style="margin-bottom: 12px;">
                            <label class="lf-create-label">Full Name / Pseudonym <span style="color: #dc2626;">*</span></label>
                            <input type="text" name="guest_name" required placeholder="e.g. Legal Scholar / Advocate" class="lf-create-input">
                        </div>

                        <!-- Email & Contact Number -->
                        <div class="lf-create-grid-2" style="margin-bottom: 12px;">
                            <div>
                                <label class="lf-create-label">Email Address <span style="color: #dc2626;">*</span></label>
                                <input type="email" name="guest_email" required placeholder="name@example.com" class="lf-create-input">
                            </div>
                            <div>
                                <label class="lf-create-label">Contact / Phone</label>
                                <input type="tel" name="guest_contact" placeholder="e.g. 0501234567" class="lf-create-input">
                            </div>
                        </div>
                    @endif

                    <!-- Title -->
                    <div style="margin-bottom: 12px;">
                        <label class="lf-create-label">Discussion Topic Title <span style="color: #dc2626;">*</span></label>
                        <input type="text" name="title" required placeholder="e.g. Landmark Ruling on Land Tenure in High Court" class="lf-create-input">
                    </div>

                    <!-- Category Display (Locked to General Room) -->
                    <div style="margin-bottom: 12px;">
                        <label class="lf-create-label">Room Category</label>
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 9px; padding: 10px 13px; color: #0f172a; font-size: 13px; display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;">
                            <span style="display: flex; align-items: center; gap: 8px;">
                                <i class="fa-solid fa-comments" style="color: #0f766e;"></i>
                                <strong>General Room</strong> <span style="color: #64748b;">(Public Legal Discussions)</span>
                            </span>
                            <span style="background: #e6f4f1; color: #0f766e; font-size: 11px; padding: 3px 8px; border-radius: 6px; font-weight: 700;">
                                Open to Guests
                            </span>
                        </div>
                    </div>

                    <!-- Initial Topic Message / Description -->
                    <div style="margin-bottom: 16px;">
                        <label class="lf-create-label">Discussion Opening / Prompt <span style="color: #dc2626;">*</span></label>
                        <textarea name="description" rows="3" required placeholder="Share your legal insights, questions, or context for the community..." class="lf-create-textarea" style="resize: vertical;"></textarea>
                    </div>

                    <div style="display: flex; justify-content: flex-end; gap: 10px; padding-top: 10px; border-top: 1px solid #f1f5f9;">
                        <button type="button" onclick="document.getElementById('createChatroomModal').style.display='none'" class="lf-create-btn-cancel">Cancel</button>
                        <button type="submit" class="lf-create-btn-submit">
                            <i class="fa-solid fa-paper-plane"></i> Start Discussion
                        </button>
                    </div>
                </form>

                <script>
                    function toggleGuestDetailsEdit() {
                        const box = document.getElementById('returningGuestEditBox');
                        const btn = document.getElementById('btnToggleGuestEdit');
                        if (box.style.display === 'none' || !box.style.display) {
                            box.style.display = 'block';
                            btn.textContent = 'Hide';
                        } else {
                            box.style.display = 'none';
                            btn.textContent = 'Edit Info';
                        }
                    }
                </script>
            @endauth
        </div>
    </div>
</div>
