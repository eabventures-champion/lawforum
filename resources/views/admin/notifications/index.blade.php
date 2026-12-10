@extends('layouts.admin')

@section('title', 'Notifications Center')

@section('styles')
<style>
    /* Notification & Complaint Details Modal */
    .nd-modal-overlay {
        position: fixed;
        inset: 0;
        z-index: 1050;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(6, 10, 18, 0.76);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
    }

    .nd-modal-dialog {
        width: 100%;
        max-width: 640px;
        max-height: min(88vh, 760px);
        background: #0f1623;
        border: 1px solid rgba(148, 163, 184, 0.16);
        border-radius: 18px;
        box-shadow: 0 28px 70px rgba(0, 0, 0, 0.55), 0 0 0 1px rgba(255, 255, 255, 0.04) inset;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        animation: ndModalIn 0.18s ease-out;
    }

    @keyframes ndModalIn {
        from {
            opacity: 0;
            transform: translateY(10px) scale(0.985);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .nd-modal-header {
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 18px 22px;
        background: #131c2e;
        border-bottom: 1px solid rgba(148, 163, 184, 0.12);
    }

    .nd-header-left {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .nd-header-icon {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
        background: rgba(59, 130, 246, 0.14);
        border: 1px solid rgba(59, 130, 246, 0.28);
        color: #60a5fa;
    }

    .nd-header-icon.is-complaint {
        background: rgba(239, 68, 68, 0.14);
        border-color: rgba(239, 68, 68, 0.3);
        color: #f87171;
    }

    .nd-header-icon.is-suggestion {
        background: rgba(234, 179, 8, 0.14);
        border-color: rgba(234, 179, 8, 0.3);
        color: #facc15;
    }

    .nd-header-icon.is-signup {
        background: rgba(16, 185, 129, 0.14);
        border-color: rgba(16, 185, 129, 0.3);
        color: #34d399;
    }

    .nd-header-icon.is-pass {
        background: rgba(20, 184, 166, 0.14);
        border-color: rgba(20, 184, 166, 0.3);
        color: #2dd4bf;
    }

    .nd-modal-title {
        margin: 0;
        font-size: 17px;
        font-weight: 700;
        color: #f8fafc;
        line-height: 1.25;
    }

    .nd-modal-subtitle {
        font-size: 12px;
        color: #94a3b8;
        margin-top: 2px;
    }

    .nd-close-btn {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(148, 163, 184, 0.16);
        color: #94a3b8;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        cursor: pointer;
        flex-shrink: 0;
        transition: all 0.15s ease;
    }

    .nd-close-btn:hover {
        background: rgba(239, 68, 68, 0.14);
        border-color: rgba(239, 68, 68, 0.32);
        color: #f87171;
    }

    .nd-modal-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        padding: 20px 22px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .nd-modal-body::-webkit-scrollbar,
    .nd-submission-box::-webkit-scrollbar {
        width: 6px;
    }

    .nd-modal-body::-webkit-scrollbar-track,
    .nd-submission-box::-webkit-scrollbar-track {
        background: transparent;
    }

    .nd-modal-body::-webkit-scrollbar-thumb,
    .nd-submission-box::-webkit-scrollbar-thumb {
        background: rgba(148, 163, 184, 0.22);
        border-radius: 999px;
    }

    .nd-modal-body::-webkit-scrollbar-thumb:hover,
    .nd-submission-box::-webkit-scrollbar-thumb:hover {
        background: rgba(148, 163, 184, 0.38);
    }

    .nd-sender-card {
        background: rgba(255, 255, 255, 0.025);
        border: 1px solid rgba(148, 163, 184, 0.12);
        border-radius: 12px;
        padding: 14px 16px;
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1.35fr);
        gap: 16px;
        align-items: center;
    }

    .nd-sender-person {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
    }

    .nd-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: rgba(59, 130, 246, 0.16);
        border: 1px solid rgba(59, 130, 246, 0.3);
        color: #93c5fd;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        text-transform: uppercase;
    }

    .nd-sender-name {
        color: #f8fafc;
        font-size: 14px;
        font-weight: 600;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .nd-field-label {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #94a3b8;
        margin-bottom: 4px;
    }

    .nd-email-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 4px;
    }

    .nd-email-header .nd-field-label {
        margin-bottom: 0;
    }

    .nd-status-pill {
        font-size: 10.5px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        flex-shrink: 0;
    }

    .nd-status-pill.is-verified {
        background: rgba(16, 185, 129, 0.14);
        border: 1px solid rgba(16, 185, 129, 0.28);
        color: #34d399;
    }

    .nd-status-pill.is-missing {
        background: rgba(239, 68, 68, 0.14);
        border: 1px solid rgba(239, 68, 68, 0.28);
        color: #f87171;
    }

    .nd-email-link {
        color: #60a5fa;
        text-decoration: none;
        font-size: 13.5px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        word-break: break-all;
    }

    .nd-email-link:hover {
        color: #93c5fd;
        text-decoration: underline;
    }

    .nd-alert-warning {
        display: none;
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.28);
        border-radius: 10px;
        padding: 11px 14px;
        color: #fca5a5;
        font-size: 12.5px;
        line-height: 1.5;
        align-items: flex-start;
        gap: 9px;
    }

    .nd-detail-card {
        background: rgba(255, 255, 255, 0.025);
        border: 1px solid rgba(148, 163, 184, 0.12);
        border-radius: 12px;
        padding: 15px 16px;
    }

    .nd-meta-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .nd-meta-tile {
        background: #0b101b;
        border: 1px solid rgba(148, 163, 184, 0.1);
        border-radius: 10px;
        padding: 11px 13px;
    }

    .nd-meta-value {
        color: #f8fafc;
        font-size: 14px;
        font-weight: 600;
    }

    .nd-subject-text {
        color: #f8fafc;
        font-size: 15px;
        font-weight: 700;
        line-height: 1.35;
    }

    .nd-submission-box {
        margin-top: 6px;
        background: #0b101b;
        border: 1px solid rgba(148, 163, 184, 0.1);
        border-radius: 10px;
        padding: 13px 15px;
        color: #e2e8f0;
        font-size: 13.5px;
        line-height: 1.65;
        white-space: pre-wrap;
        word-break: break-word;
        max-height: 210px;
        overflow-y: auto;
    }

    .nd-section-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 10px;
        flex-wrap: wrap;
    }

    .nd-section-title {
        margin: 0;
        color: #f8fafc;
        font-size: 13.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .nd-count-badge {
        font-size: 11px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 999px;
        background: rgba(59, 130, 246, 0.14);
        border: 1px solid rgba(59, 130, 246, 0.26);
        color: #93c5fd;
    }

    .nd-replies-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .nd-reply-item {
        background: rgba(59, 130, 246, 0.06);
        border: 1px solid rgba(59, 130, 246, 0.16);
        border-left: 3px solid #3b82f6;
        border-radius: 10px;
        padding: 12px 14px;
    }

    .nd-reply-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        font-size: 11px;
        color: #93c5fd;
        margin-bottom: 6px;
        font-weight: 600;
    }

    .nd-reply-body {
        font-size: 13px;
        color: #e2e8f0;
        line-height: 1.5;
        white-space: pre-wrap;
        word-break: break-word;
    }

    .nd-reply-section {
        display: flex;
        flex-direction: column;
    }

    .nd-recipient-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
        font-weight: 500;
        color: #93c5fd;
        background: rgba(59, 130, 246, 0.1);
        border: 1px solid rgba(59, 130, 246, 0.22);
        padding: 3px 10px;
        border-radius: 999px;
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .nd-textarea {
        width: 100%;
        min-height: 112px;
        max-height: 240px;
        background: #141d2e;
        border: 1px solid rgba(148, 163, 184, 0.18);
        border-radius: 11px;
        padding: 12px 14px;
        color: #f8fafc;
        font-size: 13.5px;
        line-height: 1.55;
        font-family: inherit;
        resize: vertical;
        outline: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .nd-textarea::placeholder {
        color: #64748b;
    }

    .nd-textarea:focus {
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.18);
    }

    .nd-composer-hint {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        font-size: 11.5px;
        color: #64748b;
        margin-top: 6px;
    }

    .nd-pass-banner {
        background: rgba(15, 118, 110, 0.1);
        border: 1px solid rgba(20, 184, 166, 0.25);
        border-radius: 10px;
        padding: 12px 14px;
        margin-bottom: 12px;
    }

    .nd-pass-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .nd-modal-footer {
        flex-shrink: 0;
        padding: 14px 22px;
        background: #0b111d;
        border-top: 1px solid rgba(148, 163, 184, 0.12);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .nd-footer-status {
        font-size: 12px;
        color: #94a3b8;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        min-width: 0;
    }

    .nd-footer-actions {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-left: auto;
    }

    .nd-btn-secondary {
        height: 40px;
        padding: 0 18px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(148, 163, 184, 0.18);
        color: #e2e8f0;
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: all 0.15s ease;
    }

    .nd-btn-secondary:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: rgba(148, 163, 184, 0.34);
        color: #ffffff;
    }

    .nd-btn-primary {
        height: 40px;
        padding: 0 20px;
        border-radius: 10px;
        background: #10b981;
        border: 1px solid #059669;
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 6px 18px rgba(16, 185, 129, 0.24);
        transition: all 0.15s ease;
    }

    .nd-btn-primary:hover:not(:disabled) {
        background: #059669;
        border-color: #047857;
    }

    .nd-btn-primary:disabled {
        opacity: 0.45;
        cursor: not-allowed;
        box-shadow: none;
    }

    @media (max-width: 600px) {
        .nd-modal-overlay {
            padding: 12px;
        }
        .nd-modal-header,
        .nd-modal-body,
        .nd-modal-footer {
            padding: 14px 16px;
        }
        .nd-sender-card,
        .nd-meta-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }
        .nd-footer-status {
            display: none;
        }
        .nd-footer-actions {
            width: 100%;
            justify-content: flex-end;
        }
        .nd-btn-secondary,
        .nd-btn-primary {
            padding: 0 14px;
            font-size: 13px;
        }
    }
</style>
@endsection

@section('content')
<div style="padding: 24px;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 700; color: #fff; margin: 0 0 4px 0;">Notifications & Feedback</h1>
            <p style="color: var(--text-secondary); margin: 0; font-size: 14px;">Track new user signups and reply to complaints and suggestions.</p>
        </div>
        <div style="display: flex; gap: 12px;">
            @if($unreadAlerts > 0)
                <button onclick="markAllAsRead()" class="btn btn-secondary btn-action" style="padding: 8px 16px; gap: 6px; display: inline-flex; align-items: center; height: 38px; font-size: 14px; background-color: rgba(59, 130, 246, 0.1); border-color: rgba(59, 130, 246, 0.2); color: #3b82f6; cursor: pointer;">
                    <i class="fa-solid fa-envelope-open"></i> Mark All Read
                </button>
            @endif
            @if($totalAlerts > 0)
                <button onclick="clearAllNotifications()" class="btn btn-danger btn-action" style="padding: 8px 16px; gap: 6px; display: inline-flex; align-items: center; height: 38px; font-size: 14px; cursor: pointer;">
                    <i class="fa-solid fa-trash-can"></i> Clear All History
                </button>
            @endif
        </div>
    </div>

    <!-- Statistics Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 32px;">
        <div class="stat-card" style="padding: 20px;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <div style="color: var(--text-secondary); font-size: 13px; font-weight: 600; text-transform: uppercase; margin-bottom: 6px;">Total Alerts</div>
                    <div style="font-size: 24px; font-weight: 700; color: #fff;">{{ $totalAlerts }}</div>
                </div>
                <div style="background: rgba(255,255,255,0.05); padding: 12px; border-radius: 12px;">
                    <i class="fa-solid fa-bell" style="font-size: 20px; color: var(--text-secondary);"></i>
                </div>
            </div>
        </div>

        <div class="stat-card" style="padding: 20px; border-left: 3px solid #ef4444;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <div style="color: #ef4444; font-size: 13px; font-weight: 600; text-transform: uppercase; margin-bottom: 6px;">Unread Alerts</div>
                    <div id="stats-unread-count" style="font-size: 24px; font-weight: 700; color: #fff;">{{ $unreadAlerts }}</div>
                </div>
                <div style="background: rgba(239, 68, 68, 0.1); padding: 12px; border-radius: 12px;">
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 20px; color: #ef4444;"></i>
                </div>
            </div>
        </div>

        <div class="stat-card" style="padding: 20px; border-left: 3px solid #10b981;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <div style="color: #10b981; font-size: 13px; font-weight: 600; text-transform: uppercase; margin-bottom: 6px;">User Signups</div>
                    <div style="font-size: 24px; font-weight: 700; color: #fff;">{{ $totalSignups }}</div>
                </div>
                <div style="background: rgba(16, 185, 129, 0.1); padding: 12px; border-radius: 12px;">
                    <i class="fa-solid fa-user-plus" style="font-size: 20px; color: #10b981;"></i>
                </div>
            </div>
        </div>

        <div class="stat-card" style="padding: 20px; border-left: 3px solid #eab308;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <div style="color: #eab308; font-size: 13px; font-weight: 600; text-transform: uppercase; margin-bottom: 6px;">Complaints</div>
                    <div style="font-size: 24px; font-weight: 700; color: #fff;">{{ $totalComplaints }}</div>
                </div>
                <div style="background: rgba(234, 179, 8, 0.1); padding: 12px; border-radius: 12px;">
                    <i class="fa-solid fa-message" style="font-size: 20px; color: #eab308;"></i>
                </div>
            </div>
        </div>

        <div class="stat-card" style="padding: 20px; border-left: 3px solid #0f766e;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <div style="color: #0f766e; font-size: 13px; font-weight: 600; text-transform: uppercase; margin-bottom: 6px;">Pass Requests</div>
                    <div style="font-size: 24px; font-weight: 700; color: #fff;">{{ $totalPassRequests ?? 0 }}</div>
                </div>
                <div style="background: rgba(15, 118, 110, 0.1); padding: 12px; border-radius: 12px;">
                    <i class="fa-solid fa-key" style="font-size: 20px; color: #0f766e;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Panel -->
    <div style="background: #111827; border: 1px solid var(--border-color); border-radius: 16px; overflow: hidden; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);">
        <!-- Filter Tabs -->
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 16px 24px; border-bottom: 1px solid var(--border-color); flex-wrap: wrap; gap: 12px;">
            <div style="display: flex; gap: 8px;">
                <a href="{{ route('admin.notifications.index', ['filter' => 'all']) }}" class="tab-btn {{ $filter === 'all' ? 'active' : '' }}" style="text-decoration: none; font-size: 14px; font-weight: 500; display: inline-flex; align-items: center; padding: 6px 12px; border-radius: 8px;">All Alerts</a>
                <a href="{{ route('admin.notifications.index', ['filter' => 'unread']) }}" class="tab-btn {{ $filter === 'unread' ? 'active' : '' }}" style="text-decoration: none; font-size: 14px; font-weight: 500; display: inline-flex; align-items: center; padding: 6px 12px; border-radius: 8px; gap: 6px;">
                    Unread Only 
                    @if($unreadAlerts > 0)
                        <span style="background: #ef4444; color: #fff; font-size: 11px; font-weight: 700; padding: 1px 6px; border-radius: 8px;">{{ $unreadAlerts }}</span>
                    @endif
                </a>
            </div>
        </div>

        <!-- Table Listing -->
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="border-bottom: 1px solid var(--border-color); background: rgba(255,255,255,0.02);">
                        <th style="padding: 16px 24px; color: var(--text-secondary); font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Type</th>
                        <th style="padding: 16px 24px; color: var(--text-secondary); font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Sender Details</th>
                        <th style="padding: 16px 24px; color: var(--text-secondary); font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Subject / Summary</th>
                        <th style="padding: 16px 24px; color: var(--text-secondary); font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Date</th>
                        <th style="padding: 16px 24px; color: var(--text-secondary); font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($notifications as $notification)
                        @php
                            $isUnread = is_null($notification->read_at);
                            $data = $notification->data;
                        @endphp
                        <tr id="notification-row-{{ $notification->id }}" style="border-bottom: 1px solid var(--border-color); transition: background 0.2s; @if($isUnread) background-color: rgba(59, 130, 246, 0.03); font-weight: 500; @endif" class="notification-item-row">
                            @php
                                $senderName = $data['name'] ?? $data['user_name'] ?? $data['requester_name'] ?? 'Guest Submitter';
                                $senderEmail = $data['email'] ?? $data['user_email'] ?? $data['requester_email'] ?? null;
                            @endphp
                            <!-- Type Column -->
                            <td style="padding: 16px 24px;">
                                @if($notification->type === 'signup')
                                    <span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; background: rgba(16, 185, 129, 0.1); color: #10b981;">
                                        <i class="fa-solid fa-user-plus"></i> User Signup
                                    </span>
                                @elseif($notification->type === 'chatroom_pass_request' || ($data['type'] ?? '') === 'chatroom_pass_request')
                                    <span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; background: rgba(15, 118, 110, 0.12); color: #0f766e; border: 1px solid rgba(15, 118, 110, 0.25);">
                                        <i class="fa-solid fa-key"></i> Pass Request
                                    </span>
                                @elseif($notification->type === 'user_concern')
                                    <span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; background: rgba(15, 118, 110, 0.14); color: #2dd4bf; border: 1px solid rgba(20, 184, 166, 0.28);">
                                        <i class="fa-solid fa-flag"></i> Platform Concern
                                    </span>
                                @else
                                    @php
                                        $cType = $data['type'] ?? 'complaint';
                                    @endphp
                                    @if($cType === 'complaint')
                                        <span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; background: rgba(239, 68, 68, 0.1); color: #ef4444;">
                                            <i class="fa-solid fa-triangle-exclamation"></i> Complaint
                                        </span>
                                    @else
                                        <span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; background: rgba(234, 179, 8, 0.1); color: #eab308;">
                                            <i class="fa-solid fa-lightbulb"></i> Suggestion
                                        </span>
                                    @endif
                                @endif
                            </td>

                            <!-- Sender Column -->
                            <td style="padding: 16px 24px;">
                                <div style="color: #fff; font-size: 14px; font-weight: 500;">{{ $senderName }}</div>
                                @if(!empty($senderEmail))
                                    <div style="color: #60a5fa; font-size: 12px; margin-top: 2px; display: inline-flex; align-items: center; gap: 4px;">
                                        <i class="fa-solid fa-envelope" style="font-size: 10px;"></i>
                                        <span>{{ $senderEmail }}</span>
                                    </div>
                                @else
                                    <div style="color: #ef4444; font-size: 11px; margin-top: 2px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;">
                                        <i class="fa-solid fa-circle-exclamation" style="font-size: 10px;"></i>
                                        <span>Email Missing (Compulsory)</span>
                                    </div>
                                @endif
                            </td>

                            <!-- Summary Column -->
                            <td style="padding: 16px 24px;">
                                @if($notification->type === 'signup')
                                    <span style="color: var(--text-secondary); font-size: 13px;">New signup from <strong>{{ $data['country'] ?? 'Unknown' }}</strong></span>
                                @elseif($notification->type === 'chatroom_pass_request' || ($data['type'] ?? '') === 'chatroom_pass_request')
                                    <div style="color: #fff; font-size: 13px; max-width: 340px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-weight: 500;">
                                        <i class="fa-solid fa-lock" style="color: #0f766e; font-size: 11px; margin-right: 4px;"></i> {{ $data['chatroom_title'] ?? $data['subject'] ?? 'Premium Discussion Pass' }}
                                    </div>
                                    <div style="color: var(--text-secondary); font-size: 12px; max-width: 340px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        Pass requested by {{ $senderName }}
                                    </div>
                                @else
                                    <div style="color: #fff; font-size: 13px; max-width: 320px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        {{ $data['subject'] ?? 'No Subject' }}
                                    </div>
                                    <div style="color: var(--text-secondary); font-size: 12px; max-width: 320px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        {{ $data['message'] ?? 'No Message' }}
                                    </div>
                                @endif
                            </td>

                            <!-- Date Column -->
                            <td style="padding: 16px 24px; color: var(--text-secondary); font-size: 13px;">
                                {{ $notification->created_at->diffForHumans() }}
                            </td>

                            <!-- Actions Column -->
                            <td style="padding: 16px 24px; text-align: right;">
                                <div style="display: flex; gap: 8px; justify-content: flex-end; align-items: center;">
                                    @if($isUnread)
                                        <button onclick="markSingleAsRead({{ $notification->id }}, this)" class="btn btn-secondary btn-action" title="Mark as read" style="padding: 6px 10px; background-color: rgba(255,255,255,0.03); border: 1px solid var(--border-color); color: var(--text-secondary); height: 32px; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>
                                    @endif

                                    <button onclick="openNotificationDetails({{ json_encode($notification) }})" class="btn btn-primary btn-action" style="padding: 6px 12px; height: 32px; font-size: 13px; font-weight: 500; display: inline-flex; align-items: center; gap: 6px; cursor: pointer;">
                                        <i class="fa-solid fa-magnifying-glass"></i> View
                                    </button>

                                    <button onclick="deleteSingleNotification({{ $notification->id }}, this)" class="btn btn-danger btn-action" title="Delete" style="padding: 6px 10px; height: 32px; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding: 48px 24px; text-align: center; color: var(--text-secondary);">
                                <div style="margin-bottom: 12px;"><i class="fa-solid fa-bell-slash" style="font-size: 32px; opacity: 0.5;"></i></div>
                                <span>No notifications found in this list.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($notifications->hasPages())
            <div style="padding: 16px 24px; border-top: 1px solid var(--border-color);">
                {!! $notifications->links() !!}
            </div>
        @endif
    </div>
</div>

<!-- Details & Reply Modal -->
<div id="details-modal" class="nd-modal-overlay" onclick="if (event.target === this) closeDetailsModal()">
    <div class="nd-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="modal-title">

        <!-- Fixed Modal Header -->
        <div class="nd-modal-header">
            <div class="nd-header-left">
                <div id="modal-header-icon" class="nd-header-icon">
                    <i class="fa-solid fa-bell"></i>
                </div>
                <div style="min-width: 0;">
                    <h3 id="modal-title" class="nd-modal-title"><!-- Filled by JS --></h3>
                    <div id="modal-subtitle" class="nd-modal-subtitle"></div>
                </div>
            </div>
            <button type="button" class="nd-close-btn" onclick="closeDetailsModal()" aria-label="Close modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Scrollable Modal Body -->
        <div class="nd-modal-body">
            <!-- Submitter Metadata Card -->
            <div class="nd-sender-card">
                <div class="nd-sender-person">
                    <div id="modal-sender-avatar" class="nd-avatar">?</div>
                    <div style="min-width: 0;">
                        <div class="nd-field-label">Submitter Name</div>
                        <div id="modal-sender-name" class="nd-sender-name"></div>
                    </div>
                </div>
                <div style="min-width: 0;">
                    <div class="nd-email-header">
                        <span class="nd-field-label">Sender Email</span>
                        <span id="modal-email-compulsory-tag" class="nd-status-pill is-verified">Verified</span>
                    </div>
                    <div id="modal-sender-email"></div>
                </div>
            </div>

            <!-- Missing Email Alert -->
            <div id="modal-missing-email-warning" class="nd-alert-warning">
                <i class="fa-solid fa-triangle-exclamation" style="margin-top: 2px; flex-shrink: 0;"></i>
                <span><strong>Email Missing:</strong> The sender's email address is compulsory. Without a valid email address, an email reply cannot be sent.</span>
            </div>

            <!-- Signup Extra -->
            <div id="modal-signup-extra" class="nd-detail-card" style="display: none;">
                <div class="nd-meta-grid">
                    <div class="nd-meta-tile">
                        <div class="nd-field-label">Registered User ID</div>
                        <div id="modal-user-id" class="nd-meta-value"></div>
                    </div>
                    <div class="nd-meta-tile">
                        <div class="nd-field-label">Country Location</div>
                        <div id="modal-user-country" class="nd-meta-value"></div>
                    </div>
                </div>
            </div>

            <!-- Pass Request Extra -->
            <div id="modal-pass-request-extra" class="nd-detail-card" style="display: none;">
                <div style="margin-bottom: 12px;">
                    <div class="nd-field-label">Premium Discussion Thread</div>
                    <div id="modal-pass-room-title" class="nd-subject-text"></div>
                </div>
                <div class="nd-pass-banner">
                    <div style="color: #2dd4bf; font-size: 12px; font-weight: 700; margin-bottom: 4px; display: flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-key"></i> Security Pass Access Demand
                    </div>
                    <p style="color: #cbd5e1; font-size: 12.5px; margin: 0; line-height: 1.55;">
                        This user is requesting the security pass code to participate in this discussion room. You or the thread researcher can forward the security pass code directly to their compulsory email address or via WhatsApp.
                    </p>
                </div>
                <div class="nd-pass-actions">
                    <a id="modal-pass-room-link" href="#" target="_blank" class="btn btn-action" style="padding: 8px 14px; background: #3b82f6; color: #fff; border-radius: 8px; font-size: 12.5px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-door-open"></i> Go to Discussion Room
                    </a>
                    <a id="modal-pass-email-link" href="#" class="btn btn-action" style="padding: 8px 14px; background: rgba(255,255,255,0.06); border: 1px solid rgba(148, 163, 184, 0.2); color: #f8fafc; border-radius: 8px; font-size: 12.5px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-envelope"></i> Email Security Code
                    </a>
                </div>
            </div>

            <!-- Complaint / Suggestion Extra -->
            <div id="modal-complaint-extra" class="nd-detail-card" style="display: none;">
                <div style="margin-bottom: 14px;">
                    <div class="nd-field-label">Subject</div>
                    <div id="modal-complaint-subject" class="nd-subject-text"></div>
                </div>
                <div>
                    <div class="nd-field-label">Original Submission Text</div>
                    <div id="modal-complaint-text" class="nd-submission-box"></div>
                </div>
            </div>

            <!-- Historical Replies List -->
            <div id="modal-replies-section" style="display: none;">
                <div class="nd-section-head">
                    <h4 class="nd-section-title">
                        <i class="fa-solid fa-clock-rotate-left" style="color: #60a5fa;"></i>
                        <span>Response Logs</span>
                    </h4>
                    <span id="modal-replies-count" class="nd-count-badge">0</span>
                </div>
                <div id="modal-replies-list" class="nd-replies-list">
                    <!-- Filled by JS -->
                </div>
            </div>

            <!-- Reply Form Section -->
            <div id="modal-reply-form-section" class="nd-reply-section" style="display: none;">
                <div class="nd-section-head">
                    <h4 class="nd-section-title">
                        <i class="fa-solid fa-reply" style="color: #10b981;"></i>
                        <span>Reply to Submitter</span>
                    </h4>
                    <span id="modal-reply-recipient-hint" class="nd-recipient-pill"></span>
                </div>
                <form id="reply-form" onsubmit="submitAdminReply(event)">
                    @csrf
                    <input type="hidden" id="reply-complaint-id" name="complaint_id">
                    <textarea id="reply-message" name="message" class="nd-textarea" required placeholder="Write a clear response... The submitter will receive this reply as an HTML email directly to their verified address."></textarea>
                    <div class="nd-composer-hint">
                        <span>Sent via HTML email &amp; saved to response logs</span>
                        <span>Ctrl + Enter to send</span>
                    </div>
                </form>
            </div>
        </div>

        <!-- Fixed Modal Footer -->
        <div class="nd-modal-footer">
            <div id="modal-footer-status" class="nd-footer-status">
                <i class="fa-solid fa-envelope-circle-check" style="color: #10b981;"></i>
                <span>Email reply ready</span>
            </div>
            <div class="nd-footer-actions">
                <button type="button" id="modal-cancel-btn" class="nd-btn-secondary" onclick="closeDetailsModal()">Cancel</button>
                <button type="submit" form="reply-form" id="reply-submit-btn" class="nd-btn-primary">
                    <i class="fa-solid fa-paper-plane"></i> Send Reply Email
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let activeNotificationId = null;

    function getInitials(name) {
        const parts = String(name || '').trim().split(/\s+/).filter(Boolean);
        if (!parts.length) return '?';
        if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
        return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
    }

    function openNotificationDetails(notification) {
        activeNotificationId = notification.id;

        const modal = document.getElementById('details-modal');
        const headerIcon = document.getElementById('modal-header-icon');
        const title = document.getElementById('modal-title');
        const subtitle = document.getElementById('modal-subtitle');
        const sAvatar = document.getElementById('modal-sender-avatar');
        const sName = document.getElementById('modal-sender-name');
        const sEmail = document.getElementById('modal-sender-email');
        const signupExtra = document.getElementById('modal-signup-extra');
        const passExtra = document.getElementById('modal-pass-request-extra');
        const complaintExtra = document.getElementById('modal-complaint-extra');
        const repliesSection = document.getElementById('modal-replies-section');
        const repliesList = document.getElementById('modal-replies-list');
        const repliesCount = document.getElementById('modal-replies-count');
        const replyFormSection = document.getElementById('modal-reply-form-section');
        const replyComplaintId = document.getElementById('reply-complaint-id');
        const replyMessage = document.getElementById('reply-message');
        const emailWarning = document.getElementById('modal-missing-email-warning');
        const emailTag = document.getElementById('modal-email-compulsory-tag');
        const submitBtn = document.getElementById('reply-submit-btn');
        const cancelBtn = document.getElementById('modal-cancel-btn');
        const footerStatus = document.getElementById('modal-footer-status');

        // Reset elements
        signupExtra.style.display = 'none';
        if (passExtra) passExtra.style.display = 'none';
        complaintExtra.style.display = 'none';
        repliesSection.style.display = 'none';
        replyFormSection.style.display = 'none';
        if (emailWarning) emailWarning.style.display = 'none';
        replyMessage.value = '';
        if (submitBtn) {
            submitBtn.style.display = 'none';
            submitBtn.disabled = false;
            submitBtn.title = '';
            submitBtn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Send Reply Email';
        }
        if (cancelBtn) cancelBtn.textContent = 'Close';
        if (footerStatus) footerStatus.innerHTML = '';

        const notifData = notification.data || {};
        const senderName = notifData.name || notifData.user_name || notifData.requester_name || 'Guest Submitter';
        const senderEmail = (notifData.email || notifData.user_email || notifData.requester_email || '').trim();

        sName.textContent = senderName;
        if (sAvatar) sAvatar.textContent = getInitials(senderName);

        if (subtitle) {
            if (notification.created_at) {
                const dt = new Date(notification.created_at);
                subtitle.textContent = isNaN(dt.getTime())
                    ? 'Notification details'
                    : 'Submitted ' + dt.toLocaleString(undefined, { dateStyle: 'medium', timeStyle: 'short' });
            } else {
                subtitle.textContent = 'Notification details';
            }
        }

        sEmail.innerHTML = '';
        if (senderEmail !== '') {
            const link = document.createElement('a');
            link.href = 'mailto:' + senderEmail;
            link.className = 'nd-email-link';
            const mailIcon = document.createElement('i');
            mailIcon.className = 'fa-solid fa-envelope';
            mailIcon.style.fontSize = '12px';
            const emailSpan = document.createElement('span');
            emailSpan.textContent = senderEmail;
            link.appendChild(mailIcon);
            link.appendChild(emailSpan);
            sEmail.appendChild(link);

            if (emailWarning) emailWarning.style.display = 'none';
            if (emailTag) {
                emailTag.className = 'nd-status-pill is-verified';
                emailTag.innerHTML = '<i class="fa-solid fa-circle-check"></i> Verified';
            }
        } else {
            const missingSpan = document.createElement('span');
            missingSpan.style.color = '#f87171';
            missingSpan.style.fontSize = '13px';
            missingSpan.style.fontWeight = '600';
            missingSpan.innerHTML = '<i class="fa-solid fa-circle-xmark"></i> No email provided';
            sEmail.appendChild(missingSpan);

            if (emailWarning) emailWarning.style.display = 'flex';
            if (emailTag) {
                emailTag.className = 'nd-status-pill is-missing';
                emailTag.innerHTML = '<i class="fa-solid fa-circle-xmark"></i> Missing';
            }
        }

        if (headerIcon) headerIcon.className = 'nd-header-icon';

        if (notification.type === 'signup') {
            if (headerIcon) {
                headerIcon.classList.add('is-signup');
                headerIcon.innerHTML = '<i class="fa-solid fa-user-plus"></i>';
            }
            title.textContent = 'User Registration Alert';
            document.getElementById('modal-user-id').textContent = '#' + (notifData.user_id || 'N/A');
            document.getElementById('modal-user-country').textContent = notifData.country || 'Unknown';
            signupExtra.style.display = 'block';
            if (footerStatus) {
                footerStatus.innerHTML = '<i class="fa-solid fa-user-check" style="color: #34d399;"></i><span>New account registration record</span>';
            }
        } else if (notification.type === 'chatroom_pass_request' || notifData.type === 'chatroom_pass_request') {
            if (headerIcon) {
                headerIcon.classList.add('is-pass');
                headerIcon.innerHTML = '<i class="fa-solid fa-key"></i>';
            }
            title.textContent = 'Security Pass Request Details';
            document.getElementById('modal-pass-room-title').textContent = notifData.chatroom_title || notifData.subject || 'Premium Discussion Room';

            const roomLink = document.getElementById('modal-pass-room-link');
            if (roomLink && notifData.chatroom_id) {
                roomLink.href = `/discussion-rooms/${notifData.chatroom_id}`;
                roomLink.style.display = 'inline-flex';
            } else if (roomLink) {
                roomLink.style.display = 'none';
            }

            const emailLink = document.getElementById('modal-pass-email-link');
            if (emailLink && senderEmail) {
                emailLink.href = `mailto:${senderEmail}?subject=` + encodeURIComponent('Security Pass for ' + (notifData.chatroom_title || 'Premium Discussion Room')) + '&body=' + encodeURIComponent('Hello ' + senderName + ',\n\nHere is the security pass code to participate in the discussion room:\n\nSecurity Pass: \n\nBest regards,\nLawsforum Team');
                emailLink.style.display = 'inline-flex';
            } else if (emailLink) {
                emailLink.style.display = 'none';
            }

            if (passExtra) passExtra.style.display = 'block';
            if (footerStatus) {
                footerStatus.innerHTML = '<i class="fa-solid fa-key" style="color: #2dd4bf;"></i><span>Discussion room access request</span>';
            }
        } else {
            const isUserConcern = notification.type === 'user_concern';
            const cType = notifData.type || 'complaint';
            const isComplaint = isUserConcern ? (notifData.priority === 'urgent') : (cType === 'complaint');

            if (headerIcon) {
                if (isUserConcern) {
                    headerIcon.classList.add(isComplaint ? 'is-complaint' : 'is-pass');
                    headerIcon.innerHTML = '<i class="fa-solid fa-flag"></i>';
                } else {
                    headerIcon.classList.add(isComplaint ? 'is-complaint' : 'is-suggestion');
                    headerIcon.innerHTML = isComplaint
                        ? '<i class="fa-solid fa-triangle-exclamation"></i>'
                        : '<i class="fa-solid fa-lightbulb"></i>';
                }
            }
            title.textContent = isUserConcern
                ? 'Platform Concern Details'
                : `${cType.charAt(0).toUpperCase() + cType.slice(1)} Details`;

            if (isUserConcern && subtitle) {
                const extraParts = [];
                if (notifData.category) extraParts.push(notifData.category);
                if (notifData.reference) extraParts.push(notifData.reference);
                if (extraParts.length) {
                    subtitle.textContent = subtitle.textContent + ' · ' + extraParts.join(' · ');
                }
            }

            document.getElementById('modal-complaint-subject').textContent = notifData.subject || 'No Subject';
            document.getElementById('modal-complaint-text').textContent = notifData.message || 'No Message';
            complaintExtra.style.display = 'block';

            // Setup reply structures
            if (notifData.complaint_id || isUserConcern) {
                replyComplaintId.value = notifData.complaint_id || '';

                const recipientHint = document.getElementById('modal-reply-recipient-hint');
                if (recipientHint) {
                    recipientHint.textContent = senderEmail ? `To: ${senderEmail}` : 'No verified recipient email';
                }

                if (submitBtn) {
                    submitBtn.style.display = 'inline-flex';
                    if (!senderEmail) {
                        submitBtn.disabled = true;
                        submitBtn.title = 'Cannot reply: sender email is compulsory';
                    } else {
                        submitBtn.disabled = false;
                        submitBtn.title = '';
                    }
                }
                if (cancelBtn) cancelBtn.textContent = 'Cancel';
                if (footerStatus) {
                    footerStatus.innerHTML = senderEmail
                        ? '<i class="fa-solid fa-envelope-circle-check" style="color: #10b981;"></i><span>Email reply ready</span>'
                        : '<i class="fa-solid fa-circle-exclamation" style="color: #f87171;"></i><span>Reply disabled (missing email)</span>';
                }

                replyFormSection.style.display = 'flex';
            }

            // Display historical replies if any
            repliesList.innerHTML = '';
            if (notification.replies && notification.replies.length > 0) {
                if (repliesCount) repliesCount.textContent = String(notification.replies.length);
                notification.replies.forEach(rep => {
                    const rDiv = document.createElement('div');
                    rDiv.className = 'nd-reply-item';

                    const metaDiv = document.createElement('div');
                    metaDiv.className = 'nd-reply-meta';
                    const roleSpan = document.createElement('span');
                    roleSpan.textContent = 'ADMINISTRATOR REPLY';
                    const timeSpan = document.createElement('span');
                    timeSpan.textContent = new Date(rep.created_at).toLocaleString();
                    metaDiv.appendChild(roleSpan);
                    metaDiv.appendChild(timeSpan);

                    const bodyDiv = document.createElement('div');
                    bodyDiv.className = 'nd-reply-body';
                    bodyDiv.textContent = rep.message || '';

                    rDiv.appendChild(metaDiv);
                    rDiv.appendChild(bodyDiv);
                    repliesList.appendChild(rDiv);
                });
                repliesSection.style.display = 'block';
            }
        }

        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';

        // Auto mark as read on view if unread
        const row = document.getElementById(`notification-row-${notification.id}`);
        if (row && row.style.fontWeight === '500') {
            markSingleAsReadSilently(notification.id);
        }
    }

    function closeDetailsModal() {
        document.getElementById('details-modal').style.display = 'none';
        document.body.style.overflow = '';
        activeNotificationId = null;
    }

    document.addEventListener('keydown', function (event) {
        const modal = document.getElementById('details-modal');
        if (!modal || modal.style.display !== 'flex') return;

        if (event.key === 'Escape') {
            closeDetailsModal();
        }
    });

    const replyTextarea = document.getElementById('reply-message');
    if (replyTextarea) {
        replyTextarea.addEventListener('keydown', function (event) {
            if ((event.ctrlKey || event.metaKey) && event.key === 'Enter') {
                const submitBtn = document.getElementById('reply-submit-btn');
                const replyForm = document.getElementById('reply-form');
                if (replyForm && submitBtn && !submitBtn.disabled && submitBtn.style.display !== 'none') {
                    event.preventDefault();
                    replyForm.requestSubmit();
                }
            }
        });
    }

    function markSingleAsRead(id, button) {
        fetch(`/admin/notifications/${id}/read`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Dim down unread row style
                const row = document.getElementById(`notification-row-${id}`);
                if (row) {
                    row.style.backgroundColor = '';
                    row.style.fontWeight = '';
                }
                if (button) button.remove();
                
                // Decrement unread counts in headers/sidebars
                decrementUnreadCounts();
            }
        })
        .catch(err => console.error('Error marking notification read:', err));
    }

    function markSingleAsReadSilently(id) {
        fetch(`/admin/notifications/${id}/read`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const row = document.getElementById(`notification-row-${id}`);
                if (row) {
                    row.style.backgroundColor = '';
                    row.style.fontWeight = '';
                }
                const btn = row ? row.querySelector('[title="Mark as read"]') : null;
                if (btn) btn.remove();
                decrementUnreadCounts();
            }
        });
    }

    function markAllAsRead() {
        if (!confirm('Are you sure you want to mark all notifications as read?')) return;

        fetch('/admin/notifications/read-all', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
            }
        });
    }

    function deleteSingleNotification(id, button) {
        if (!confirm('Are you sure you want to delete this notification from history?')) return;

        fetch(`/admin/notifications/${id}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const row = document.getElementById(`notification-row-${id}`);
                if (row) row.remove();
                window.location.reload();
            }
        });
    }

    function clearAllNotifications() {
        if (!confirm('CAUTION: This will permanently wipe all signup alerts, messages, and replies history from logs! Are you sure?')) return;

        fetch('/admin/notifications', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
            }
        });
    }

    function submitAdminReply(event) {
        event.preventDefault();
        
        const complaintId = document.getElementById('reply-complaint-id').value;
        const msgText = document.getElementById('reply-message').value;
        const submitBtn = document.getElementById('reply-submit-btn');

        if (!msgText.trim()) return;

        submitBtn.disabled = true;
        submitBtn.innerHTML = `<i class="fa-solid fa-spinner fa-spin"></i> Sending Reply...`;

        const replyEndpoint = complaintId
            ? `/admin/complaints/${complaintId}/reply`
            : `/admin/notifications/${activeNotificationId}/reply`;

        fetch(replyEndpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ message: msgText })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert('Email reply sent successfully to user submitter!');
                closeDetailsModal();
                window.location.reload();
            } else {
                alert(data.message || 'Could not dispatch email. Response logged locally.');
                submitBtn.disabled = false;
                submitBtn.innerHTML = `<i class="fa-solid fa-paper-plane"></i> Send Reply Email`;
            }
        })
        .catch(err => {
            console.error('Error sending reply:', err);
            alert('Failed to send reply. Please check your connection and compulsory sender email.');
            submitBtn.disabled = false;
            submitBtn.innerHTML = `<i class="fa-solid fa-paper-plane"></i> Send Reply Email`;
        });
    }

    function decrementUnreadCounts() {
        const statsUnread = document.getElementById('stats-unread-count');
        const badge = document.querySelector('.sidebar-menu span[style*="background-color: #ef4444"]');
        
        if (statsUnread) {
            let count = parseInt(statsUnread.textContent);
            if (count > 0) {
                statsUnread.textContent = count - 1;
            }
        }
        if (badge) {
            let count = parseInt(badge.textContent);
            if (count > 1) {
                badge.textContent = count - 1;
            } else {
                badge.remove();
            }
        }
    }
</script>
@endsection
