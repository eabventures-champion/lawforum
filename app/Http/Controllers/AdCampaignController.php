<?php

namespace App\Http\Controllers;

use App\AdCampaign;
use App\AdDuration;
use App\AdSetting;
use App\PaymentSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AdCampaignController extends Controller
{
    /**
     * Get active duration packages and pricing for the modal.
     */
    public function getPricing()
    {
        $packages = AdDuration::active()->ordered()->get();
        $currency = AdSetting::get('ad_currency', 'GHS');
        $displaySeconds = AdSetting::getDisplaySeconds();

        return response()->json([
            'packages' => $packages,
            'currency' => $currency,
            'display_seconds' => $displaySeconds,
        ]);
    }

    /**
     * Handle user / guest ad request submission.
     */
    public function submit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'advertiser_name' => 'required|string|max:120',
            'advertiser_email' => 'required|email|max:120',
            'advertiser_phone' => 'nullable|string|max:40',
            'target_url' => 'required|string|max:500',
            'ad_duration_id' => 'required|exists:ad_durations,id',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:5120', // Max 5MB
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $duration = AdDuration::findOrFail($request->ad_duration_id);

        // Normalize target URL (ensure scheme exists)
        $targetUrl = trim($request->target_url);
        if (!preg_match('#^https?://#i', $targetUrl) && !str_starts_with($targetUrl, 'tel:') && !str_starts_with($targetUrl, 'mailto:')) {
            $targetUrl = 'https://' . $targetUrl;
        }

        // Upload single image file
        $file = $request->file('image');
        $uploadDir = public_path('uploads/ads');
        if (!File::exists($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        $filename = 'ad_' . time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $file->move($uploadDir, $filename);
        $imagePath = 'uploads/ads/' . $filename;

        $currency = $duration->currency ?: AdSetting::get('ad_currency', 'GHS');
        $amount = $duration->price;
        $txRef = 'LF-AD-' . time() . '-' . Str::upper(Str::random(6));

        $campaign = AdCampaign::create([
            'user_id' => auth()->id(),
            'advertiser_name' => trim($request->advertiser_name),
            'advertiser_email' => trim($request->advertiser_email),
            'advertiser_phone' => trim($request->advertiser_phone),
            'image_path' => $imagePath,
            'target_url' => $targetUrl,
            'ad_duration_id' => $duration->id,
            'duration_days' => $duration->days,
            'amount' => $amount,
            'currency' => $currency,
            'payment_status' => 'pending',
            'payment_reference' => $txRef,
            'payment_method' => 'flutterwave',
            'status' => 'pending_payment',
        ]);

        $flwPublicKey = PaymentSetting::getPublicKey() ?: config('services.flutterwave.public_key', '');
        $flwMode = PaymentSetting::getMode();

        return response()->json([
            'success' => true,
            'message' => 'Ad request created successfully. Please complete payment.',
            'campaign' => [
                'id' => $campaign->id,
                'tx_ref' => $txRef,
                'amount' => (float) $amount,
                'currency' => $currency,
                'duration_name' => $duration->name,
                'duration_days' => $duration->days,
                'customer_name' => $campaign->advertiser_name,
                'customer_email' => $campaign->advertiser_email,
                'customer_phone' => $campaign->advertiser_phone,
            ],
            'payment' => [
                'public_key' => $flwPublicKey,
                'mode' => $flwMode,
                'is_test' => $flwMode === 'test',
            ],
        ]);
    }

    /**
     * Verify and confirm payment for an ad campaign.
     */
    public function verifyPayment(Request $request, $id)
    {
        $campaign = AdCampaign::findOrFail($id);

        $txRef = $request->input('tx_ref', $campaign->payment_reference);
        $transactionId = $request->input('transaction_id');
        $isSimulation = $request->boolean('is_simulation');

        // Mark campaign as paid and pending admin approval
        $campaign->update([
            'payment_status' => 'paid',
            'payment_reference' => $txRef ?: $campaign->payment_reference,
            'payment_method' => $isSimulation ? 'test_simulation' : 'flutterwave',
            'status' => 'pending_approval',
            'admin_notes' => $isSimulation ? 'Payment simulated in test mode.' : ($transactionId ? "Flutterwave TX: {$transactionId}" : null),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Payment received! Your advertisement request has been submitted to the admin for approval. You will be notified once live.',
            'campaign_id' => $campaign->id,
            'status' => $campaign->status,
        ]);
    }

    /**
     * Track clicks and redirect to target URL.
     */
    public function trackClick($id)
    {
        $campaign = AdCampaign::findOrFail($id);
        $campaign->increment('clicks_count');

        $targetUrl = $campaign->target_url ?: url('/');
        return redirect()->away($targetUrl);
    }
}
