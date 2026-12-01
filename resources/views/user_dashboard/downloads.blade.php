@extends('layouts.user')

@section('title', 'My Downloads')

@section('styles')
<style>
    .downloads-header-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 20px;
    }

    .sub-tabs {
        display: inline-flex;
        gap: 4px;
        padding: 4px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        margin-bottom: 0;
    }

    .sub-tab-btn {
        background: transparent;
        border: none;
        color: #64748b;
        padding: 7px 14px;
        border-radius: 7px;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: all 0.15s ease;
    }

    .sub-tab-btn:hover {
        color: #0f172a;
        background: rgba(15, 23, 42, 0.04);
    }

    .sub-tab-btn.active {
        background: #0f766e;
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(15, 118, 110, 0.22);
    }

    .downloads-filter-bar {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
    }

    .downloads-search-wrap {
        position: relative;
        flex: 1;
        max-width: 460px;
    }

    .downloads-search-wrap i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 13px;
        pointer-events: none;
    }

    .downloads-search-input {
        width: 100%;
        height: 40px;
        padding: 0 14px 0 38px;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        color: #0f172a;
        font-size: 13.5px;
        font-family: inherit;
        outline: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
    }

    .downloads-search-input:focus {
        background: #ffffff;
        border-color: #0f766e;
        box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14);
    }

    .downloads-empty-box {
        text-align: center;
        padding: 48px 20px;
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 14px;
    }

    .downloads-empty-icon {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: #f0fdfa;
        border: 1px solid #ccfbf1;
        color: #0f766e;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 14px;
    }

    .downloads-empty-box h3 {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 6px;
    }

    .downloads-empty-box p {
        font-size: 13.5px;
        color: #64748b;
        max-width: 440px;
        margin: 0 auto 18px;
        line-height: 1.55;
    }

    .downloads-empty-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .btn-dl-cta {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 16px;
        border-radius: 9px;
        background: #161925;
        border: 1px solid #161925;
        color: #ffffff;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .btn-dl-cta:hover {
        background: #0f766e;
        border-color: #0f766e;
        color: #ffffff;
    }

    @media (max-width: 640px) {
        .sub-tabs {
            width: 100%;
        }
        .sub-tab-btn {
            flex: 1;
            justify-content: center;
            padding: 7px 10px;
            font-size: 12.5px;
        }
        .downloads-search-wrap {
            max-width: 100%;
        }
    }
</style>
@endsection

@section('content')
@php
    $totalAllDownloads = (int) $user_total_section_downloads + (int) $user_total_full_downloads;
@endphp
<div class="content-card">
    <div class="downloads-header-row">
        <div>
            <h1 class="card-title" style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <i class="fa-solid fa-cloud-arrow-down" style="color: #0f766e; font-size: 22px;"></i>
                <span>My Downloads</span>
                <span class="badge" style="background: #f0fdfa; color: #0f766e; border: 1px solid #ccfbf1; padding: 2px 9px; border-radius: 12px; font-size: 13px; font-weight: 700;">
                    {{ $totalAllDownloads }}
                </span>
            </h1>
            <p class="card-subtitle" style="margin-bottom: 0;">Access and manage your downloaded sections and full Acts.</p>
        </div>

        <!-- Inline Segmented Tab Switcher -->
        <div class="sub-tabs" role="tablist">
            <button type="button" class="sub-tab-btn active" id="btn-sections" onclick="switchTab('sections')">
                <i class="fa-solid fa-file-lines"></i>
                <span>Downloaded Sections</span>
                <span style="font-size: 11px; background: rgba(255,255,255,0.2); padding: 1px 6px; border-radius: 5px;">{{ $user_total_section_downloads }}</span>
            </button>
            <button type="button" class="sub-tab-btn" id="btn-acts" onclick="switchTab('acts')">
                <i class="fa-solid fa-file-pdf"></i>
                <span>Full Acts</span>
                <span style="font-size: 11px; background: rgba(15,23,42,0.08); padding: 1px 6px; border-radius: 5px;">{{ $user_total_full_downloads }}</span>
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-banner alert-banner-success" style="margin-bottom: 18px;">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($totalAllDownloads > 0)
        <div class="downloads-filter-bar">
            <div class="downloads-search-wrap">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="downloadsSearchInput" class="downloads-search-input" placeholder="Filter downloaded sections or full Acts..." oninput="filterDownloadsTable()">
            </div>
        </div>
    @endif

    <!-- Downloaded Sections -->
    <div id="table-sections">
        @if(count($order_by_sections) > 0)
            <div class="table-responsive">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Section Document</th>
                            <th>Date Added</th>
                            <th style="width: 260px; text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order_by_sections as $order_by_section)
                            <tr class="download-row">
                                <td>
                                    @include('all_user_downloads.section_act_link')
                                </td>
                                <td style="color: #64748b; font-size: 13.5px;">
                                    {{ date("F j, Y", strtotime($order_by_section->created_at)) }}
                                </td>
                                <td>
                                    <div style="display: flex; gap: 8px; justify-content: flex-end; align-items: center;">
                                        @include('all_user_downloads.section_act_download_link_icon')
                                        @include('all_user_downloads.section_act_link_icon')
                                        <form action="/downloads/{{ $order_by_section->id }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this download?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action-danger" style="padding: 6px 12px; font-size: 12.5px;">
                                                <i class="fa-solid fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="downloads-empty-box">
                <div class="downloads-empty-icon">
                    <i class="fa-solid fa-file-lines"></i>
                </div>
                <h3>No Section Downloads Yet</h3>
                <p>You haven't downloaded any legal sections yet. Open any article or section in the reader to save a PDF copy here for offline access.</p>
                <div class="downloads-empty-actions">
                    <a href="/constitution/Republic/Ghana/1" class="btn-dl-cta">
                        <i class="fa-solid fa-landmark"></i> Explore Constitution
                    </a>
                    <a href="/new-laws" class="btn-dl-cta">
                        <i class="fa-solid fa-scale-balanced"></i> Browse New Laws
                    </a>
                </div>
            </div>
        @endif
    </div>

    <!-- Full Acts -->
    <div id="table-acts" style="display: none;">
        @if(count($order_by_acts) > 0)
            <div class="table-responsive">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Act Document</th>
                            <th>Date Added</th>
                            <th style="width: 260px; text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order_by_acts as $order_by_act)
                            <tr class="download-row">
                                <td>
                                    @include('all_user_downloads.full_act_link')
                                </td>
                                <td style="color: #64748b; font-size: 13.5px;">
                                    {{ date("F j, Y", strtotime($order_by_act->created_at)) }}
                                </td>
                                <td>
                                    <div style="display: flex; gap: 8px; justify-content: flex-end; align-items: center;">
                                        @include('all_user_downloads.full_act_download_link_icon')
                                        @include('all_user_downloads.full_act_link_icon')
                                        <form action="/downloads/{{ $order_by_act->id }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this Act from downloads?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action-danger" style="padding: 6px 12px; font-size: 12.5px;">
                                                <i class="fa-solid fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="downloads-empty-box">
                <div class="downloads-empty-icon">
                    <i class="fa-solid fa-file-pdf"></i>
                </div>
                <h3>No Full Acts Downloaded Yet</h3>
                <p>Full Act PDFs you download from Existing Laws or Acts of Parliament will appear here for quick offline reference.</p>
                <div class="downloads-empty-actions">
                    <a href="/new-laws" class="btn-dl-cta">
                        <i class="fa-solid fa-scale-balanced"></i> Browse New Laws
                    </a>
                    <a href="/existing-laws" class="btn-dl-cta">
                        <i class="fa-solid fa-scroll"></i> Browse Existing Laws
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    function switchTab(type) {
        const sectionsBtn = document.getElementById('btn-sections');
        const actsBtn = document.getElementById('btn-acts');
        const sectionsTable = document.getElementById('table-sections');
        const actsTable = document.getElementById('table-acts');

        if (type === 'sections') {
            sectionsBtn.classList.add('active');
            actsBtn.classList.remove('active');
            sectionsTable.style.display = 'block';
            actsTable.style.display = 'none';
        } else {
            actsBtn.classList.add('active');
            sectionsBtn.classList.remove('active');
            actsTable.style.display = 'block';
            sectionsTable.style.display = 'none';
        }
        filterDownloadsTable();
    }

    function filterDownloadsTable() {
        const input = document.getElementById('downloadsSearchInput');
        if (!input) return;
        const query = input.value.trim().toLowerCase();
        document.querySelectorAll('.download-row').forEach(function (row) {
            const text = (row.textContent || '').toLowerCase();
            row.style.display = !query || text.includes(query) ? '' : 'none';
        });
    }
</script>
@endsection
