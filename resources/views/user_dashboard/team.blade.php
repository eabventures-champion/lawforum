@extends('layouts.user')

@section('title', 'Team Workspace & Collaboration')

@section('styles')
<style>
    .team-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 0 24px;
    }

    .team-hero-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 18px;
    }

    .team-pill-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 4px 12px;
        border-radius: 100px;
        background: rgba(59, 130, 246, 0.12);
        border: 1px solid rgba(59, 130, 246, 0.3);
        color: #60a5fa;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        margin-bottom: 6px;
    }

    .team-title {
        font-size: 22px;
        font-weight: 800;
        color: #fff;
        margin-bottom: 3px;
        letter-spacing: -0.4px;
        line-height: 1.25;
    }

    .team-subtitle {
        font-size: 13.5px;
        color: #94a3b8;
        max-width: 620px;
        line-height: 1.45;
        margin: 0;
    }

    .team-upgrade-split {
        display: grid;
        grid-template-columns: minmax(250px, 0.92fr) minmax(0, 1.38fr);
        gap: 24px;
        align-items: stretch;
    }

    .team-plans-pair {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        align-items: stretch;
    }

    .team-plan-tile {
        display: flex;
        flex-direction: column;
        border-radius: 14px;
        padding: 20px;
        text-align: left;
    }

    .team-benefits-list {
        list-style: none;
        padding: 0;
        margin: 16px 0 0 0;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .team-benefits-list li {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: 13px;
        color: #334155;
        font-weight: 500;
    }

    .team-benefits-list li i {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #f0fdfa;
        border: 1px solid #ccfbf1;
        color: #0f766e;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        flex-shrink: 0;
    }

    @media (max-width: 980px) {
        .team-upgrade-split {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 640px) {
        .team-plans-pair {
            grid-template-columns: 1fr;
        }
    }

    /* Cards */
    .team-card {
        background: rgba(13, 20, 38, 0.7);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 18px;
        padding: 26px 30px;
        margin-bottom: 26px;
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }

    .team-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 22px;
        flex-wrap: wrap;
        gap: 14px;
    }

    .team-card-title {
        font-size: 17px;
        font-weight: 700;
        color: #fff;
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
    }

    /* Progress bar */
    .seats-meter-wrap {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 12px;
        padding: 20px 24px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 20px;
    }

    .progress-bar-bg {
        width: 100%;
        max-width: 320px;
        height: 10px;
        border-radius: 100px;
        background: rgba(255, 255, 255, 0.08);
        overflow: hidden;
        position: relative;
    }

    .progress-bar-fill {
        height: 100%;
        border-radius: 100px;
        background: linear-gradient(90deg, #3b82f6 0%, #60a5fa 100%);
        transition: width 0.4s ease;
    }

    /* Table */
    .member-table {
        width: 100%;
        border-collapse: collapse;
    }

    .member-table th {
        text-align: left;
        padding: 12px 18px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        color: #94a3b8;
        letter-spacing: 0.5px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }

    .member-table td {
        padding: 16px 18px;
        font-size: 14px;
        color: #cbd5e1;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        vertical-align: middle;
    }

    .avatar-badge {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 14px;
        color: #fff;
        flex-shrink: 0;
    }

    .btn-team-action {
        padding: 7px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s;
        text-decoration: none;
    }

    .btn-team-danger {
        background: rgba(239, 68, 68, 0.12);
        color: #f87171;
        border: 1px solid rgba(239, 68, 68, 0.28);
    }
    .btn-team-danger:hover {
        background: rgba(239, 68, 68, 0.22);
        color: #fca5a5;
    }

    .btn-team-secondary {
        background: rgba(59, 130, 246, 0.12);
        color: #60a5fa;
        border: 1px solid rgba(59, 130, 246, 0.28);
    }
    .btn-team-secondary:hover {
        background: rgba(59, 130, 246, 0.22);
    }

    /* Icon-only Action Buttons */
    .btn-action-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13.5px;
        cursor: pointer;
        transition: all 0.2s ease;
        border: 1px solid transparent;
        padding: 0;
        background: transparent;
        text-decoration: none;
    }
    .btn-action-icon.btn-action-grant {
        background: rgba(15, 118, 110, 0.1);
        color: #0f766e;
        border-color: rgba(15, 118, 110, 0.28);
    }
    .btn-action-icon.btn-action-grant:hover {
        background: #0f766e;
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(15, 118, 110, 0.25);
    }
    .btn-action-icon.btn-action-revoke {
        background: rgba(5, 150, 105, 0.1);
        color: #047857;
        border-color: rgba(5, 150, 105, 0.28);
    }
    .btn-action-icon.btn-action-revoke:hover {
        background: #047857;
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
    }
    .btn-action-icon.btn-action-danger {
        background: rgba(220, 38, 38, 0.1);
        color: #dc2626;
        border-color: rgba(220, 38, 38, 0.28);
    }
    .btn-action-icon.btn-action-danger:hover {
        background: #dc2626;
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.25);
    }

    html[data-theme="dark"] body .btn-action-icon.btn-action-grant {
        background: rgba(20, 184, 166, 0.15);
        color: #5eead4;
        border-color: rgba(45, 212, 191, 0.32);
    }
    html[data-theme="dark"] body .btn-action-icon.btn-action-revoke {
        background: rgba(16, 185, 129, 0.15);
        color: #34d399;
        border-color: rgba(52, 211, 153, 0.32);
    }
    html[data-theme="dark"] body .btn-action-icon.btn-action-danger {
        background: rgba(239, 68, 68, 0.15);
        color: #f87171;
        border-color: rgba(248, 113, 113, 0.32);
    }

    /* Theme-Aware Workspace Elements (Light + Dark Parity) */
    .team-hero-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        border-radius: 10px;
        background: var(--lf-white, #ffffff);
        border: 1px solid var(--lf-border-mid, #cbd5e1);
        color: var(--lf-text, #0f172a);
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        transition: border-color 0.15s ease, color 0.15s ease, background-color 0.15s ease;
    }
    .team-hero-action-btn:hover {
        border-color: var(--lf-teal, #0f766e);
        color: var(--lf-teal, #0f766e);
        text-decoration: none;
    }
    .team-hero-action-btn i {
        color: var(--lf-teal, #0f766e);
    }

    html[data-theme="dark"] body .team-hero-action-btn {
        background: #131926;
        border-color: #2d3852;
        color: #f8fafc;
    }
    html[data-theme="dark"] body .team-hero-action-btn i {
        color: #2dd4bf;
    }

    .team-flash-success,
    .team-flash-error {
        border-radius: 12px;
        padding: 14px 20px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 14px;
        font-weight: 600;
    }
    .team-flash-success {
        background: rgba(16, 185, 129, 0.12);
        border: 1px solid rgba(16, 185, 129, 0.32);
        color: #047857;
    }
    .team-flash-error {
        background: rgba(239, 68, 68, 0.12);
        border: 1px solid rgba(239, 68, 68, 0.32);
        color: #dc2626;
    }
    html[data-theme="dark"] body .team-flash-success { color: #34d399; }
    html[data-theme="dark"] body .team-flash-error { color: #fca5a5; }

    .team-card-title i {
        color: var(--lf-teal, #0f766e);
    }
    html[data-theme="dark"] body .team-card-title i {
        color: #2dd4bf;
    }

    .team-card-meta {
        font-size: 12.5px;
        font-weight: 600;
        color: #475569;
    }
    html[data-theme="dark"] body .team-card-meta {
        color: #94a3b8;
    }

    .team-card-link {
        font-size: 12.5px;
        color: var(--lf-teal, #0f766e);
        text-decoration: none;
        font-weight: 700;
    }
    .team-card-link:hover {
        text-decoration: underline;
    }
    html[data-theme="dark"] body .team-card-link {
        color: #2dd4bf;
    }

    .team-member-name {
        font-weight: 700;
        color: #0f172a;
        font-size: 14.5px;
    }
    .team-member-email {
        font-size: 12.5px;
        color: #64748b;
        margin-top: 2px;
    }
    html[data-theme="dark"] body .team-member-name { color: #f8fafc; }
    html[data-theme="dark"] body .team-member-email { color: #94a3b8; }

    .team-badge-owner,
    .team-badge-collab,
    .team-badge-invitee {
        padding: 3px 10px;
        border-radius: 100px;
        font-size: 11.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .team-badge-owner {
        background: rgba(15, 118, 110, 0.12);
        color: #0f766e;
        border: 1px solid rgba(15, 118, 110, 0.28);
    }
    .team-badge-collab {
        background: rgba(16, 185, 129, 0.12);
        color: #047857;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }
    .team-badge-invitee {
        background: rgba(245, 158, 11, 0.14);
        color: #b45309;
        border: 1px solid rgba(245, 158, 11, 0.32);
    }
    html[data-theme="dark"] body .team-badge-owner { color: #5eead4; border-color: rgba(45, 212, 191, 0.35); }
    html[data-theme="dark"] body .team-badge-collab { color: #34d399; border-color: rgba(52, 211, 153, 0.35); }
    html[data-theme="dark"] body .team-badge-invitee { color: #fbbf24; border-color: rgba(251, 191, 36, 0.35); }

    .team-badge-billing-on,
    .team-badge-billing-off {
        font-size: 10.5px;
        padding: 2px 7px;
        border-radius: 5px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .team-badge-billing-on {
        background: rgba(16, 185, 129, 0.12);
        color: #047857;
        border: 1px solid rgba(16, 185, 129, 0.28);
        font-weight: 700;
    }
    .team-badge-billing-off {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
        font-weight: 600;
    }
    html[data-theme="dark"] body .team-badge-billing-on { color: #34d399; }
    html[data-theme="dark"] body .team-badge-billing-off {
        background: rgba(148, 163, 184, 0.12);
        color: #cbd5e1;
        border-color: rgba(148, 163, 184, 0.22);
    }

    .team-status-active,
    .team-status-pending {
        font-weight: 600;
        font-size: 12.5px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .team-status-active { color: #047857; }
    .team-status-pending { color: #b45309; }
    html[data-theme="dark"] body .team-status-active { color: #34d399; }
    html[data-theme="dark"] body .team-status-pending { color: #fbbf24; }

    .team-billing-req-pill {
        background: rgba(15, 118, 110, 0.12);
        color: #0f766e;
        border: 1px solid rgba(15, 118, 110, 0.28);
        padding: 2px 8px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .team-billing-req-box {
        background: #f0fdfa;
        border: 1px solid #ccfbf1;
        border-left: 3px solid #0f766e;
        border-radius: 6px;
        padding: 8px 12px;
        max-width: 320px;
    }
    .team-billing-req-note {
        font-size: 11px;
        color: #334155;
        font-style: italic;
        line-height: 1.4;
        margin-bottom: 8px;
    }
    html[data-theme="dark"] body .team-billing-req-pill { color: #5eead4; }
    html[data-theme="dark"] body .team-billing-req-box {
        background: rgba(15, 118, 110, 0.12);
        border-color: rgba(45, 212, 191, 0.25);
        border-left-color: #14b8a6;
    }
    html[data-theme="dark"] body .team-billing-req-note { color: #cbd5e1; }

    .team-empty-note {
        font-size: 13.5px;
        color: #64748b;
        margin: 0;
        text-align: center;
        padding: 24px 0;
    }
    html[data-theme="dark"] body .team-empty-note { color: #94a3b8; }

    .team-activity-item {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
    }
    .team-activity-author {
        font-size: 12px;
        font-weight: 700;
        color: #047857;
    }
    .team-activity-author.is-me {
        color: #0f766e;
    }
    .team-activity-time {
        font-size: 11px;
        color: #64748b;
    }
    .team-activity-title {
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 3px;
    }
    .team-activity-body {
        font-size: 12.5px;
        color: #475569;
        line-height: 1.5;
    }
    html[data-theme="dark"] body .team-activity-item {
        background: rgba(15, 23, 42, 0.55);
        border-color: #232b3e;
    }
    html[data-theme="dark"] body .team-activity-author { color: #34d399; }
    html[data-theme="dark"] body .team-activity-author.is-me { color: #5eead4; }
    html[data-theme="dark"] body .team-activity-title { color: #f8fafc; }
    html[data-theme="dark"] body .team-activity-body { color: #cbd5e1; }
</style>
@endsection

@section('content')
<div class="team-container">

    <!-- Flash Messages -->
    @if(session('status'))
        <div class="team-flash-success">
            <i class="fa-solid fa-circle-check" style="font-size: 18px;"></i>
            <span>{{ session('status') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="team-flash-error">
            <i class="fa-solid fa-circle-exclamation" style="font-size: 18px;"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Hero Header -->
    <div class="team-hero-header">
        <div>
            <div class="team-pill-badge">
                <i class="fa-solid fa-users"></i> Team Research Collaboration
            </div>
            <h1 class="team-title">Collaborative Workspace</h1>
            <p class="team-subtitle">
                Share legal research, bookmark acts and case laws, and collaborate on annotated document notes in real time with your team.
            </p>
        </div>
        @if(!$hasTeam)
            <a href="/subscription" class="team-hero-action-btn">
                <span>Compare All Plans</span>
                <i class="fa-solid fa-arrow-right" style="font-size: 11px;"></i>
            </a>
        @elseif($isOwner)
            <a href="{{ route('team.invite.index') }}" class="team-hero-action-btn">
                <i class="fa-solid fa-user-plus"></i>
                <span>Invite Members</span>
            </a>
        @endif
    </div>

    @if(!$hasTeam)
        <!-- No Multi-Seat Team Active - Compact 2-Column Upgrade Showcase -->
        <div class="team-card" style="padding: 26px 28px; margin-bottom: 0;">
            <div class="team-upgrade-split">
                <!-- Left: Overview & Benefits -->
                <div style="display: flex; flex-direction: column; justify-content: center; padding-right: 8px;">
                    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                        <div style="width: 44px; height: 44px; border-radius: 12px; background: #f0fdfa; border: 1px solid #ccfbf1; display: flex; align-items: center; justify-content: center; color: #0f766e; font-size: 20px; flex-shrink: 0;">
                            <i class="fa-solid fa-people-group"></i>
                        </div>
                        <h2 style="font-size: 19px; font-weight: 800; color: #0f172a; margin: 0; line-height: 1.25; font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;">
                            Unlock Multi-User Team Collaboration
                        </h2>
                    </div>
                    <p style="font-size: 13.5px; color: #64748b; margin: 0; line-height: 1.6;">
                        Your current account is configured for solo access. Upgrade to <strong style="color: #0f172a;">Essential (3 Users)</strong> or <strong style="color: #0f172a;">Premium (5 Users)</strong> to invite researchers to share your subscription, bookmarks, and notes.
                    </p>
                    <ul class="team-benefits-list">
                        <li><i class="fa-solid fa-check"></i><span>Shared bookmarks across acts, laws &amp; judgments</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Collaborative annotated document notes</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Centralized team seat &amp; billing control</span></li>
                    </ul>
                </div>

                <!-- Right: Side-by-Side Plan Tiles -->
                <div class="team-plans-pair">
                    <div class="team-plan-tile" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 10px;">
                            <span style="font-size: 16.5px; font-weight: 800; color: #0f172a; font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;">Essential Plan</span>
                            <span style="background: #ffffff; color: #334155; border: 1px solid #cbd5e1; padding: 2px 9px; border-radius: 999px; font-size: 11px; font-weight: 700; white-space: nowrap;">3 Users</span>
                        </div>
                        <p style="font-size: 13px; color: #64748b; margin: 0 0 18px 0; line-height: 1.55; flex: 1;">
                            Share your account with 2 other researchers. Unified library for team bookmarks and annotated document notes.
                        </p>
                        <a href="/subscription" class="btn-team-action btn-team-secondary" style="width: 100%; justify-content: center; padding: 10px 14px;">
                            View Essential Plan
                        </a>
                    </div>

                    <div class="team-plan-tile" style="background: #ffffff; border: 2px solid #0f766e; box-shadow: 0 8px 22px rgba(15, 118, 110, 0.08);">
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 10px;">
                            <span style="font-size: 16.5px; font-weight: 800; color: #0f172a; font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;">Premium Plan</span>
                            <span style="background: #f0fdfa; color: #0f766e; border: 1px solid #ccfbf1; padding: 2px 9px; border-radius: 999px; font-size: 11px; font-weight: 700; white-space: nowrap;">5 Users</span>
                        </div>
                        <p style="font-size: 13px; color: #64748b; margin: 0 0 18px 0; line-height: 1.55; flex: 1;">
                            Up to 5 simultaneous researchers. Full collaborative suite, team document downloads, and priority support.
                        </p>
                        <a href="/subscription" class="btn-team-action" style="width: 100%; justify-content: center; padding: 10px 14px; background: #161925; color: #ffffff;">
                            View Premium Plan
                        </a>
                    </div>
                </div>
            </div>
        </div>

    @else
        <!-- Active Team Workspace -->

        <!-- Team Members List -->
        <div class="team-card">
            <div class="team-card-header">
                <h3 class="team-card-title">
                    <i class="fa-solid fa-users-gear"></i> Team Members & Collaborators
                </h3>
                <span class="team-card-meta">
                    {{ 1 + $acceptedMembers->count() }} Active Users &bull; {{ $pendingInvites->count() }} Pending
                </span>
            </div>

            <div style="overflow-x: auto;">
                <table class="member-table">
                    <thead>
                        <tr>
                            <th style="white-space: nowrap;">Researcher</th>
                            <th style="white-space: nowrap;">Workspace Role</th>
                            <th>Status</th>
                            @if($isOwner)
                                <th style="text-align: right; white-space: nowrap; width: 100px;">Action</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Primary Owner Row -->
                        <tr>
                            <td style="white-space: nowrap;">
                                <div>
                                    <div class="team-member-name">{{ $owner->name }} {{ $owner->lname }}</div>
                                    <div class="team-member-email">{{ $owner->email }}</div>
                                </div>
                            </td>
                            <td style="white-space: nowrap;">
                                <span class="team-badge-owner">
                                    <i class="fa-solid fa-crown" style="font-size: 10px;"></i> Team Owner
                                </span>
                            </td>
                            <td style="white-space: nowrap;">
                                <span class="team-status-active">
                                    <span style="width: 7px; height: 7px; border-radius: 50%; background: #10b981;"></span> Primary Subscriber
                                </span>
                            </td>
                            @if($isOwner)
                                <td style="text-align: right; color: #64748b; font-size: 13px;">-</td>
                            @endif
                        </tr>

                        <!-- Accepted Collaborators -->
                        @foreach($acceptedMembers as $member)
                            @php
                                $mUser = $member->member;
                                $name = $mUser ? trim($mUser->name . ' ' . $mUser->lname) : 'Team Member';
                            @endphp
                            <tr>
                                <td style="white-space: nowrap;">
                                    <div>
                                        <div class="team-member-name">{{ $name }}</div>
                                        <div class="team-member-email">{{ $member->email }}</div>
                                    </div>
                                </td>
                                <td style="white-space: nowrap;">
                                    <div style="display: flex; flex-direction: column; gap: 5px; align-items: flex-start;">
                                        <span class="team-badge-collab">
                                            Collaborator
                                        </span>
                                        @if($member->can_manage_billing)
                                            <span class="team-badge-billing-on" title="This collaborator has permission to purchase/modify subscriptions">
                                                <i class="fa-solid fa-credit-card"></i> Billing Permitted
                                            </span>
                                        @else
                                            <span class="team-badge-billing-off" title="This collaborator cannot purchase subscriptions without Account Holder approval">
                                                <i class="fa-solid fa-lock"></i> Billing Restricted
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div style="display: flex; flex-direction: column; gap: 8px;">
                                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                            <span class="team-status-active">
                                                <span style="width: 7px; height: 7px; border-radius: 50%; background: #10b981;"></span> Active
                                            </span>
                                            @if($isOwner && $member->billing_request_status === 'pending' && $member->requestedPlan)
                                                <span class="team-billing-req-pill">
                                                    <i class="fa-solid fa-bell"></i> Requested: {{ $member->requestedPlan->type }}
                                                </span>
                                            @endif
                                        </div>

                                        @if($isOwner && $member->billing_request_status === 'pending' && $member->requestedPlan)
                                            <div class="team-billing-req-box">
                                                @if($member->billing_request_note)
                                                    <div class="team-billing-req-note">
                                                        "{{ $member->billing_request_note }}"
                                                    </div>
                                                @endif
                                                <div style="display: flex; gap: 6px; align-items: center; flex-wrap: wrap;">
                                                    <form action="{{ route('team.member.respond_billing_request', $member->id) }}" method="POST" style="display: inline; margin: 0;">
                                                        @csrf
                                                        <input type="hidden" name="action" value="grant_and_approve">
                                                        <button type="submit" class="btn-team-action" style="padding: 4px 9px; font-size: 11px; background: #047857; color: #ffffff; border-radius: 6px;" title="Grant billing permission and approve upgrade">
                                                            <i class="fa-solid fa-check"></i> Grant Permission
                                                        </button>
                                                    </form>
                                                    <a href="/subscription" class="btn-team-action btn-team-secondary" style="padding: 4px 9px; font-size: 11px; border-radius: 6px; text-decoration: none;" title="Upgrade workspace subscription">
                                                        Upgrade Plan
                                                    </a>
                                                    <form action="{{ route('team.member.respond_billing_request', $member->id) }}" method="POST" style="display: inline; margin: 0;">
                                                        @csrf
                                                        <input type="hidden" name="action" value="dismiss">
                                                        <button type="submit" class="btn-team-action btn-team-secondary" style="padding: 4px 9px; font-size: 11px; border-radius: 6px;" title="Dismiss request">
                                                            Dismiss
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                @if($isOwner)
                                    <td style="text-align: right; white-space: nowrap;">
                                        <div style="display: flex; gap: 8px; align-items: center; justify-content: flex-end;">
                                            <form action="{{ route('team.member.toggle_billing', $member->id) }}" method="POST" style="margin: 0;">
                                                @csrf
                                                <button type="submit" class="btn-action-icon {{ $member->can_manage_billing ? 'btn-action-revoke' : 'btn-action-grant' }}" title="{{ $member->can_manage_billing ? 'Revoke Billing Permission' : 'Grant Billing Permission' }}">
                                                    <i class="fa-solid {{ $member->can_manage_billing ? 'fa-lock' : 'fa-key' }}"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('team.member.remove', $member->id) }}" method="POST" onsubmit="return confirm('Remove {{ $member->email }} from the team? They will lose access to shared notes and platform features.')" style="margin: 0;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action-icon btn-action-danger" title="Remove {{ $name }} from team">
                                                    <i class="fa-solid fa-user-minus"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @endforeach

                        <!-- Pending Invites -->
                        @foreach($pendingInvites as $invite)
                            <tr>
                                <td style="white-space: nowrap;">
                                    <div>
                                        <div class="team-member-name">Pending Invite</div>
                                        <div class="team-member-email">{{ $invite->email }}</div>
                                    </div>
                                </td>
                                <td style="white-space: nowrap;">
                                    <span class="team-badge-invitee">
                                        Invitee
                                    </span>
                                </td>
                                <td>
                                    <span class="team-status-pending">
                                        <i class="fa-solid fa-clock" style="font-size: 10px;"></i> Awaiting Acceptance
                                    </span>
                                </td>
                                @if($isOwner)
                                    <td style="text-align: right; white-space: nowrap;">
                                        <div style="display: flex; gap: 8px; justify-content: flex-end; align-items: center;">
                                            <form action="{{ route('team.invite.resend', $invite->id) }}" method="POST" style="margin: 0;">
                                                @csrf
                                                <button type="submit" class="btn-action-icon btn-action-grant" title="Resend invitation email to {{ $invite->email }}">
                                                    <i class="fa-solid fa-rotate-right"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('team.member.remove', $invite->id) }}" method="POST" onsubmit="return confirm('Cancel invitation for {{ $invite->email }}?')" style="margin: 0;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action-icon btn-action-danger" title="Cancel invitation for {{ $invite->email }}">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Shared Team Research Activity Log -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 24px;">
            <!-- Recent Shared Notes -->
            <div class="team-card">
                <div class="team-card-header">
                    <h3 class="team-card-title">
                        <i class="fa-solid fa-pen-to-square"></i> Recent Team Notes
                    </h3>
                    <a href="/accounts/notes/{{ auth()->id() }}" class="team-card-link">
                        View All Notes &rarr;
                    </a>
                </div>

                @if($recentNotes->isEmpty())
                    <p class="team-empty-note">
                        No team notes created yet. When any team member annotates laws, they will appear here.
                    </p>
                @else
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        @foreach($recentNotes as $n)
                            @php
                                $author = $n->user ? trim($n->user->name . ' ' . $n->user->lname) : 'Researcher';
                                $isMe = $n->user_id === auth()->id();
                            @endphp
                            <div class="team-activity-item">
                                <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 6px;">
                                    <span class="team-activity-author {{ $isMe ? 'is-me' : '' }}">
                                        {{ $isMe ? 'You' : $author }}
                                    </span>
                                    <span class="team-activity-time">{{ $n->created_at->diffForHumans() }}</span>
                                </div>
                                <div class="team-activity-title">
                                    {{ $n->document_title }} &bull; {{ $n->article_section }}
                                </div>
                                <div class="team-activity-body">
                                    "{{ Str::limit($n->note_content, 110) }}"
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Recent Shared Bookmarks -->
            <div class="team-card">
                <div class="team-card-header">
                    <h3 class="team-card-title">
                        <i class="fa-solid fa-bookmark"></i> Recent Team Bookmarks
                    </h3>
                    <a href="/accounts/bookmarks/{{ auth()->id() }}" class="team-card-link">
                        View All Bookmarks &rarr;
                    </a>
                </div>

                @if($recentBookmarks->isEmpty())
                    <p class="team-empty-note">
                        No team bookmarks saved yet. Bookmarks saved by team members sync here automatically.
                    </p>
                @else
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        @foreach($recentBookmarks as $b)
                            @php
                                $bAuthor = $b->user ? trim($b->user->name . ' ' . $b->user->lname) : 'Researcher';
                                $isMe = $b->user_id === auth()->id();
                            @endphp
                            <div class="team-activity-item">
                                <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 6px;">
                                    <span class="team-activity-author {{ $isMe ? 'is-me' : '' }}">
                                        {{ $isMe ? 'You' : $bAuthor }}
                                    </span>
                                    <span class="team-activity-time">{{ $b->created_at->diffForHumans() }}</span>
                                </div>
                                <div class="team-activity-title">
                                    {{ $b->act_title }}
                                </div>
                                <div class="team-activity-body">
                                    Section: {{ $b->act_section }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

    @endif

</div>
@endsection
