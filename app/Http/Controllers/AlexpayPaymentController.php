<?php

namespace App\Http\Controllers;

use App\PaymentSetting;
use App\Services\AlexpayService;
use App\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AlexpayPaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['handleWebhook']);
    }

    /**
     * Initialize Alexpay payment and redirect user to Alexpay checkout.
     */
    public function initiatePayment(Request $request, $subscriptionId)
    {
        $request->validate([
            'currency' => 'nullable|string|max:10',
        ]);

        $user = Auth::user();
        $subscription = Subscription::findOrFail($subscriptionId);

        $billingOwner = ($user->isTeamMember() && $user->getTeamOwner()) ? $user->getTeamOwner() : $user;
        $ownerRole = strtolower(trim((string) ($billingOwner->user_type ?? '')));
        if (
            !$user->isAdmin()
            && !empty($subscription->target_role)
            && in_array($ownerRole, Subscription::validRoles(), true)
            && $ownerRole !== $subscription->target_role
        ) {
            return redirect('/subscription')->with('error', "This subscription plan is reserved for {$subscription->display_role} accounts.");
        }

        $currency = $request->input('currency', 'GHS');

        // Build the redirect URL (where Alexpay sends the user back after payment)
        $redirectUrl = route('alexpay.callback', [
            'subscription' => $subscriptionId,
        ]);

        // Build the webhook URL for server-to-server notifications
        $webhookUrl = route('alexpay.webhook');

        $nameParts = explode(' ', $user->name ?? '', 2);
        $firstName = $nameParts[0] ?? $user->name ?? '';
        $lastName  = $user->lname ?? ($nameParts[1] ?? '');

        try {
            $result = AlexpayService::initPayment([
                'amount'              => $subscription->price,
                'currency'            => $currency,
                'country'             => 'GH',
                'narration'           => "Legals Forum - {$subscription->type} Subscription Plan",
                'method'              => 'mobilemoney',
                'email'               => $user->email,
                'customer_first_name' => $firstName,
                'customer_last_name'  => $lastName,
                'phone_number'        => $user->phone ?? '',
                'redirect_url'        => $redirectUrl,
                'webhook_url'         => $webhookUrl,
            ]);

            // Store the reference and subscription ID in session for callback verification
            session([
                'alexpay_payment_reference'  => $result['reference'] ?? '',
                'alexpay_payment_id'         => $result['payment_id'] ?? '',
                'alexpay_subscription_id'    => $subscriptionId,
            ]);

            // Redirect to Alexpay payment link
            if (!empty($result['payment_link'])) {
                return redirect()->away($result['payment_link']);
            }

            return back()->with('error', 'Unable to generate Alexpay payment link. Please try again.');

        } catch (\Exception $e) {
            Log::error('Alexpay payment initiation failed', [
                'user_id'         => $user->id,
                'subscription_id' => $subscriptionId,
                'error'           => $e->getMessage(),
            ]);

            return back()->with('error', 'Payment initialization failed: ' . $e->getMessage());
        }
    }

    /**
     * Handle the redirect callback from Alexpay after payment.
     * This is the user-facing redirect (not server webhook).
     */
    public function handleCallback(Request $request, $subscriptionId)
    {
        $reference = session('alexpay_payment_reference', $request->query('reference', ''));
        $storedSubId = session('alexpay_subscription_id');

        // Clear session data
        session()->forget(['alexpay_payment_reference', 'alexpay_payment_id', 'alexpay_subscription_id']);

        if (empty($reference)) {
            return redirect()->route('subscription.index')
                ->with('error', 'Payment reference not found. If you completed a payment, please contact support.');
        }

        // Verify payment with Alexpay API
        try {
            $isSuccessful = AlexpayService::verifyPayment($reference);

            if ($isSuccessful) {
                // Activate the subscription — reuse the existing process logic
                return redirect("/process/{$subscriptionId}");
            }

            // Payment was not successful
            $details = AlexpayService::getPaymentDetails($reference);
            $status = $details['status'] ?? 'unknown';

            Log::warning('Alexpay payment not successful on callback', [
                'reference'       => $reference,
                'subscription_id' => $subscriptionId,
                'status'          => $status,
            ]);

            return redirect()->route('subscription.index')
                ->with('error', "Payment was not completed (status: {$status}). Please try again or contact support if you were charged.");

        } catch (\Exception $e) {
            Log::error('Alexpay callback verification failed', [
                'reference' => $reference,
                'error'     => $e->getMessage(),
            ]);

            return redirect()->route('subscription.index')
                ->with('error', 'Unable to verify payment status. Please contact support with reference: ' . $reference);
        }
    }

    /**
     * Handle the server-to-server webhook from Alexpay.
     */
    public function handleWebhook(Request $request)
    {
        $payload = $request->all();

        Log::info('Alexpay webhook received', $payload);

        // Alexpay sends payment status updates via webhook
        $reference = $payload['reference'] ?? $payload['data']['reference'] ?? null;
        $status    = $payload['status'] ?? $payload['data']['status'] ?? null;

        if (!$reference) {
            return response()->json(['message' => 'No reference provided'], 400);
        }

        // Verify the payment independently with Alexpay API
        $isSuccessful = AlexpayService::verifyPayment($reference);

        if ($isSuccessful) {
            Log::info('Alexpay webhook: Payment verified as successful', ['reference' => $reference]);
            // The subscription activation is handled via the redirect callback
            // The webhook serves as a backup verification
        } else {
            Log::info('Alexpay webhook: Payment not yet successful', ['reference' => $reference, 'status' => $status]);
        }

        return response()->json(['message' => 'Webhook received'], 200);
    }
}
