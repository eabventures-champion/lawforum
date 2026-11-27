<?php

namespace App\Http\Controllers\Admin;

use App\AdCampaign;
use App\AdDuration;
use App\AdSetting;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdCampaignController extends Controller
{
    /**
     * Display listing of ad campaigns with status tabs.
     */
    public function campaigns(Request $request)
    {
        $status = $request->get('status', 'all');

        $query = AdCampaign::with(['user', 'duration'])->latest('id');

        if ($status === 'pending') {
            $query->where('status', 'pending_approval');
        } elseif ($status === 'active') {
            $now = now();
            $query->where('status', 'approved')
                ->where('payment_status', 'paid')
                ->where(function ($q) use ($now) {
                    $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
                })
                ->where(function ($q) use ($now) {
                    $q->whereNull('expires_at')->orWhere('expires_at', '>=', $now);
                });
        } elseif ($status === 'expired') {
            $query->where('status', 'approved')
                ->whereNotNull('expires_at')
                ->where('expires_at', '<', now());
        } elseif ($status === 'rejected') {
            $query->where('status', 'rejected');
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('advertiser_name', 'like', "%{$q}%")
                    ->orWhere('advertiser_email', 'like', "%{$q}%")
                    ->orWhere('target_url', 'like', "%{$q}%")
                    ->orWhere('payment_reference', 'like', "%{$q}%");
            });
        }

        $campaigns = $query->paginate(15)->appends($request->query());

        // Counts for tabs
        $now = now();
        $counts = [
            'all' => AdCampaign::count(),
            'pending' => AdCampaign::where('status', 'pending_approval')->count(),
            'active' => AdCampaign::where('status', 'approved')
                ->where('payment_status', 'paid')
                ->where(function ($q) use ($now) {
                    $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
                })
                ->where(function ($q) use ($now) {
                    $q->whereNull('expires_at')->orWhere('expires_at', '>=', $now);
                })->count(),
            'expired' => AdCampaign::where('status', 'approved')->whereNotNull('expires_at')->where('expires_at', '<', $now)->count(),
            'rejected' => AdCampaign::where('status', 'rejected')->count(),
        ];

        $displaySeconds = AdSetting::getDisplaySeconds();

        return view('admin.ads.campaigns', compact('campaigns', 'counts', 'status', 'displaySeconds'));
    }

    /**
     * Approve an ad campaign and calculate duration window.
     */
    public function approve(Request $request, $id)
    {
        $campaign = AdCampaign::findOrFail($id);
        $campaign->approve($request->input('admin_notes'));

        return redirect()->back()->with('success', "Ad campaign for '{$campaign->advertiser_name}' has been approved and is now live for {$campaign->duration_days} days!");
    }

    /**
     * Reject an ad campaign.
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'nullable|string|max:500',
        ]);

        $campaign = AdCampaign::findOrFail($id);
        $campaign->reject($request->input('rejection_reason'));

        return redirect()->back()->with('info', "Ad campaign for '{$campaign->advertiser_name}' was rejected.");
    }

    /**
     * Pause or resume an approved campaign.
     */
    public function togglePause($id)
    {
        $campaign = AdCampaign::findOrFail($id);
        if ($campaign->status === 'approved') {
            $campaign->status = 'paused';
            $msg = 'Ad campaign paused.';
        } elseif ($campaign->status === 'paused') {
            $campaign->status = 'approved';
            $msg = 'Ad campaign resumed and is now active.';
        } else {
            return redirect()->back()->with('error', 'Only approved or paused campaigns can be toggled.');
        }

        $campaign->save();
        return redirect()->back()->with('success', $msg);
    }

    /**
     * Delete an ad campaign.
     */
    public function delete($id)
    {
        $campaign = AdCampaign::findOrFail($id);

        if ($campaign->image_path && strpos($campaign->image_path, 'uploads/ads/') === 0) {
            $filePath = public_path($campaign->image_path);
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
        }

        $campaign->delete();
        return redirect()->back()->with('success', 'Ad campaign deleted successfully.');
    }

    /**
     * Display ad pricing and rotation settings page.
     */
    public function settings()
    {
        $durations = AdDuration::ordered()->get();
        $displaySeconds = AdSetting::getDisplaySeconds();
        $currency = AdSetting::get('ad_currency', 'GHS');

        return view('admin.ads.settings', compact('durations', 'displaySeconds', 'currency'));
    }

    /**
     * Update rotation duration in seconds.
     */
    public function updateSettings(Request $request)
    {
        $request->validate([
            'ad_display_seconds' => 'required|integer|min:3|max:120',
            'ad_currency' => 'required|string|max:10',
        ]);

        AdSetting::set('ad_display_seconds', (string) $request->ad_display_seconds);
        AdSetting::set('ad_currency', strtoupper(trim($request->ad_currency)));

        return redirect()->back()->with('success', 'Ad rotation display settings updated successfully!');
    }

    /**
     * Store a new duration package.
     */
    public function storeDuration(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:80',
            'days' => 'required|integer|min:1|max:365',
            'price' => 'required|numeric|min:0',
            'currency' => 'nullable|string|max:10',
            'sort_order' => 'nullable|integer',
        ]);

        AdDuration::create([
            'name' => trim($request->name),
            'days' => (int) $request->days,
            'price' => (float) $request->price,
            'currency' => strtoupper(trim($request->input('currency') ?: AdSetting::get('ad_currency', 'GHS'))),
            'is_active' => $request->has('is_active'),
            'sort_order' => (int) ($request->sort_order ?: 0),
        ]);

        return redirect()->back()->with('success', 'New ad duration package added successfully!');
    }

    /**
     * Update an existing duration package.
     */
    public function updateDuration(Request $request, $id)
    {
        $duration = AdDuration::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:80',
            'days' => 'required|integer|min:1|max:365',
            'price' => 'required|numeric|min:0',
            'currency' => 'nullable|string|max:10',
            'sort_order' => 'nullable|integer',
        ]);

        $duration->update([
            'name' => trim($request->name),
            'days' => (int) $request->days,
            'price' => (float) $request->price,
            'currency' => strtoupper(trim($request->input('currency') ?: $duration->currency)),
            'is_active' => $request->has('is_active'),
            'sort_order' => (int) ($request->sort_order ?: 0),
        ]);

        return redirect()->back()->with('success', 'Ad duration package updated successfully!');
    }

    /**
     * Delete a duration package.
     */
    public function deleteDuration($id)
    {
        $duration = AdDuration::findOrFail($id);
        $duration->delete();

        return redirect()->back()->with('success', 'Duration package deleted.');
    }
}
