<?php

namespace App\Http\Controllers;

use App\AdminNotification;
use App\Complaint;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PlatformConcernController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Store a user-submitted platform concern and email administrators.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|string|max:100',
            'priority' => 'nullable|in:low,normal,urgent',
            'subject'  => 'required|string|min:3|max:160',
            'message'  => 'required|string|min:10|max:4000',
            'page_url' => 'nullable|string|max:500',
        ]);

        $user = auth()->user();
        $fullName = trim(($user->name ?? '') . ' ' . ($user->lname ?? '')) ?: $user->email;
        $priority = $validated['priority'] ?? 'normal';
        $reference = 'LF-' . strtoupper(substr(md5(uniqid((string) $user->id, true)), 0, 6));
        $submittedAt = now()->format('M d, Y \a\t g:i A T');
        $pageUrl = trim((string) ($validated['page_url'] ?? ''));

        $complaintId = null;
        try {
            $complaint = Complaint::create([
                'name'    => $fullName,
                'email'   => $user->email,
                'type'    => 'complaint',
                'subject' => $validated['subject'],
                'message' => $validated['message'],
            ]);
            $complaintId = $complaint->id;
        } catch (\Throwable $e) {
            logger()->warning('Could not create complaint record for platform concern: ' . $e->getMessage(), [
                'reference' => $reference,
                'user_id'   => $user->id ?? null,
            ]);
        }

        try {
            AdminNotification::create([
                'type' => 'user_concern',
                'data' => [
                    'complaint_id' => $complaintId,
                    'reference'    => $reference,
                    'user_id'      => $user->id,
                    'name'         => $fullName,
                    'email'        => $user->email,
                    'user_name'    => $fullName,
                    'user_email'   => $user->email,
                    'category'     => $validated['category'],
                    'priority'     => $priority,
                    'subject'      => $validated['subject'],
                    'message'      => $validated['message'],
                    'page_url'     => $pageUrl,
                ],
            ]);
        } catch (\Throwable $e) {
            logger()->warning('Could not record user concern notification: ' . $e->getMessage(), [
                'reference' => $reference,
                'user_id'   => $user->id ?? null,
            ]);
        }

        $adminEmails = User::getAdminEmails();
        if (empty($adminEmails)) {
            logger()->warning('No admin email address configured for platform concern report.', [
                'reference' => $reference,
                'user_id'   => $user->id ?? null,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Administrator email is not configured. Please contact support.',
            ], 500);
        }

        $emailSubject = '[' . strtoupper($priority) . '] Platform Concern (' . $reference . '): ' . $validated['subject'];

        try {
            Mail::send('emails.admin_user_concern', [
                'user'             => $user,
                'fullName'         => $fullName,
                'category'         => $validated['category'],
                'priority'         => $priority,
                'concernSubject'   => $validated['subject'],
                'concernMessage'   => $validated['message'],
                'pageUrl'          => $pageUrl,
                'reference'        => $reference,
                'submittedAt'      => $submittedAt,
                'notificationsUrl' => url('/admin/notifications'),
            ], function ($mail) use ($adminEmails, $emailSubject, $user, $fullName) {
                $mail->to($adminEmails);
                if (!empty($user->email) && filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
                    $mail->replyTo($user->email, $fullName);
                }
                $mail->subject($emailSubject);
            });
        } catch (\Throwable $e) {
            logger()->error('Failed to send platform concern email to admin: ' . $e->getMessage(), [
                'reference' => $reference,
                'user_id'   => $user->id ?? null,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'We could not deliver your report right now. Please try again shortly.',
            ], 500);
        }

        return response()->json([
            'success'   => true,
            'reference' => $reference,
            'message'   => 'Your concern has been sent to our administrators. Thank you for helping us improve Legals Forum.',
        ]);
    }
}
