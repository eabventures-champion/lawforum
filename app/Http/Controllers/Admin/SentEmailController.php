<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\SentEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SentEmailController extends Controller
{
    /**
     * List all sent emails with search, source filter, date range, and KPIs.
     */
    public function index(Request $request)
    {
        SentEmail::ensureTableExists();

        $source = $request->input('source', 'all');
        $search = trim((string) $request->input('search', ''));
        $dateFrom = trim((string) $request->input('date_from', ''));
        $dateTo = trim((string) $request->input('date_to', ''));

        $query = SentEmail::with(['campaign', 'sender'])
            ->orderByDesc('sent_at')
            ->orderByDesc('id');

        if (in_array($source, [
            SentEmail::SOURCE_BULK_CAMPAIGN,
            SentEmail::SOURCE_TEST_EMAIL,
            SentEmail::SOURCE_SYSTEM,
        ], true)) {
            $query->where('source', $source);
        }

        if ($dateFrom !== '') {
            $query->whereDate('sent_at', '>=', $dateFrom);
        }

        if ($dateTo !== '') {
            $query->whereDate('sent_at', '<=', $dateTo);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('to_email', 'like', "%{$search}%")
                    ->orWhere('to_name', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('body_text', 'like', "%{$search}%");
            });
        }

        $sentEmails = $query->paginate(25)->withQueryString();

        $totalSent = SentEmail::count();
        $sentToday = SentEmail::whereDate('sent_at', today())->count();
        $bulkCount = SentEmail::where('source', SentEmail::SOURCE_BULK_CAMPAIGN)->count();
        $testCount = SentEmail::where('source', SentEmail::SOURCE_TEST_EMAIL)->count();
        $systemCount = SentEmail::where('source', SentEmail::SOURCE_SYSTEM)->count();

        return view('admin.sent_emails.index', compact(
            'sentEmails',
            'source',
            'search',
            'dateFrom',
            'dateTo',
            'totalSent',
            'sentToday',
            'bulkCount',
            'testCount',
            'systemCount'
        ));
    }

    /**
     * AJAX JSON endpoint returning full rendered HTML/text content and metadata for a sent email.
     */
    public function show($id)
    {
        SentEmail::ensureTableExists();
        $sent = SentEmail::with(['campaign', 'sender'])->findOrFail($id);

        $firstToEmail = trim(explode(',', (string) $sent->to_email)[0] ?? '');
        $composeToUrl = $firstToEmail !== '' && Str::contains($firstToEmail, '@')
            ? route('admin.bulk-emails.create', ['audience_type' => 'custom', 'email' => $firstToEmail])
            : route('admin.bulk-emails.create', ['audience_type' => 'custom']);

        return response()->json([
            'id' => $sent->id,
            'from_email' => $sent->from_email ?: config('mail.from.address'),
            'from_name' => $sent->from_name ?: config('mail.from.name', 'Legals Forum'),
            'to_email' => $sent->to_email,
            'to_name' => $sent->to_name,
            'cc' => $sent->cc,
            'bcc' => $sent->bcc,
            'subject' => $sent->subject ?: '(No Subject)',
            'body_html' => $sent->body_html,
            'body_text' => $sent->body_text,
            'source' => $sent->source,
            'source_label' => $sent->sourceLabel(),
            'campaign_id' => $sent->campaign_id,
            'campaign_url' => $sent->campaign_id ? route('admin.bulk-emails.show', $sent->campaign_id) : null,
            'compose_to_url' => $composeToUrl,
            'sender_name' => $sent->sender ? trim(($sent->sender->name ?? '') . ' ' . ($sent->sender->lname ?? '')) : null,
            'sent_at_formatted' => $sent->sent_at ? $sent->sent_at->format('M d, Y h:i:s A') : ($sent->created_at ? $sent->created_at->format('M d, Y h:i:s A') : 'N/A'),
            'sent_at_relative' => $sent->sent_at ? $sent->sent_at->diffForHumans() : '',
            'has_attachments' => (bool) $sent->has_attachments,
            'attachment_count' => (int) $sent->attachment_count,
        ]);
    }

    /**
     * Delete a sent email log entry.
     */
    public function destroy($id)
    {
        SentEmail::ensureTableExists();
        $sent = SentEmail::findOrFail($id);
        $sent->delete();

        return redirect()
            ->route('admin.sent-emails.index')
            ->with('success', 'Sent email record deleted.');
    }
}
