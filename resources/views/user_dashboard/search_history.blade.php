@extends('layouts.user')

@section('title', 'Search History')

@section('styles')
<style>
    /* ============================================
       SEARCH HISTORY WORKSPACE
       ============================================ */
    .sh-header-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .sh-header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .sh-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 38px;
        padding: 0 15px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none !important;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease, transform 0.15s ease;
        white-space: nowrap;
        border: 1px solid var(--lf-border-mid, #cbd5e1);
        background: var(--lf-white, #ffffff);
        color: var(--lf-text, #0f172a);
        font-family: inherit;
    }

    .sh-btn:hover {
        border-color: var(--lf-teal, #0f766e);
        color: var(--lf-teal, #0f766e);
        background: var(--lf-teal-tint, #f0fdfa);
    }

    .sh-btn-primary {
        background: var(--lf-teal, #0f766e);
        border-color: var(--lf-teal, #0f766e);
        color: #ffffff !important;
    }

    .sh-btn-primary:hover {
        background: var(--lf-teal-hover, #0d645d);
        border-color: var(--lf-teal-hover, #0d645d);
        color: #ffffff !important;
    }

    .sh-btn-danger {
        color: #dc2626;
        border-color: #fecaca;
        background: #fef2f2;
    }

    .sh-btn-danger:hover {
        background: #dc2626;
        border-color: #dc2626;
        color: #ffffff !important;
    }

    .sh-btn:disabled {
        opacity: 0.45;
        cursor: not-allowed;
        pointer-events: none;
    }

    /* 4-Card Insights Grid */
    .sh-stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 22px;
    }

    .sh-stat-card {
        background: var(--lf-surface, #f8fafc);
        border: 1px solid var(--lf-border, #e2e8f0);
        border-radius: 14px;
        padding: 16px 18px;
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    .sh-stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 11px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
        background: var(--lf-teal-tint, #f0fdfa);
        color: var(--lf-teal, #0f766e);
        border: 1px solid var(--lf-teal-border, #99f6e4);
    }

    .sh-stat-icon.is-ink {
        background: #eff6ff;
        color: #1d4ed8;
        border-color: #bfdbfe;
    }

    .sh-stat-icon.is-purple {
        background: #f5f3ff;
        color: #6d28d9;
        border-color: #ddd6fe;
    }

    .sh-stat-icon.is-amber {
        background: #fef3c7;
        color: #b45309;
        border-color: #fde68a;
    }

    .sh-stat-value {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 22px;
        font-weight: 800;
        color: var(--lf-text, #0f172a);
        line-height: 1.15;
    }

    .sh-stat-label {
        font-size: 12px;
        font-weight: 600;
        color: var(--lf-muted, #64748b);
        margin-top: 2px;
    }

    /* Quick Strip (Pinned + Frequent) */
    .sh-quick-strip {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 22px;
    }

    .sh-quick-strip.is-single {
        grid-template-columns: 1fr;
    }

    .sh-strip-box {
        background: var(--lf-surface, #f8fafc);
        border: 1px solid var(--lf-border, #e2e8f0);
        border-radius: 14px;
        padding: 14px 16px;
        min-width: 0;
    }

    .sh-strip-title {
        font-size: 11.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--lf-muted, #64748b);
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 10px;
    }

    .sh-chip-list {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .sh-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 10px;
        border-radius: 999px;
        background: var(--lf-white, #ffffff);
        border: 1px solid var(--lf-border-mid, #cbd5e1);
        color: var(--lf-text, #0f172a);
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none !important;
        max-width: 100%;
        transition: border-color 0.15s ease, color 0.15s ease, background-color 0.15s ease;
    }

    .sh-chip a {
        color: inherit;
        text-decoration: none !important;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        max-width: 210px;
    }

    .sh-chip:hover {
        border-color: var(--lf-teal, #0f766e);
        color: var(--lf-teal, #0f766e);
        background: var(--lf-teal-tint, #f0fdfa);
    }

    .sh-chip-unpin {
        background: none;
        border: none;
        color: var(--lf-muted, #64748b);
        cursor: pointer;
        padding: 0 2px;
        font-size: 12px;
        line-height: 1;
    }

    .sh-chip-unpin:hover {
        color: #dc2626;
    }

    .sh-hit-pill {
        background: var(--lf-teal-tint, #f0fdfa);
        color: var(--lf-teal, #0f766e);
        border: 1px solid var(--lf-teal-border, #99f6e4);
        border-radius: 999px;
        padding: 1px 7px;
        font-size: 11px;
        font-weight: 700;
    }

    /* Filter & Sort Bar */
    .sh-filter-form {
        background: var(--lf-surface, #f8fafc);
        border: 1px solid var(--lf-border, #e2e8f0);
        border-radius: 14px;
        padding: 14px;
        margin-bottom: 18px;
    }

    .sh-filter-row {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }

    .sh-search-wrap {
        position: relative;
        flex: 1 1 240px;
        min-width: 0;
    }

    .sh-search-wrap i {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--lf-muted, #64748b);
        font-size: 13px;
        pointer-events: none;
    }

    .sh-input,
    .sh-select {
        height: 40px;
        background: var(--lf-white, #ffffff);
        border: 1px solid var(--lf-border-mid, #cbd5e1);
        border-radius: 10px;
        color: var(--lf-text, #0f172a);
        font-size: 13.5px;
        font-family: inherit;
        font-weight: 500;
        outline: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .sh-input {
        width: 100%;
        padding: 0 14px 0 36px;
        box-sizing: border-box;
    }

    .sh-select {
        padding: 0 12px;
        cursor: pointer;
    }

    .sh-input:focus,
    .sh-select:focus {
        border-color: var(--lf-teal, #0f766e);
        box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14);
    }

    .sh-scope-pills {
        display: inline-flex;
        background: var(--lf-white, #ffffff);
        border: 1px solid var(--lf-border-mid, #cbd5e1);
        border-radius: 10px;
        padding: 3px;
        gap: 3px;
        height: 40px;
        align-items: center;
    }

    .sh-scope-pill {
        border: none;
        background: transparent;
        color: var(--lf-muted, #64748b);
        font-size: 12.5px;
        font-weight: 600;
        padding: 5px 11px;
        border-radius: 7px;
        cursor: pointer;
        height: 100%;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-family: inherit;
    }

    .sh-scope-pill.active {
        background: var(--lf-teal, #0f766e);
        color: #ffffff;
    }

    /* Bulk Toolbar */
    .sh-bulk-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding: 10px 14px;
        border-radius: 12px;
        background: var(--lf-surface, #f8fafc);
        border: 1px solid var(--lf-border, #e2e8f0);
        margin-bottom: 18px;
    }

    .sh-select-all-label {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        font-size: 13px;
        font-weight: 600;
        color: var(--lf-text, #0f172a);
        cursor: pointer;
        user-select: none;
    }

    .sh-checkbox {
        width: 17px;
        height: 17px;
        accent-color: #0f766e;
        cursor: pointer;
        flex-shrink: 0;
    }

    /* Timeline Groups & Rows */
    .sh-group {
        margin-bottom: 24px;
    }

    .sh-group:last-child {
        margin-bottom: 0;
    }

    .sh-group-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 10px;
        padding: 0 4px;
    }

    .sh-group-title {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--lf-muted, #64748b);
    }

    .sh-group-count {
        font-size: 11.5px;
        font-weight: 700;
        color: var(--lf-muted, #64748b);
        background: var(--lf-surface, #f8fafc);
        border: 1px solid var(--lf-border, #e2e8f0);
        border-radius: 999px;
        padding: 2px 9px;
    }

    .sh-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .sh-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 14px 16px;
        background: var(--lf-white, #ffffff);
        border: 1px solid var(--lf-border, #e2e8f0);
        border-left: 3px solid var(--lf-teal, #0f766e);
        border-radius: 13px;
        transition: border-color 0.15s ease, box-shadow 0.15s ease, opacity 0.2s ease, transform 0.2s ease;
    }

    .sh-row:hover {
        border-color: var(--lf-teal, #0f766e);
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
    }

    .sh-row.is-pinned {
        border-left-color: #d97706;
    }

    .sh-row-left {
        display: flex;
        align-items: center;
        gap: 12px;
        flex: 1 1 auto;
        min-width: 0;
    }

    .sh-pin-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1px solid var(--lf-border, #e2e8f0);
        background: var(--lf-surface, #f8fafc);
        color: var(--lf-muted, #64748b);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
        transition: all 0.15s ease;
    }

    .sh-pin-btn:hover {
        border-color: #f59e0b;
        color: #d97706;
        background: #fffbeb;
    }

    .sh-pin-btn.pinned {
        background: #fef3c7;
        border-color: #f59e0b;
        color: #b45309;
    }

    .sh-row-content {
        flex: 1 1 auto;
        min-width: 0;
    }

    .sh-query-link {
        display: inline-block;
        max-width: 100%;
        font-size: 15px;
        font-weight: 700;
        color: var(--lf-text, #0f172a);
        text-decoration: none !important;
        word-break: break-word;
        line-height: 1.35;
    }

    .sh-query-link:hover {
        color: var(--lf-teal, #0f766e);
    }

    .sh-meta-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 5px;
    }

    .sh-cat-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 2px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        background: var(--lf-teal-tint, #f0fdfa);
        color: var(--lf-teal, #0f766e);
        border: 1px solid var(--lf-teal-border, #99f6e4);
    }

    .sh-results-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
        background: var(--lf-surface, #f8fafc);
        color: var(--lf-body, #334155);
        border: 1px solid var(--lf-border, #e2e8f0);
    }

    .sh-time {
        font-size: 12px;
        color: var(--lf-muted, #64748b);
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .sh-row-actions {
        display: flex;
        align-items: center;
        gap: 7px;
        flex-shrink: 0;
    }

    .sh-action-btn {
        height: 34px;
        padding: 0 11px;
        border-radius: 8px;
        border: 1px solid var(--lf-border-mid, #cbd5e1);
        background: var(--lf-white, #ffffff);
        color: var(--lf-text, #0f172a);
        font-size: 12.5px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        cursor: pointer;
        text-decoration: none !important;
        transition: all 0.15s ease;
        font-family: inherit;
    }

    .sh-action-btn.is-run {
        background: var(--lf-ink, #161925);
        border-color: var(--lf-ink, #161925);
        color: #ffffff !important;
    }

    .sh-action-btn.is-run:hover {
        background: var(--lf-teal, #0f766e);
        border-color: var(--lf-teal, #0f766e);
    }

    .sh-action-btn.is-copy:hover {
        border-color: var(--lf-teal, #0f766e);
        color: var(--lf-teal, #0f766e);
        background: var(--lf-teal-tint, #f0fdfa);
    }

    .sh-action-btn.is-del {
        width: 34px;
        padding: 0;
        color: var(--lf-muted, #64748b);
    }

    .sh-action-btn.is-del:hover {
        background: #fef2f2;
        border-color: #fecaca;
        color: #dc2626;
    }

    /* Pagination */
    .sh-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 22px;
        padding-top: 16px;
        border-top: 1px solid var(--lf-border, #e2e8f0);
    }

    .sh-page-summary {
        font-size: 12.5px;
        color: var(--lf-muted, #64748b);
        font-weight: 500;
    }

    .sh-page-links {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .sh-page-pill {
        min-width: 34px;
        height: 34px;
        padding: 0 10px;
        border-radius: 8px;
        border: 1px solid var(--lf-border-mid, #cbd5e1);
        background: var(--lf-white, #ffffff);
        color: var(--lf-text, #0f172a);
        font-size: 12.5px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none !important;
    }

    .sh-page-pill:hover:not(.disabled):not(.active) {
        border-color: var(--lf-teal, #0f766e);
        color: var(--lf-teal, #0f766e);
    }

    .sh-page-pill.active {
        background: var(--lf-teal, #0f766e);
        border-color: var(--lf-teal, #0f766e);
        color: #ffffff;
    }

    .sh-page-pill.disabled {
        opacity: 0.45;
        pointer-events: none;
    }

    /* Empty State */
    .sh-empty {
        text-align: center;
        padding: 52px 20px;
        background: var(--lf-surface, #f8fafc);
        border: 1px dashed var(--lf-border-mid, #cbd5e1);
        border-radius: 16px;
    }

    .sh-empty-icon {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        background: var(--lf-teal-tint, #f0fdfa);
        border: 1px solid var(--lf-teal-border, #99f6e4);
        color: var(--lf-teal, #0f766e);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin: 0 auto 14px;
    }

    .sh-empty h3 {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 18px;
        font-weight: 700;
        color: var(--lf-text, #0f172a);
        margin-bottom: 6px;
    }

    .sh-empty p {
        font-size: 13.5px;
        color: var(--lf-muted, #64748b);
        max-width: 440px;
        margin: 0 auto 18px;
    }

    /* Clear History Modal */
    .sh-modal-backdrop {
        position: fixed;
        inset: 0;
        z-index: 99990;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .sh-modal-backdrop.active {
        display: flex;
    }

    .sh-modal-card {
        width: 100%;
        max-width: 460px;
        background: var(--lf-white, #ffffff);
        border: 1px solid var(--lf-border, #e2e8f0);
        border-top: 3px solid var(--lf-teal, #0f766e);
        border-radius: 16px;
        box-shadow: 0 24px 54px rgba(15, 23, 42, 0.22);
        overflow: hidden;
    }

    .sh-modal-header {
        padding: 18px 20px 14px;
        border-bottom: 1px solid var(--lf-border, #e2e8f0);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .sh-modal-header h3 {
        font-size: 17px;
        font-weight: 800;
        color: var(--lf-text, #0f172a);
        margin: 0;
    }

    .sh-modal-body {
        padding: 18px 20px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .sh-radio-card {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 12px 14px;
        border-radius: 11px;
        border: 1px solid var(--lf-border, #e2e8f0);
        background: var(--lf-surface, #f8fafc);
        cursor: pointer;
    }

    .sh-radio-card input {
        margin-top: 3px;
        accent-color: #0f766e;
    }

    .sh-radio-title {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--lf-text, #0f172a);
    }

    .sh-radio-desc {
        font-size: 12px;
        color: var(--lf-muted, #64748b);
        margin-top: 2px;
    }

    .sh-modal-footer {
        padding: 14px 20px;
        border-top: 1px solid var(--lf-border, #e2e8f0);
        background: var(--lf-surface, #f8fafc);
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    /* Toast */
    .sh-toast {
        position: fixed;
        bottom: 24px;
        right: 24px;
        z-index: 99999;
        background: #161925;
        color: #ffffff;
        padding: 11px 16px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.25);
        display: none;
        align-items: center;
        gap: 8px;
    }

    .sh-toast.show {
        display: inline-flex;
    }

    /* Dark theme adjustments */
    html[data-theme="dark"] .sh-stat-card,
    html[data-theme="dark"] .sh-strip-box,
    html[data-theme="dark"] .sh-filter-form,
    html[data-theme="dark"] .sh-bulk-bar,
    html[data-theme="dark"] .sh-row,
    html[data-theme="dark"] .sh-chip,
    html[data-theme="dark"] .sh-input,
    html[data-theme="dark"] .sh-select,
    html[data-theme="dark"] .sh-scope-pills,
    html[data-theme="dark"] .sh-btn:not(.sh-btn-primary):not(.sh-btn-danger),
    html[data-theme="dark"] .sh-action-btn:not(.is-run),
    html[data-theme="dark"] .sh-page-pill:not(.active),
    html[data-theme="dark"] .sh-modal-card,
    html[data-theme="dark"] .sh-radio-card,
    html[data-theme="dark"] .sh-empty {
        background: #1a2234 !important;
        border-color: #2b364f !important;
        color: #f8fafc !important;
    }

    html[data-theme="dark"] .sh-modal-footer {
        background: #131926 !important;
        border-color: #232b3e !important;
    }

    html[data-theme="dark"] .sh-stat-value,
    html[data-theme="dark"] .sh-query-link,
    html[data-theme="dark"] .sh-select-all-label,
    html[data-theme="dark"] .sh-modal-header h3,
    html[data-theme="dark"] .sh-radio-title,
    html[data-theme="dark"] .sh-empty h3 {
        color: #f8fafc !important;
    }

    html[data-theme="dark"] .sh-stat-label,
    html[data-theme="dark"] .sh-strip-title,
    html[data-theme="dark"] .sh-group-title,
    html[data-theme="dark"] .sh-time,
    html[data-theme="dark"] .sh-radio-desc,
    html[data-theme="dark"] .sh-empty p {
        color: #94a3b8 !important;
    }

    html[data-theme="dark"] .sh-pin-btn:not(.pinned) {
        background: #131926 !important;
        border-color: #2b364f !important;
        color: #94a3b8 !important;
    }

    /* Mobile Responsiveness */
    @media (max-width: 991px) {
        .sh-stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .sh-quick-strip {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .sh-header-actions {
            width: 100%;
        }
        .sh-header-actions .sh-btn {
            flex: 1 1 auto;
            font-size: 12.5px;
            padding: 0 10px;
        }
        .sh-stats-grid {
            gap: 10px;
        }
        .sh-stat-card {
            padding: 12px;
            gap: 10px;
        }
        .sh-stat-icon {
            width: 36px;
            height: 36px;
            font-size: 14px;
        }
        .sh-stat-value {
            font-size: 18px;
        }
        .sh-filter-row {
            flex-direction: column;
            align-items: stretch;
        }
        .sh-search-wrap {
            flex: none;
            width: 100%;
        }
        .sh-input,
        .sh-select {
            width: 100%;
            font-size: 16px !important;
        }
        .sh-scope-pills {
            width: 100%;
        }
        .sh-scope-pill {
            flex: 1;
            justify-content: center;
        }
        .sh-row {
            flex-direction: column;
            align-items: stretch;
            padding: 14px;
            gap: 12px;
        }
        .sh-row-actions {
            width: 100%;
            padding-top: 10px;
            border-top: 1px solid var(--lf-border, #e2e8f0);
        }
        .sh-action-btn.is-run,
        .sh-action-btn.is-copy {
            flex: 1;
        }
        .sh-pagination {
            justify-content: center;
            text-align: center;
        }
    }
</style>
@endsection

@section('content')
<div class="content-card">
    {{-- Header Row --}}
    <div class="sh-header-row">
        <div>
            <h1 class="card-title" style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <i class="fa-solid fa-clock-rotate-left" style="color: #0f766e; font-size: 21px;"></i>
                <span>Search History</span>
                <span class="badge" style="background: rgba(15, 118, 110, 0.14); color: #0f766e; border: 1px solid rgba(15, 118, 110, 0.3); padding: 2px 10px; border-radius: 999px; font-size: 12.5px; font-weight: 700;">
                    <span id="shHeaderCount">{{ $stats['total'] }}</span>
                </span>
            </h1>
            <p class="card-subtitle" style="margin-bottom: 0;">Review, filter, pin, export, or re-run every legal research query across Ghana's Constitution, statutes, and case law.</p>
        </div>

        <div class="sh-header-actions">
            <a href="/?quick_search=1" class="sh-btn sh-btn-primary">
                <i class="fa-solid fa-magnifying-glass"></i>
                <span>New Search</span>
            </a>
            <a href="{{ route('accounts.search_history.export', request()->query()) }}" class="sh-btn" title="Download filtered search history as CSV">
                <i class="fa-solid fa-file-csv"></i>
                <span>Export CSV</span>
            </a>
            @if($stats['total'] > 0)
                <button type="button" class="sh-btn sh-btn-danger" onclick="openShClearModal()">
                    <i class="fa-solid fa-broom"></i>
                    <span>Clear History</span>
                </button>
            @endif
        </div>
    </div>

    {{-- 4-Card Insights Strip --}}
    <div class="sh-stats-grid">
        <div class="sh-stat-card">
            <div class="sh-stat-icon">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
            <div>
                <div class="sh-stat-value" id="shStatTotal">{{ $stats['total'] }}</div>
                <div class="sh-stat-label">Total Searches</div>
            </div>
        </div>
        <div class="sh-stat-card">
            <div class="sh-stat-icon is-ink">
                <i class="fa-solid fa-tags"></i>
            </div>
            <div>
                <div class="sh-stat-value" id="shStatUnique">{{ $stats['unique_queries'] }}</div>
                <div class="sh-stat-label">Unique Queries</div>
            </div>
        </div>
        <div class="sh-stat-card">
            <div class="sh-stat-icon is-purple">
                <i class="fa-solid fa-calendar-week"></i>
            </div>
            <div>
                <div class="sh-stat-value" id="shStatWeek">{{ $stats['this_week'] }}</div>
                <div class="sh-stat-label">Last 7 Days</div>
            </div>
        </div>
        <div class="sh-stat-card">
            <div class="sh-stat-icon is-amber">
                <i class="fa-solid fa-thumbtack"></i>
            </div>
            <div>
                <div class="sh-stat-value" id="shStatPinned">{{ $stats['pinned'] }}</div>
                <div class="sh-stat-label">Pinned Favorites</div>
            </div>
        </div>
    </div>

    {{-- Pinned & Frequent Quick Strip --}}
    @if($pinnedSearches->count() > 0 || $topQueries->count() > 0)
        <div class="sh-quick-strip {{ ($pinnedSearches->count() > 0 && $topQueries->count() > 0) ? '' : 'is-single' }}">
            @if($pinnedSearches->count() > 0)
                <div class="sh-strip-box">
                    <div class="sh-strip-title">
                        <i class="fa-solid fa-thumbtack" style="color: #d97706;"></i>
                        <span>Pinned Favorites</span>
                    </div>
                    <div class="sh-chip-list">
                        @foreach($pinnedSearches as $pinned)
                            <span class="sh-chip" data-pin-chip="{{ $pinned->id }}">
                                <a href="{{ $pinned->replay_url }}" title="Run &quot;{{ $pinned->search_text }}&quot;">{{ $pinned->search_text }}</a>
                                <button type="button" class="sh-chip-unpin" onclick="toggleShPin({{ $pinned->id }})" title="Unpin">&times;</button>
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($topQueries->count() > 0)
                <div class="sh-strip-box">
                    <div class="sh-strip-title">
                        <i class="fa-solid fa-fire" style="color: #0f766e;"></i>
                        <span>Most Searched</span>
                    </div>
                    <div class="sh-chip-list">
                        @foreach($topQueries as $top)
                            <a href="{{ url('main_home_search') . '?' . http_build_query(['search_text' => $top->search_text]) }}" class="sh-chip">
                                <span>{{ \Illuminate\Support\Str::limit($top->search_text, 34) }}</span>
                                <span class="sh-hit-pill">&times;{{ $top->hit_count }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    @endif

    {{-- Filter & Sort Controls --}}
    <form method="GET" action="{{ route('accounts.search_history') }}" class="sh-filter-form" id="shFilterForm">
        <input type="hidden" name="scope" id="shScopeInput" value="{{ $filters['scope'] }}">
        <div class="sh-filter-row">
            <div class="sh-search-wrap">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text"
                       name="q"
                       value="{{ $filters['q'] }}"
                       class="sh-input"
                       placeholder="Filter saved searches by keyword...">
            </div>

            <select name="category" class="sh-select" onchange="this.form.submit()">
                <option value="all_filter" {{ $filters['category'] === 'all_filter' ? 'selected' : '' }}>Any Collection</option>
                @foreach($categoryLabels as $catKey => $catLabel)
                    <option value="{{ $catKey }}" {{ $filters['category'] === $catKey ? 'selected' : '' }}>{{ $catLabel }}</option>
                @endforeach
            </select>

            <select name="date_range" class="sh-select" onchange="this.form.submit()">
                <option value="all" {{ $filters['date_range'] === 'all' ? 'selected' : '' }}>All Time</option>
                <option value="today" {{ $filters['date_range'] === 'today' ? 'selected' : '' }}>Today</option>
                <option value="7d" {{ $filters['date_range'] === '7d' ? 'selected' : '' }}>Last 7 Days</option>
                <option value="30d" {{ $filters['date_range'] === '30d' ? 'selected' : '' }}>Last 30 Days</option>
                <option value="90d" {{ $filters['date_range'] === '90d' ? 'selected' : '' }}>Last 90 Days</option>
            </select>

            <select name="sort" class="sh-select" onchange="this.form.submit()">
                <option value="newest" {{ $filters['sort'] === 'newest' ? 'selected' : '' }}>Newest First</option>
                <option value="oldest" {{ $filters['sort'] === 'oldest' ? 'selected' : '' }}>Oldest First</option>
                <option value="results_desc" {{ $filters['sort'] === 'results_desc' ? 'selected' : '' }}>Most Results</option>
                <option value="alpha" {{ $filters['sort'] === 'alpha' ? 'selected' : '' }}>Alphabetical (A–Z)</option>
            </select>

            <div class="sh-scope-pills" role="group" aria-label="Scope filter">
                <button type="button" class="sh-scope-pill {{ $filters['scope'] !== 'pinned' ? 'active' : '' }}" onclick="setShScope('all')">All</button>
                <button type="button" class="sh-scope-pill {{ $filters['scope'] === 'pinned' ? 'active' : '' }}" onclick="setShScope('pinned')">
                    <i class="fa-solid fa-thumbtack" style="font-size: 11px;"></i> Pinned
                </button>
            </div>

            <button type="submit" class="sh-btn sh-btn-primary">Filter</button>
            @if($hasActiveFilters)
                <a href="{{ route('accounts.search_history') }}" class="sh-btn">Reset</a>
            @endif
        </div>
    </form>

    @if($searches->count() > 0)
        {{-- Bulk Action Toolbar --}}
        <div class="sh-bulk-bar">
            <label class="sh-select-all-label">
                <input type="checkbox" id="shSelectAll" class="sh-checkbox" onchange="toggleSelectAllSh(this)">
                <span>Select all on page (<span id="shSelectedCount">0</span> selected)</span>
            </label>
            <button type="button" id="shBulkDeleteBtn" class="sh-btn sh-btn-danger" disabled onclick="bulkDeleteSh()">
                <i class="fa-solid fa-trash-can"></i>
                <span>Delete Selected</span>
            </button>
        </div>

        {{-- Date-Grouped Timeline --}}
        <div id="shTimeline">
            @foreach($groupedSearches as $groupTitle => $items)
                <div class="sh-group" data-group-block>
                    <div class="sh-group-header">
                        <span class="sh-group-title">{{ $groupTitle }}</span>
                        <span class="sh-group-count" data-group-count>{{ $items->count() }}</span>
                    </div>

                    <div class="sh-list">
                        @foreach($items as $item)
                            @php
                                $dt = $item->searched_at ? \Carbon\Carbon::parse($item->searched_at) : null;
                            @endphp
                            <div class="sh-row {{ $item->is_pinned ? 'is-pinned' : '' }}" id="sh-row-{{ $item->id }}">
                                <div class="sh-row-left">
                                    <input type="checkbox" class="sh-checkbox sh-row-check" value="{{ $item->id }}" onchange="updateShBulkState()">

                                    <button type="button"
                                            class="sh-pin-btn {{ $item->is_pinned ? 'pinned' : '' }}"
                                            id="sh-pin-{{ $item->id }}"
                                            onclick="toggleShPin({{ $item->id }})"
                                            title="{{ $item->is_pinned ? 'Unpin search' : 'Pin to favorites' }}">
                                        <i class="fa-solid fa-thumbtack"></i>
                                    </button>

                                    <div class="sh-row-content">
                                        <a href="{{ $item->replay_url }}" class="sh-query-link">
                                            {{ $item->search_text }}
                                        </a>
                                        <div class="sh-meta-row">
                                            <span class="sh-cat-badge">
                                                <i class="fa-solid fa-layer-group" style="font-size: 10px;"></i>
                                                {{ $item->category_label }}
                                            </span>
                                            @if($item->results_count !== null)
                                                <span class="sh-results-badge">
                                                    <i class="fa-solid fa-file-lines" style="font-size: 10px;"></i>
                                                    {{ number_format((int) $item->results_count) }} {{ (int) $item->results_count === 1 ? 'result' : 'results' }}
                                                </span>
                                            @endif
                                            @if($dt)
                                                <span class="sh-time" title="{{ $dt->format('M j, Y g:i A') }}">
                                                    <i class="fa-regular fa-clock"></i>
                                                    <span>{{ $dt->diffForHumans() }} &middot; {{ $dt->format('M j, Y · g:i A') }}</span>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="sh-row-actions">
                                    <a href="{{ $item->replay_url }}" class="sh-action-btn is-run" title="Run search again">
                                        <i class="fa-solid fa-play" style="font-size: 11px;"></i>
                                        <span>Run Again</span>
                                    </a>
                                    <button type="button"
                                            class="sh-action-btn is-copy"
                                            data-copy-query="{{ e($item->search_text) }}"
                                            onclick="copyShQuery(this)"
                                            title="Copy search query">
                                        <i class="fa-regular fa-copy"></i>
                                        <span>Copy</span>
                                    </button>
                                    <button type="button"
                                            class="sh-action-btn is-del"
                                            onclick="deleteShItem({{ $item->id }})"
                                            title="Delete from history">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($searches->hasPages())
            <div class="sh-pagination">
                <div class="sh-page-summary">
                    Showing {{ $searches->firstItem() }}–{{ $searches->lastItem() }} of {{ $searches->total() }} searches
                </div>
                <div class="sh-page-links">
                    <a href="{{ $searches->previousPageUrl() ?: '#' }}" class="sh-page-pill {{ $searches->onFirstPage() ? 'disabled' : '' }}">
                        <i class="fa-solid fa-chevron-left"></i>
                    </a>
                    @php
                        $currentP = $searches->currentPage();
                        $lastP = $searches->lastPage();
                        $startP = max(1, $currentP - 2);
                        $endP = min($lastP, $currentP + 2);
                    @endphp
                    @for($p = $startP; $p <= $endP; $p++)
                        <a href="{{ $searches->url($p) }}" class="sh-page-pill {{ $p === $currentP ? 'active' : '' }}">{{ $p }}</a>
                    @endfor
                    <a href="{{ $searches->nextPageUrl() ?: '#' }}" class="sh-page-pill {{ !$searches->hasMorePages() ? 'disabled' : '' }}">
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                </div>
            </div>
        @endif
    @else
        {{-- Empty States --}}
        <div class="sh-empty">
            <div class="sh-empty-icon">
                <i class="fa-solid {{ $hasActiveFilters ? 'fa-filter-circle-xmark' : 'fa-clock-rotate-left' }}"></i>
            </div>
            @if($hasActiveFilters)
                <h3>No Matching Searches</h3>
                <p>No search queries in your history match the current keyword, collection, or date filters.</p>
                <a href="{{ route('accounts.search_history') }}" class="sh-btn sh-btn-primary">Reset Filters</a>
            @else
                <h3>No Search History Yet</h3>
                <p>Every search you run across Ghana's 1992 Constitution, Acts of Parliament, Existing Laws, and Case Judgments will appear here for quick replay.</p>
                <a href="/?quick_search=1" class="sh-btn sh-btn-primary">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>Start Searching</span>
                </a>
            @endif
        </div>
    @endif
</div>

{{-- Clear History Options Modal --}}
<div class="sh-modal-backdrop" id="shClearModal" onclick="if (event.target === this) closeShClearModal()">
    <div class="sh-modal-card" role="dialog" aria-modal="true" aria-labelledby="shClearModalTitle">
        <div class="sh-modal-header">
            <h3 id="shClearModalTitle">Clear Search History</h3>
            <button type="button" class="sh-action-btn is-del" onclick="closeShClearModal()" aria-label="Close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="sh-modal-body">
            <label class="sh-radio-card">
                <input type="radio" name="sh_clear_mode" value="unpinned" checked>
                <div>
                    <div class="sh-radio-title">Clear unpinned searches only</div>
                    <div class="sh-radio-desc">Keeps all your pinned favorite queries safe while removing regular searches.</div>
                </div>
            </label>
            <label class="sh-radio-card">
                <input type="radio" name="sh_clear_mode" value="older_30d">
                <div>
                    <div class="sh-radio-title">Clear unpinned searches older than 30 days</div>
                    <div class="sh-radio-desc">Retains recent research from the past month plus all pinned queries.</div>
                </div>
            </label>
            <label class="sh-radio-card">
                <input type="radio" name="sh_clear_mode" value="all">
                <div>
                    <div class="sh-radio-title">Clear all search history (including pinned)</div>
                    <div class="sh-radio-desc">Permanently removes your entire search timeline.</div>
                </div>
            </label>
        </div>
        <div class="sh-modal-footer">
            <button type="button" class="sh-btn" onclick="closeShClearModal()">Cancel</button>
            <button type="button" class="sh-btn sh-btn-danger" id="shConfirmClearBtn" onclick="confirmShClear()">
                <i class="fa-solid fa-trash-can"></i>
                <span>Clear Searches</span>
            </button>
        </div>
    </div>
</div>

{{-- Floating Toast --}}
<div class="sh-toast" id="shToast">
    <i class="fa-solid fa-circle-check" style="color: #10b981;"></i>
    <span id="shToastText">Done</span>
</div>
@endsection

@section('scripts')
<script>
(function () {
    const shCsrfToken = (document.querySelector('meta[name="csrf-token"]') || {}).content || '{{ csrf_token() }}';

    function showShToast(message) {
        const toast = document.getElementById('shToast');
        const text = document.getElementById('shToastText');
        if (!toast || !text) return;
        text.textContent = message;
        toast.classList.add('show');
        clearTimeout(window._shToastTimer);
        window._shToastTimer = setTimeout(function () {
            toast.classList.remove('show');
        }, 2600);
    }

    function applyShStats(stats) {
        if (!stats) return;
        const map = {
            shHeaderCount: stats.total,
            shStatTotal: stats.total,
            shStatUnique: stats.unique_queries,
            shStatWeek: stats.this_week,
            shStatPinned: stats.pinned
        };
        Object.keys(map).forEach(function (id) {
            const el = document.getElementById(id);
            if (el && map[id] !== undefined) {
                el.textContent = map[id];
            }
        });
    }

    function refreshGroupCountsAndEmpty() {
        document.querySelectorAll('[data-group-block]').forEach(function (group) {
            const rows = group.querySelectorAll('.sh-row');
            const badge = group.querySelector('[data-group-count]');
            if (rows.length === 0) {
                group.remove();
            } else if (badge) {
                badge.textContent = rows.length;
            }
        });

        if (document.querySelectorAll('.sh-row').length === 0) {
            window.location.reload();
        }
    }

    window.setShScope = function (scope) {
        const input = document.getElementById('shScopeInput');
        const form = document.getElementById('shFilterForm');
        if (input && form) {
            input.value = scope;
            form.submit();
        }
    };

    window.toggleSelectAllSh = function (master) {
        document.querySelectorAll('.sh-row-check').forEach(function (cb) {
            cb.checked = !!master.checked;
        });
        window.updateShBulkState();
    };

    window.updateShBulkState = function () {
        const checks = Array.from(document.querySelectorAll('.sh-row-check'));
        const checked = checks.filter(function (cb) { return cb.checked; });
        const countEl = document.getElementById('shSelectedCount');
        const bulkBtn = document.getElementById('shBulkDeleteBtn');
        const selectAll = document.getElementById('shSelectAll');

        if (countEl) countEl.textContent = checked.length;
        if (bulkBtn) bulkBtn.disabled = checked.length === 0;
        if (selectAll) {
            selectAll.checked = checks.length > 0 && checked.length === checks.length;
        }
    };

    window.toggleShPin = function (id) {
        fetch('/accounts/search-history/' + id + '/pin', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': shCsrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (!data || !data.success) return;

            const btn = document.getElementById('sh-pin-' + id);
            const row = document.getElementById('sh-row-' + id);
            if (btn) {
                btn.classList.toggle('pinned', !!data.is_pinned);
                btn.title = data.is_pinned ? 'Unpin search' : 'Pin to favorites';
            }
            if (row) {
                row.classList.toggle('is-pinned', !!data.is_pinned);
            }

            const statPinned = document.getElementById('shStatPinned');
            if (statPinned && data.pinned_count !== undefined) {
                statPinned.textContent = data.pinned_count;
            }

            if (!data.is_pinned) {
                const chip = document.querySelector('[data-pin-chip="' + id + '"]');
                if (chip) chip.remove();
            }

            showShToast(data.is_pinned ? 'Pinned to favorites' : 'Removed from pinned favorites');
        })
        .catch(function () {
            showShToast('Could not update pin state');
        });
    };

    window.copyShQuery = function (btn) {
        const query = btn.getAttribute('data-copy-query') || '';
        if (!query) return;

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(query).then(function () {
                showShToast('Copied query to clipboard');
            }).catch(function () {
                fallbackCopy(query);
            });
        } else {
            fallbackCopy(query);
        }
    };

    function fallbackCopy(text) {
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try {
            document.execCommand('copy');
            showShToast('Copied query to clipboard');
        } catch (e) {}
        document.body.removeChild(ta);
    }

    window.deleteShItem = function (id) {
        fetch('/accounts/search-history/' + id, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': shCsrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (!data || !data.success) return;
            const row = document.getElementById('sh-row-' + id);
            const chip = document.querySelector('[data-pin-chip="' + id + '"]');
            if (chip) chip.remove();
            if (row) {
                row.style.opacity = '0';
                row.style.transform = 'translateY(-4px)';
                setTimeout(function () {
                    row.remove();
                    window.updateShBulkState();
                    refreshGroupCountsAndEmpty();
                }, 180);
            }
            applyShStats(data.stats);
            showShToast('Search entry removed');
        })
        .catch(function () {
            showShToast('Could not delete search entry');
        });
    };

    window.bulkDeleteSh = function () {
        const ids = Array.from(document.querySelectorAll('.sh-row-check:checked')).map(function (cb) {
            return parseInt(cb.value, 10);
        }).filter(Boolean);

        if (ids.length === 0) return;

        fetch('/accounts/search-history/bulk', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': shCsrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ ids: ids })
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (!data || !data.success) return;
            ids.forEach(function (id) {
                const row = document.getElementById('sh-row-' + id);
                const chip = document.querySelector('[data-pin-chip="' + id + '"]');
                if (row) row.remove();
                if (chip) chip.remove();
            });
            applyShStats(data.stats);
            window.updateShBulkState();
            refreshGroupCountsAndEmpty();
            showShToast('Deleted ' + (data.deleted || ids.length) + ' search(es)');
        })
        .catch(function () {
            showShToast('Could not delete selected searches');
        });
    };

    window.openShClearModal = function () {
        const modal = document.getElementById('shClearModal');
        if (modal) modal.classList.add('active');
    };

    window.closeShClearModal = function () {
        const modal = document.getElementById('shClearModal');
        if (modal) modal.classList.remove('active');
    };

    window.confirmShClear = function () {
        const selected = document.querySelector('input[name="sh_clear_mode"]:checked');
        const mode = selected ? selected.value : 'unpinned';

        fetch('/accounts/search-history/clear', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': shCsrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ mode: mode })
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (!data || !data.success) return;
            if (mode === 'all') {
                try { localStorage.removeItem('lawsforum_recent_searches'); } catch (e) {}
            }
            window.location.reload();
        })
        .catch(function () {
            window.closeShClearModal();
            showShToast('Could not clear search history');
        });
    };
})();
</script>
@endsection
