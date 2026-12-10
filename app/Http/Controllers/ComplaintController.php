<?php

namespace App\Http\Controllers;

use App\Complaint;
use App\AdminNotification;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ComplaintController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'type' => 'required|in:complaint,suggestion',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:5',
        ], [
            'email.required' => 'The sender\'s email address is compulsory so our administration team can review and reply to your feedback.',
            'email.email' => 'Please enter a valid email address.',
            'subject.required' => 'Please provide a subject for your submission.',
            'message.required' => 'Please enter your message details.',
        ]);

        $complaint = Complaint::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'type' => $request->input('type'),
            'subject' => $request->input('subject'),
            'message' => $request->input('message'),
        ]);

        AdminNotification::create([
            'type' => 'complaint',
            'data' => [
                'complaint_id' => $complaint->id,
                'name' => $complaint->name,
                'email' => $complaint->email,
                'type' => $complaint->type,
                'subject' => $complaint->subject,
                'message' => $complaint->message,
            ]
        ]);

        $this->notifyAdminsOfFeedback($complaint);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Your feedback has been submitted successfully!'
            ]);
        }

        return redirect()->back()->with('complaint_success', 'Your feedback has been submitted successfully! The administration team will review and reply to you via email shortly.');
    }

    /**
     * Send an email notification to administrators when feedback is submitted.
     */
    protected function notifyAdminsOfFeedback(Complaint $complaint): void
    {
        $adminEmails = User::getAdminEmails();
        if (empty($adminEmails)) {
            logger()->warning('No admin email address configured for feedback notification.', [
                'complaint_id' => $complaint->id,
            ]);
            return;
        }

        $typeLabel = ucfirst(strtolower((string) $complaint->type));
        $submitterName = trim((string) ($complaint->name ?? '')) ?: 'Guest Submitter';
        $emailSubject = '[' . strtoupper($typeLabel) . '] ' . $complaint->subject . ' — ' . config('app.name', 'Legals Forum');
        $submittedAt = ($complaint->created_at ?? now())->format('M d, Y \a\t g:i A T');

        try {
            Mail::send('emails.admin_feedback_submitted', [
                'complaint' => $complaint,
                'submitterName' => $submitterName,
                'typeLabel' => $typeLabel,
                'submittedAt' => $submittedAt,
                'notificationsUrl' => url('/admin/notifications?filter=unread'),
            ], function ($mail) use ($adminEmails, $emailSubject, $complaint, $submitterName) {
                $mail->to($adminEmails);
                if (!empty($complaint->email) && filter_var($complaint->email, FILTER_VALIDATE_EMAIL)) {
                    $mail->replyTo($complaint->email, $submitterName);
                }
                $mail->subject($emailSubject);
            });
        } catch (\Throwable $e) {
            logger()->error('Failed to send feedback notification email to admin: ' . $e->getMessage(), [
                'complaint_id' => $complaint->id,
            ]);
        }
    }
}
