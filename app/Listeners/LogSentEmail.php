<?php

namespace App\Listeners;

use App\BulkEmailCampaign;
use App\SentEmail;
use App\Services\BulkEmailService;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Support\Str;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Part\DataPart;

class LogSentEmail
{
    /**
     * Log every outgoing email so admins can inspect sent messages and their rendered content.
     */
    public function handle(MessageSent $event): void
    {
        try {
            if (!SentEmail::ensureTableExists()) {
                return;
            }

            $message = $event->message;
            if (!$message instanceof Email) {
                return;
            }

            $fromAddresses = $message->getFrom();
            $firstFrom = $fromAddresses[0] ?? null;
            $fromEmail = $firstFrom ? trim((string) $firstFrom->getAddress()) : null;
            $fromName = $firstFrom ? trim((string) $firstFrom->getName()) : null;

            $toList = $message->getTo();
            $toEmails = [];
            $toNames = [];
            foreach ($toList as $addr) {
                $e = trim((string) $addr->getAddress());
                $n = trim((string) $addr->getName());
                if ($e !== '') {
                    $toEmails[] = $e;
                }
                if ($n !== '') {
                    $toNames[] = $n;
                }
            }

            $toEmail = !empty($toEmails) ? Str::limit(implode(', ', $toEmails), 255, '') : '(unknown)';
            $toName = !empty($toNames) ? Str::limit(implode(', ', $toNames), 255, '') : null;

            $cc = $this->formatAddressList($message->getCc());
            $bcc = $this->formatAddressList($message->getBcc());

            $subject = trim((string) $message->getSubject());
            $rawHtml = $message->getHtmlBody();
            $bodyHtml = is_string($rawHtml) ? $rawHtml : null;

            $rawText = $message->getTextBody();
            $bodyText = is_string($rawText) ? $rawText : null;

            $attachments = $message->getAttachments();
            if ($bodyHtml !== null && $bodyHtml !== '' && !empty($attachments)) {
                $bodyHtml = $this->resolveCidImagesForArchive($bodyHtml, $attachments);
            }

            $nonInlineCount = 0;
            foreach ($attachments as $part) {
                if (!$part instanceof DataPart) {
                    continue;
                }
                $disposition = method_exists($part, 'getDisposition') ? strtolower((string) $part->getDisposition()) : '';
                $isInline = $disposition === 'inline' || $part->hasContentId();
                if (!$isInline) {
                    $nonInlineCount++;
                }
            }

            $source = BulkEmailService::$activeMailSource;
            $campaignId = BulkEmailService::$activeCampaignId;
            if (!$source) {
                $source = Str::startsWith($subject, '[TEST]')
                    ? SentEmail::SOURCE_TEST_EMAIL
                    : SentEmail::SOURCE_SYSTEM;
            }

            $sentBy = null;
            try {
                $sentBy = auth()->id();
            } catch (\Throwable $e) {
                $sentBy = null;
            }

            SentEmail::create([
                'from_email' => $fromEmail !== '' ? Str::limit($fromEmail, 255, '') : null,
                'from_name' => $fromName !== '' ? Str::limit($fromName, 255, '') : null,
                'to_email' => $toEmail,
                'to_name' => $toName !== '' ? $toName : null,
                'cc' => $cc,
                'bcc' => $bcc,
                'subject' => $subject !== '' ? Str::limit($subject, 500, '') : '(No Subject)',
                'body_html' => $bodyHtml,
                'body_text' => $bodyText,
                'source' => $source,
                'campaign_id' => $campaignId,
                'sent_by' => $sentBy,
                'has_attachments' => $nonInlineCount > 0,
                'attachment_count' => $nonInlineCount,
                'sent_at' => now(),
            ]);
        } catch (\Throwable $e) {
            // Never disrupt actual mail delivery if logging fails
        }
    }

    /**
     * @param  array<int, \Symfony\Component\Mime\Address>  $addresses
     */
    protected function formatAddressList(array $addresses): ?string
    {
        if (empty($addresses)) {
            return null;
        }
        $formatted = [];
        foreach ($addresses as $addr) {
            $e = trim((string) $addr->getAddress());
            $n = trim((string) $addr->getName());
            if ($e === '') {
                continue;
            }
            $formatted[] = $n !== '' ? "{$n} <{$e}>" : $e;
        }
        return !empty($formatted) ? implode(', ', $formatted) : null;
    }

    /**
     * Rewrite cid:... src references so embedded images render inside the Sent Emails admin viewer.
     *
     * @param  array<int, DataPart>  $attachments
     */
    protected function resolveCidImagesForArchive(string $html, array $attachments): string
    {
        $cidMap = [];

        foreach ($attachments as $part) {
            if (!$part instanceof DataPart) {
                continue;
            }

            $mediaType = strtolower((string) $part->getMediaType());
            $subtype = strtolower((string) $part->getMediaSubtype());
            if ($mediaType !== 'image') {
                continue;
            }

            $keys = [];
            if ($part->hasContentId()) {
                $cid = trim((string) $part->getContentId(), '<>');
                if ($cid !== '') {
                    $keys[] = $cid;
                }
            }
            foreach ([$part->getName(), $part->getFilename()] as $candName) {
                $candName = trim((string) $candName);
                if ($candName !== '') {
                    $keys[] = $candName;
                }
            }
            $keys = array_unique($keys);
            if (empty($keys)) {
                continue;
            }

            $filename = basename((string) ($part->getFilename() ?: $part->getName() ?: ''));
            $rawBody = $part->getBody();
            $byteLength = is_string($rawBody) ? strlen($rawBody) : 0;

            $resolvedUrl = null;
            if ($byteLength > 0 && $byteLength <= 150 * 1024) {
                $mime = $mediaType . '/' . ($subtype ?: 'png');
                $resolvedUrl = 'data:' . $mime . ';base64,' . base64_encode($rawBody);
            } elseif ($filename !== '' && is_file(public_path(BulkEmailCampaign::UPLOAD_DIR . '/' . $filename))) {
                $resolvedUrl = asset(BulkEmailCampaign::UPLOAD_DIR . '/' . $filename);
            } elseif ($filename === 'gavel-logo.png') {
                $resolvedUrl = asset('images/gavel-logo.png');
            }

            if ($resolvedUrl !== null) {
                foreach ($keys as $k) {
                    $cidMap[$k] = $resolvedUrl;
                }
            }
        }

        if (empty($cidMap)) {
            return $html;
        }

        return preg_replace_callback(
            '/(<img\b[^>]*\bsrc=["\'])cid:([^"\']+)(["\'])/i',
            function ($matches) use ($cidMap) {
                $cidKey = trim($matches[2], '<>');
                if (isset($cidMap[$cidKey])) {
                    return $matches[1] . $cidMap[$cidKey] . $matches[3];
                }
                return $matches[0];
            },
            $html
        );
    }
}
