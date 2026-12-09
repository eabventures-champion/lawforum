@auth
@once
<style id="lf-report-concern-styles">
    /* Floating Visible Icon Dock */
    .lf-rc-dock {
        position: fixed;
        right: 20px;
        bottom: 92px;
        z-index: 9500;
        display: inline-flex;
        align-items: center;
        transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s ease;
    }
    .lf-rc-dock.is-hidden {
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transform: translateY(10px) scale(0.92);
    }

    .lf-rc-trigger {
        width: 50px;
        height: 50px;
        border-radius: 15px;
        background: #0f766e;
        border: 1px solid #0d645d;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        cursor: pointer;
        box-shadow: 0 10px 26px rgba(15, 118, 110, 0.34), 0 3px 10px rgba(15, 23, 42, 0.14);
        transition: background-color 0.15s ease, transform 0.15s ease, box-shadow 0.15s ease;
        position: relative;
    }
    .lf-rc-trigger:hover {
        background: #0d645d;
        transform: translateY(-2px);
        box-shadow: 0 14px 30px rgba(15, 118, 110, 0.42), 0 4px 12px rgba(15, 23, 42, 0.18);
    }

    .lf-rc-tooltip {
        position: absolute;
        right: calc(100% + 10px);
        top: 50%;
        transform: translateY(-50%) translateX(4px);
        background: #161925;
        color: #ffffff;
        font-size: 12px;
        font-weight: 600;
        padding: 6px 11px;
        border-radius: 8px;
        white-space: nowrap;
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.15s ease, transform 0.15s ease;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.22);
    }
    .lf-rc-trigger:hover .lf-rc-tooltip {
        opacity: 1;
        transform: translateY(-50%) translateX(0);
    }

    .lf-rc-hide-btn {
        position: absolute;
        top: -7px;
        left: -7px;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        cursor: pointer;
        box-shadow: 0 3px 8px rgba(15, 23, 42, 0.16);
        transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        z-index: 2;
        padding: 0;
    }
    .lf-rc-hide-btn:hover {
        background: #fef2f2;
        border-color: #fecaca;
        color: #dc2626;
    }

    /* Slim Edge Restore Tab (shown only when user hides dock) */
    .lf-rc-restore-tab {
        position: fixed;
        right: 0;
        bottom: 98px;
        z-index: 9500;
        width: 26px;
        height: 44px;
        border-radius: 10px 0 0 10px;
        background: #161925;
        border: 1px solid #2d3348;
        border-right: none;
        color: #10b981;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        cursor: pointer;
        box-shadow: -4px 6px 18px rgba(15, 23, 42, 0.22);
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transform: translateX(100%);
        transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s ease, background-color 0.15s ease;
    }
    .lf-rc-restore-tab.is-visible {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transform: translateX(0);
    }
    .lf-rc-restore-tab:hover {
        background: #0f766e;
        color: #ffffff;
        width: 30px;
    }

    /* Modal Backdrop & Card */
    .lf-rc-modal-backdrop {
        position: fixed;
        inset: 0;
        z-index: 99995;
        background: rgba(15, 23, 42, 0.58);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
        box-sizing: border-box;
    }
    .lf-rc-modal-backdrop.active {
        display: flex;
    }

    .lf-rc-modal-card {
        width: 100%;
        max-width: 520px;
        max-height: 92vh;
        max-height: 92dvh;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: 3px solid #0f766e;
        border-radius: 18px;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.24);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        color: #0f172a;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    .lf-rc-modal-header {
        padding: 16px 20px 14px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        gap: 8px;
        flex-shrink: 0;
    }
    .lf-rc-header-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        width: 100%;
    }
    .lf-rc-header-left {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
        flex: 1 1 auto;
    }
    .lf-rc-header-icon {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: rgba(15, 118, 110, 0.12);
        border: 1px solid rgba(15, 118, 110, 0.24);
        color: #0f766e;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }
    .lf-rc-title {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 16.5px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        line-height: 1.25;
    }
    .lf-rc-subtitle {
        font-size: 12.5px;
        color: #64748b;
        margin: 0;
        line-height: 1.45;
    }
    .lf-rc-close {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
        transition: all 0.15s ease;
    }
    .lf-rc-close:hover {
        background: #fef2f2;
        border-color: #fecaca;
        color: #dc2626;
    }

    #lfReportConcernForm {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
    }

    .lf-rc-modal-body {
        padding: 18px 22px;
        overflow-y: auto;
        flex: 1 1 auto;
        min-height: 0;
        -webkit-overflow-scrolling: touch;
    }

    .lf-rc-field {
        margin-bottom: 14px;
    }
    .lf-rc-label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
        letter-spacing: 0.01em;
    }
    .lf-rc-control {
        width: 100%;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 10px 12px;
        font-size: 13.5px;
        font-family: inherit;
        color: #0f172a;
        outline: none;
        box-sizing: border-box;
        transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
    }
    .lf-rc-control:focus {
        background: #ffffff;
        border-color: #0f766e;
        box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14);
    }
    textarea.lf-rc-control {
        min-height: 112px;
        resize: vertical;
        line-height: 1.55;
    }

    .lf-rc-priority-group {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
    }
    .lf-rc-priority-option {
        position: relative;
        cursor: pointer;
        margin: 0;
    }
    .lf-rc-priority-option input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }
    .lf-rc-priority-pill {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        height: 36px;
        border-radius: 9px;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        color: #475569;
        font-size: 12.5px;
        font-weight: 600;
        transition: all 0.15s ease;
    }
    .lf-rc-priority-option input:checked + .lf-rc-priority-pill {
        background: #f0fdfa;
        border-color: #0f766e;
        color: #0f766e;
        font-weight: 700;
    }
    .lf-rc-priority-option input[value="urgent"]:checked + .lf-rc-priority-pill {
        background: #fef2f2;
        border-color: #dc2626;
        color: #dc2626;
    }

    .lf-rc-char-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 11.5px;
        color: #64748b;
        margin-top: 5px;
    }

    .lf-rc-error-box {
        display: none;
        padding: 10px 12px;
        border-radius: 9px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        font-size: 12.5px;
        font-weight: 600;
        margin-bottom: 14px;
        align-items: center;
        gap: 8px;
    }
    .lf-rc-error-box.show {
        display: flex;
    }

    .lf-rc-success-box {
        display: none;
        text-align: center;
        padding: 16px 8px;
    }
    .lf-rc-success-box.show {
        display: block;
    }
    .lf-rc-success-icon {
        width: 54px;
        height: 54px;
        border-radius: 50%;
        background: #f0fdfa;
        border: 1px solid #99f6e4;
        color: #0f766e;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin: 0 auto 14px;
    }
    .lf-rc-ref-pill {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 999px;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        color: #0f172a;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 14px;
    }

    .lf-rc-modal-footer {
        padding: 14px 22px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        flex-shrink: 0;
    }
    .lf-rc-footer-actions {
        display: flex;
        gap: 8px;
        align-items: center;
    }
    .lf-rc-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 38px;
        padding: 0 16px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        font-family: inherit;
        cursor: pointer;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        transition: all 0.15s ease;
    }
    .lf-rc-btn:hover {
        border-color: #0f766e;
        color: #0f766e;
    }
    .lf-rc-btn-primary {
        background: #0f766e;
        border-color: #0f766e;
        color: #ffffff;
        font-weight: 700;
    }
    .lf-rc-btn-primary:hover {
        background: #0d645d;
        border-color: #0d645d;
        color: #ffffff;
    }
    .lf-rc-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    .lf-rc-btn-subtle {
        background: transparent;
        border-color: transparent;
        color: #64748b;
        padding: 0 8px;
        font-size: 12px;
    }
    .lf-rc-btn-subtle:hover {
        color: #0f766e;
        border-color: transparent;
    }

    /* Toast */
    .lf-rc-toast {
        position: fixed;
        bottom: 24px;
        right: 24px;
        z-index: 99999;
        background: #161925;
        color: #ffffff;
        padding: 10px 15px;
        border-radius: 10px;
        font-size: 12.5px;
        font-weight: 600;
        display: none;
        align-items: center;
        gap: 8px;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.28);
    }
    .lf-rc-toast.show {
        display: inline-flex;
    }

    /* Dark Theme Sync */
    html[data-theme="dark"] .lf-rc-hide-btn {
        background: #1a2234;
        border-color: #2b364f;
        color: #cbd5e1;
    }
    html[data-theme="dark"] .lf-rc-modal-card {
        background: #131926 !important;
        border-color: #232b3e !important;
        color: #f8fafc !important;
    }
    html[data-theme="dark"] .lf-rc-modal-header,
    html[data-theme="dark"] .lf-rc-modal-footer {
        background: #0f1523 !important;
        border-color: #232b3e !important;
    }
    html[data-theme="dark"] .lf-rc-title,
    html[data-theme="dark"] .lf-rc-label {
        color: #f8fafc !important;
    }
    html[data-theme="dark"] .lf-rc-subtitle,
    html[data-theme="dark"] .lf-rc-char-row {
        color: #94a3b8 !important;
    }
    html[data-theme="dark"] .lf-rc-control,
    html[data-theme="dark"] .lf-rc-priority-pill,
    html[data-theme="dark"] .lf-rc-close,
    html[data-theme="dark"] .lf-rc-btn:not(.lf-rc-btn-primary):not(.lf-rc-btn-subtle),
    html[data-theme="dark"] .lf-rc-ref-pill {
        background: #1a2234 !important;
        border-color: #2b364f !important;
        color: #f8fafc !important;
    }
    html[data-theme="dark"] .lf-rc-control:focus {
        border-color: #14b8a6 !important;
    }

    @media (max-width: 768px) {
        .lf-rc-dock {
            right: 14px;
            bottom: 84px;
        }
        .lf-rc-trigger {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            font-size: 16px;
        }
        .lf-rc-tooltip {
            display: none;
        }
        .lf-rc-restore-tab {
            bottom: 90px;
        }
        .lf-rc-modal-backdrop {
            padding: 12px;
        }
        .lf-rc-modal-card {
            max-height: 90vh;
            max-height: 90dvh;
        }
        .lf-rc-modal-header {
            padding: 12px 14px;
            gap: 6px;
        }
        .lf-rc-header-left {
            gap: 8px;
        }
        .lf-rc-header-icon {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            font-size: 13px;
        }
        .lf-rc-title {
            font-size: 15px;
        }
        .lf-rc-close {
            width: 30px;
            height: 30px;
        }
        .lf-rc-subtitle {
            font-size: 12px;
            line-height: 1.45;
        }
        .lf-rc-modal-body {
            padding: 12px 14px;
        }
        .lf-rc-field {
            margin-bottom: 10px;
        }
        .lf-rc-label {
            margin-bottom: 4px;
        }
        .lf-rc-control {
            padding: 8px 11px;
            font-size: 16px !important;
        }
        textarea.lf-rc-control {
            min-height: 78px;
        }
        .lf-rc-priority-pill {
            height: 34px;
        }
        .lf-rc-modal-footer {
            padding: 12px 14px;
            flex-direction: column-reverse;
            align-items: stretch;
            gap: 6px;
        }
        .lf-rc-footer-actions {
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1.4fr;
            gap: 8px;
        }
        .lf-rc-footer-actions .lf-rc-btn {
            width: 100%;
            height: 40px;
        }
        .lf-rc-btn-subtle {
            width: 100%;
            height: 30px;
            justify-content: center;
        }
    }
</style>

<!-- Visible Floating Report Concern Icon Dock -->
<div class="lf-rc-dock" id="lfReportConcernDock">
    <button type="button"
            class="lf-rc-hide-btn"
            id="lfReportConcernHideBtn"
            onclick="setReportConcernHidden(true)"
            title="Hide Report Icon"
            aria-label="Hide Report Concern Icon">
        <i class="fa-solid fa-xmark"></i>
    </button>
    <button type="button"
            class="lf-rc-trigger"
            id="lfReportConcernTrigger"
            onclick="openReportConcernModal()"
            title="Report a Concern"
            aria-label="Report a Concern on Platform Usage">
        <i class="fa-solid fa-flag"></i>
        <span class="lf-rc-tooltip">Report a Concern</span>
    </button>
</div>

<!-- Minimal Right-Edge Tab to Re-Show Icon When Hidden -->
<button type="button"
        class="lf-rc-restore-tab"
        id="lfReportConcernRestoreTab"
        onclick="setReportConcernHidden(false)"
        title="Show Report Concern Icon"
        aria-label="Show Report Concern Icon">
    <i class="fa-solid fa-flag"></i>
</button>

<!-- Report Concern Modal -->
<div class="lf-rc-modal-backdrop" id="lfReportConcernModal" onclick="if (event.target === this) closeReportConcernModal()">
    <div class="lf-rc-modal-card" role="dialog" aria-modal="true" aria-labelledby="lfRcModalTitle">
        <div class="lf-rc-modal-header">
            <div class="lf-rc-header-top">
                <div class="lf-rc-header-left">
                    <span class="lf-rc-header-icon">
                        <i class="fa-solid fa-flag"></i>
                    </span>
                    <h2 class="lf-rc-title" id="lfRcModalTitle">Report a Platform Concern</h2>
                </div>
                <button type="button" class="lf-rc-close" onclick="closeReportConcernModal()" aria-label="Close">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <p class="lf-rc-subtitle">Send feedback, technical issues, or content concerns directly to administrators.</p>
        </div>

        <form id="lfReportConcernForm" onsubmit="submitReportConcern(event)">
            <input type="hidden" id="lfRcPageUrl" name="page_url" value="">

            <div class="lf-rc-modal-body">
                <div class="lf-rc-error-box" id="lfRcErrorBox">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span id="lfRcErrorText">Please complete all required fields.</span>
                </div>

                <div id="lfRcFormFields">
                    <div class="lf-rc-field">
                        <label class="lf-rc-label" for="lfRcCategory">Concern Category</label>
                        <select id="lfRcCategory" name="category" class="lf-rc-control" required>
                            <option value="Technical Bug / Error">Technical Bug / Error</option>
                            <option value="Missing or Inaccurate Legal Content">Missing or Inaccurate Legal Content</option>
                            <option value="Search / Navigation Difficulty">Search / Navigation Difficulty</option>
                            <option value="Account / Subscription Issue">Account / Subscription Issue</option>
                            <option value="Suggestion / General Feedback">Suggestion / General Feedback</option>
                            <option value="Other Concern">Other Concern</option>
                        </select>
                    </div>

                    <div class="lf-rc-field">
                        <label class="lf-rc-label">Urgency</label>
                        <div class="lf-rc-priority-group">
                            <label class="lf-rc-priority-option">
                                <input type="radio" name="priority" value="low">
                                <span class="lf-rc-priority-pill">Low</span>
                            </label>
                            <label class="lf-rc-priority-option">
                                <input type="radio" name="priority" value="normal" checked>
                                <span class="lf-rc-priority-pill">Normal</span>
                            </label>
                            <label class="lf-rc-priority-option">
                                <input type="radio" name="priority" value="urgent">
                                <span class="lf-rc-priority-pill">Urgent</span>
                            </label>
                        </div>
                    </div>

                    <div class="lf-rc-field">
                        <label class="lf-rc-label" for="lfRcSubject" style="padding-top: 20px;">Subject</label>
                        <input type="text"
                               id="lfRcSubject"
                               name="subject"
                               class="lf-rc-control"
                               placeholder="Brief summary of your concern..."
                               minlength="3"
                               maxlength="160"
                               required>
                    </div>

                    <div class="lf-rc-field" style="margin-bottom: 0;">
                        <label class="lf-rc-label" for="lfRcMessage" style="padding-top: 17px;">Describe Your Concern</label>
                        <textarea id="lfRcMessage"
                                  name="message"
                                  class="lf-rc-control"
                                  placeholder="Share what happened, where you encountered it, or how we can help..."
                                  minlength="10"
                                  maxlength="4000"
                                  required></textarea>
                        <div class="lf-rc-char-row">
                            <span>Minimum 10 characters</span>
                            <span><span id="lfRcCharCount">0</span> / 4000</span>
                        </div>
                    </div>
                </div>

                <div class="lf-rc-success-box" id="lfRcSuccessState">
                    <div class="lf-rc-success-icon">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <h3 style="margin: 0 0 6px; font-size: 18px; font-weight: 800;">Concern Sent to Administrators</h3>
                    <p id="lfRcSuccessText" style="margin: 0 0 12px; font-size: 13.5px; color: #64748b; line-height: 1.55;">
                        Your report has been emailed to our team.
                    </p>
                    <div class="lf-rc-ref-pill">Reference: <span id="lfRcRefCode">LF-000000</span></div>
                </div>
            </div>

            <div class="lf-rc-modal-footer" id="lfRcFormFooter">
                <button type="button" class="lf-rc-btn lf-rc-btn-subtle" onclick="setReportConcernHidden(true); closeReportConcernModal();">
                    <i class="fa-regular fa-eye-slash"></i>
                    <span>Hide icon</span>
                </button>
                <div class="lf-rc-footer-actions">
                    <button type="button" class="lf-rc-btn" onclick="closeReportConcernModal()">Cancel</button>
                    <button type="submit" class="lf-rc-btn lf-rc-btn-primary" id="lfRcSubmitBtn">
                        <i class="fa-solid fa-paper-plane"></i>
                        <span>Send Report</span>
                    </button>
                </div>
            </div>

            <div class="lf-rc-modal-footer" id="lfRcSuccessFooter" style="display: none; justify-content: flex-end;">
                <button type="button" class="lf-rc-btn lf-rc-btn-primary" onclick="closeReportConcernModal()">Done</button>
            </div>
        </form>
    </div>
</div>

<div class="lf-rc-toast" id="lfRcToast">
    <i class="fa-solid fa-circle-info" style="color: #10b981;"></i>
    <span id="lfRcToastText">Updated</span>
</div>

<script id="lf-report-concern-script">
(function () {
    const STORAGE_KEY = 'lf_report_concern_hidden';
    const CSRF_TOKEN = (document.querySelector('meta[name="csrf-token"]') || {}).content || '{{ csrf_token() }}';

    function isHiddenPref() {
        try {
            return localStorage.getItem(STORAGE_KEY) === '1';
        } catch (e) {
            return false;
        }
    }

    function syncVisibilityUI(hidden) {
        const dock = document.getElementById('lfReportConcernDock');
        const restoreTab = document.getElementById('lfReportConcernRestoreTab');
        if (dock) dock.classList.toggle('is-hidden', hidden);
        if (restoreTab) restoreTab.classList.toggle('is-visible', hidden);

        document.querySelectorAll('.lf-rc-menu-label').forEach(function (el) {
            el.textContent = hidden ? 'Show Report Icon' : 'Hide Report Icon';
        });
        document.querySelectorAll('.lf-rc-menu-icon').forEach(function (el) {
            el.className = hidden
                ? 'fa-regular fa-flag lf-rc-menu-icon'
                : 'fa-solid fa-flag lf-rc-menu-icon';
        });
    }

    function showToast(text) {
        const toast = document.getElementById('lfRcToast');
        const label = document.getElementById('lfRcToastText');
        if (!toast || !label) return;
        label.textContent = text;
        toast.classList.add('show');
        clearTimeout(window._lfRcToastTimer);
        window._lfRcToastTimer = setTimeout(function () {
            toast.classList.remove('show');
        }, 2600);
    }

    window.setReportConcernHidden = function (hidden) {
        try {
            localStorage.setItem(STORAGE_KEY, hidden ? '1' : '0');
        } catch (e) {}
        syncVisibilityUI(!!hidden);
        showToast(hidden ? 'Report Concern icon hidden (use menu or edge tab to restore)' : 'Report Concern icon visible');
    };

    window.toggleReportConcernVisibility = function () {
        window.setReportConcernHidden(!isHiddenPref());
    };

    window.openReportConcernModal = function () {
        const modal = document.getElementById('lfReportConcernModal');
        const form = document.getElementById('lfReportConcernForm');
        const fields = document.getElementById('lfRcFormFields');
        const footer = document.getElementById('lfRcFormFooter');
        const successBox = document.getElementById('lfRcSuccessState');
        const successFooter = document.getElementById('lfRcSuccessFooter');
        const errBox = document.getElementById('lfRcErrorBox');
        const pageUrlInput = document.getElementById('lfRcPageUrl');
        const charCount = document.getElementById('lfRcCharCount');

        if (!modal) return;
        if (form) form.reset();
        if (fields) fields.style.display = 'block';
        if (footer) footer.style.display = 'flex';
        if (successBox) successBox.classList.remove('show');
        if (successFooter) successFooter.style.display = 'none';
        if (errBox) errBox.classList.remove('show');
        if (charCount) charCount.textContent = '0';
        if (pageUrlInput) pageUrlInput.value = window.location.href;

        modal.classList.add('active');
    };

    window.closeReportConcernModal = function () {
        const modal = document.getElementById('lfReportConcernModal');
        if (modal) modal.classList.remove('active');
    };

    window.submitReportConcern = function (e) {
        e.preventDefault();
        const errBox = document.getElementById('lfRcErrorBox');
        const errText = document.getElementById('lfRcErrorText');
        const submitBtn = document.getElementById('lfRcSubmitBtn');
        const fields = document.getElementById('lfRcFormFields');
        const footer = document.getElementById('lfRcFormFooter');
        const successBox = document.getElementById('lfRcSuccessState');
        const successFooter = document.getElementById('lfRcSuccessFooter');
        const successText = document.getElementById('lfRcSuccessText');
        const refCode = document.getElementById('lfRcRefCode');

        const category = (document.getElementById('lfRcCategory') || {}).value || '';
        const priorityRadio = document.querySelector('input[name="priority"]:checked');
        const priority = priorityRadio ? priorityRadio.value : 'normal';
        const subject = ((document.getElementById('lfRcSubject') || {}).value || '').trim();
        const message = ((document.getElementById('lfRcMessage') || {}).value || '').trim();
        const pageUrl = (document.getElementById('lfRcPageUrl') || {}).value || window.location.href;

        if (errBox) errBox.classList.remove('show');

        if (subject.length < 3) {
            if (errText) errText.textContent = 'Please enter a subject of at least 3 characters.';
            if (errBox) errBox.classList.add('show');
            return;
        }
        if (message.length < 10) {
            if (errText) errText.textContent = 'Please provide at least 10 characters describing your concern.';
            if (errBox) errBox.classList.add('show');
            return;
        }

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i><span>Sending...</span>';
        }

        fetch('{{ route('accounts.report_concern') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                category: category,
                priority: priority,
                subject: subject,
                message: message,
                page_url: pageUrl
            })
        })
        .then(function (res) {
            return res.json().then(function (data) {
                return { ok: res.ok, data: data };
            });
        })
        .then(function (result) {
            if (!result.ok || !result.data || !result.data.success) {
                const msg = (result.data && (result.data.message || (result.data.errors && Object.values(result.data.errors).flat()[0])))
                    || 'Could not send your concern. Please try again.';
                if (errText) errText.textContent = msg;
                if (errBox) errBox.classList.add('show');
                return;
            }

            if (fields) fields.style.display = 'none';
            if (footer) footer.style.display = 'none';
            if (successText && result.data.message) successText.textContent = result.data.message;
            if (refCode && result.data.reference) refCode.textContent = result.data.reference;
            if (successBox) successBox.classList.add('show');
            if (successFooter) successFooter.style.display = 'flex';
        })
        .catch(function () {
            if (errText) errText.textContent = 'Network error while sending report. Please try again.';
            if (errBox) errBox.classList.add('show');
        })
        .finally(function () {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fa-solid fa-paper-plane"></i><span>Send Report</span>';
            }
        });
    };

    const msgInput = document.getElementById('lfRcMessage');
    if (msgInput) {
        msgInput.addEventListener('input', function () {
            const countEl = document.getElementById('lfRcCharCount');
            if (countEl) countEl.textContent = msgInput.value.length;
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            const modal = document.getElementById('lfReportConcernModal');
            if (modal && modal.classList.contains('active')) {
                window.closeReportConcernModal();
            }
        }
    });

    syncVisibilityUI(isHiddenPref());
})();
</script>
@endonce
@endauth
