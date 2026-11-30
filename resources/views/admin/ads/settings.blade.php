@extends('layouts.admin')

@section('title', 'Ad Rotation & Pricing Settings')

@section('styles')
<style>
    .settings-panel {
        background: #0f172a;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
    }
    .panel-heading {
        font-size: 17px;
        font-weight: 800;
        color: #fff;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .panel-subheading {
        font-size: 13px;
        color: #94a3b8;
        margin-bottom: 20px;
    }
    .form-label-custom {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #cbd5e1;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
    }
    .form-control-custom {
        width: 100%;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        color: #fff;
        padding: 10px 14px;
        font-size: 13.5px;
        outline: none;
        transition: border-color 0.2s;
    }
    .form-control-custom:focus {
        border-color: #3b82f6;
        background: rgba(255, 255, 255, 0.07);
    }
    .package-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        color: #f1f5f9;
    }
    .package-table th {
        background: rgba(255, 255, 255, 0.03);
        padding: 12px 16px;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #94a3b8;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        font-weight: 700;
    }
    .package-table td {
        padding: 14px 16px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        vertical-align: middle;
        font-size: 13.5px;
    }
    .package-table tr:hover td {
        background: rgba(255, 255, 255, 0.02);
    }
</style>
@endsection

@section('content')
<div class="page-header" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; margin-bottom: 24px;">
    <div>
        <h1 class="page-title" style="margin: 0; font-size: 24px; font-weight: 800; color: #fff;">
            <i class="fa-solid fa-sliders" style="color: #3b82f6; margin-right: 8px;"></i>
            Ad Rotation &amp; Pricing Configuration
        </h1>
        <p class="page-subtitle" style="margin: 4px 0 0; color: #94a3b8; font-size: 13.5px;">
            Set duration pricing tiers and configure the rotation interval when multiple ads are active simultaneously.
        </p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('admin.ads.campaigns') }}" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 8px; padding: 9px 16px; border-radius: 10px; font-weight: 600; font-size: 13px;">
            <i class="fa-solid fa-arrow-left"></i> Back to Ad Campaigns
        </a>
    </div>
</div>

@if(session('success'))
    <div style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.3); color: #34d399; padding: 12px 18px; border-radius: 10px; margin-bottom: 20px; font-size: 13.5px;">
        <i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}
    </div>
@endif

<!-- Rotation Interval Setting Panel -->
<div class="settings-panel">
    <div class="panel-heading">
        <i class="fa-solid fa-rotate text-primary"></i> Live Ads Rotation Time Frame
    </div>
    <div class="panel-subheading">
        When multiple users have approved advertisements running at the same time (e.g. 4 different ads), this setting controls how long each advertisement is visible before rotating to the next.
    </div>

    <form method="POST" action="{{ route('admin.ads.settings.update') }}">
        @csrf
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; align-items: flex-end;">
            <div>
                <label class="form-label-custom">Display Duration Per Ad (Seconds)</label>
                <div style="position: relative; display: flex; align-items: center;">
                    <input type="number" name="ad_display_seconds" value="{{ $displaySeconds }}" min="3" max="120" class="form-control-custom" required style="padding-right: 50px;">
                    <span style="position: absolute; right: 14px; color: #94a3b8; font-size: 12px; font-weight: 700;">sec</span>
                </div>
                <small style="color: #64748b; font-size: 11.5px; margin-top: 4px; display: block;">Recommended: 6 to 12 seconds per ad.</small>
            </div>

            <div>
                <label class="form-label-custom">Billing Currency</label>
                <input type="text" name="ad_currency" value="{{ $currency }}" class="form-control-custom" maxlength="10" required>
                <small style="color: #64748b; font-size: 11.5px; margin-top: 4px; display: block;">Default: GHS (Ghana Cedis).</small>
            </div>

            <div>
                <button type="submit" class="btn btn-primary" style="padding: 10px 22px; border-radius: 10px; font-weight: 700; font-size: 13px;">
                    <i class="fa-solid fa-floppy-disk mr-2"></i> Save Rotation Settings
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Duration Packages & Pricing Panel -->
<div class="settings-panel">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; margin-bottom: 16px;">
        <div>
            <div class="panel-heading" style="margin-bottom: 4px;">
                <i class="fa-solid fa-tags text-warning"></i> Ad Duration Packages &amp; Pricing
            </div>
            <div style="font-size: 13px; color: #94a3b8;">
                The amount charged to users / guests is based on these duration packages set by the admin.
            </div>
        </div>

        <button type="button" class="btn btn-primary" onclick="openAddPackageModal()" style="display: inline-flex; align-items: center; gap: 8px; padding: 9px 18px; border-radius: 10px; font-weight: 700; font-size: 13px;">
            <i class="fa-solid fa-plus"></i> Add Duration Package
        </button>
    </div>

    <div style="overflow-x: auto;">
        <table class="package-table">
            <thead>
                <tr>
                    <th>Package Name</th>
                    <th>Duration (Days)</th>
                    <th>Charged Amount</th>
                    <th>Sort Order</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($durations as $d)
                    <tr>
                        <td style="font-weight: 700; color: #fff;">{{ $d->name }}</td>
                        <td>
                            <span style="background: rgba(59, 130, 246, 0.12); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.3); padding: 3px 10px; border-radius: 6px; font-size: 12px; font-weight: 700;">
                                {{ $d->days }} Days
                            </span>
                        </td>
                        <td style="font-size: 16px; font-weight: 900; color: #0f766e;">
                            {{ $d->formatted_price }}
                        </td>
                        <td>{{ $d->sort_order }}</td>
                        <td>
                            @if($d->is_active)
                                <span style="background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3); padding: 3px 8px; border-radius: 100px; font-size: 11px; font-weight: 700;">
                                    Active
                                </span>
                            @else
                                <span style="background: rgba(100, 116, 139, 0.15); color: #94a3b8; border: 1px solid rgba(100, 116, 139, 0.3); padding: 3px 8px; border-radius: 100px; font-size: 11px; font-weight: 700;">
                                    Disabled
                                </span>
                            @endif
                        </td>
                        <td>
                            <div style="display: flex; gap: 8px;">
                                <button type="button" class="btn btn-sm btn-secondary" onclick="openEditPackageModal({{ json_encode($d) }})" style="padding: 5px 12px; border-radius: 6px; font-size: 12px;">
                                    <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
                                </button>
                                <form method="POST" action="{{ route('admin.ads.durations.delete', $d->id) }}" onsubmit="return confirm('Delete this package?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm text-danger" style="background: transparent; border: none; padding: 5px 8px;">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 30px; color: #94a3b8;">
                            No duration packages found. Click "Add Duration Package" to create one.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add/Edit Package Modal -->
<div id="packageModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.85); backdrop-filter: blur(8px); z-index: 999999; align-items: center; justify-content: center; padding: 20px;">
    <div style="max-width: 480px; width: 100%; background: #0f172a; border-radius: 16px; border: 1px solid rgba(255,255,255,0.15); overflow: hidden;">
        <form id="packageForm" method="POST" action="{{ route('admin.ads.durations.store') }}">
            @csrf
            <div id="methodField"></div>
            <div style="padding: 16px 20px; border-bottom: 1px solid rgba(255,255,255,0.08); display: flex; justify-content: space-between; align-items: center;">
                <h5 id="packageModalTitle" style="color: #fff; margin: 0; font-size: 16px; font-weight: 700;">Add Duration Package</h5>
                <button type="button" onclick="closePackageModal()" style="background: none; border: none; color: #94a3b8; font-size: 22px; cursor: pointer;">&times;</button>
            </div>
            <div style="padding: 20px;">
                <div style="margin-bottom: 14px;">
                    <label class="form-label-custom">Package Name</label>
                    <input type="text" name="name" id="pkgName" placeholder="e.g. 7 Days / 1 Month" class="form-control-custom" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px;">
                    <div>
                        <label class="form-label-custom">Duration in Days</label>
                        <input type="number" name="days" id="pkgDays" min="1" max="365" placeholder="7" class="form-control-custom" required>
                    </div>
                    <div>
                        <label class="form-label-custom">Price Amount</label>
                        <input type="number" step="0.01" name="price" id="pkgPrice" min="0" placeholder="150.00" class="form-control-custom" required>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 16px;">
                    <div>
                        <label class="form-label-custom">Currency</label>
                        <input type="text" name="currency" id="pkgCurrency" value="GHS" class="form-control-custom">
                    </div>
                    <div>
                        <label class="form-label-custom">Sort Order</label>
                        <input type="number" name="sort_order" id="pkgOrder" value="0" class="form-control-custom">
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 8px;">
                    <input type="checkbox" name="is_active" id="pkgActive" value="1" checked style="width: 16px; height: 16px; accent-color: #3b82f6;">
                    <label for="pkgActive" style="color: #fff; font-size: 13px; font-weight: 600; cursor: pointer; margin: 0;">Active (available for users to select)</label>
                </div>
            </div>
            <div style="padding: 14px 20px; background: rgba(255,255,255,0.02); border-top: 1px solid rgba(255,255,255,0.08); display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="closePackageModal()" class="btn btn-secondary" style="padding: 8px 16px; border-radius: 8px; font-size: 13px;">Cancel</button>
                <button type="submit" class="btn btn-primary" style="padding: 8px 18px; border-radius: 8px; font-size: 13px; font-weight: 700;">Save Package</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddPackageModal() {
    var form = document.getElementById('packageForm');
    form.action = "{{ route('admin.ads.durations.store') }}";
    document.getElementById('methodField').innerHTML = '';
    document.getElementById('packageModalTitle').innerText = 'Add Duration Package';
    document.getElementById('pkgName').value = '';
    document.getElementById('pkgDays').value = '';
    document.getElementById('pkgPrice').value = '';
    document.getElementById('pkgCurrency').value = 'GHS';
    document.getElementById('pkgOrder').value = '0';
    document.getElementById('pkgActive').checked = true;

    document.getElementById('packageModal').style.display = 'flex';
}

function openEditPackageModal(pkg) {
    var form = document.getElementById('packageForm');
    form.action = '/admin/ads/durations/' + pkg.id;
    document.getElementById('methodField').innerHTML = '<input type="hidden" name="_method" value="PUT">';
    document.getElementById('packageModalTitle').innerText = 'Edit Duration Package';
    document.getElementById('pkgName').value = pkg.name;
    document.getElementById('pkgDays').value = pkg.days;
    document.getElementById('pkgPrice').value = pkg.price;
    document.getElementById('pkgCurrency').value = pkg.currency || 'GHS';
    document.getElementById('pkgOrder').value = pkg.sort_order || 0;
    document.getElementById('pkgActive').checked = pkg.is_active ? true : false;

    document.getElementById('packageModal').style.display = 'flex';
}

function closePackageModal() {
    document.getElementById('packageModal').style.display = 'none';
}
</script>
@endsection
