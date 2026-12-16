<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SentEmail extends Model
{
    public const SOURCE_BULK_CAMPAIGN = 'bulk_campaign';
    public const SOURCE_TEST_EMAIL = 'test_email';
    public const SOURCE_SYSTEM = 'system';

    protected $fillable = [
        'from_email',
        'from_name',
        'to_email',
        'to_name',
        'cc',
        'bcc',
        'subject',
        'body_html',
        'body_text',
        'source',
        'campaign_id',
        'sent_by',
        'has_attachments',
        'attachment_count',
        'sent_at',
    ];

    protected $casts = [
        'has_attachments' => 'boolean',
        'sent_at' => 'datetime',
    ];

    public function campaign()
    {
        return $this->belongsTo(BulkEmailCampaign::class, 'campaign_id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sent_by');
    }

    public function sourceLabel(): string
    {
        return match ($this->source) {
            self::SOURCE_BULK_CAMPAIGN => $this->campaign_id ? 'Bulk Campaign #' . $this->campaign_id : 'Bulk Campaign',
            self::SOURCE_TEST_EMAIL => 'Test Email',
            default => 'System',
        };
    }

    /**
     * Auto-create the sent_emails table on demand if migrations haven't been run yet.
     */
    public static function ensureTableExists(): bool
    {
        static $checked = false;
        if ($checked) {
            return true;
        }

        try {
            if (!Schema::hasTable('sent_emails')) {
                Schema::create('sent_emails', function (Blueprint $table) {
                    $table->bigIncrements('id');
                    $table->string('from_email', 255)->nullable();
                    $table->string('from_name', 255)->nullable();
                    $table->string('to_email', 255)->index();
                    $table->string('to_name', 255)->nullable();
                    $table->text('cc')->nullable();
                    $table->text('bcc')->nullable();
                    $table->string('subject', 500)->nullable()->index();
                    $table->longText('body_html')->nullable();
                    $table->longText('body_text')->nullable();
                    $table->string('source', 50)->default('system')->index();
                    $table->unsignedBigInteger('campaign_id')->nullable()->index();
                    $table->unsignedBigInteger('sent_by')->nullable()->index();
                    $table->boolean('has_attachments')->default(false);
                    $table->unsignedSmallInteger('attachment_count')->default(0);
                    $table->timestamp('sent_at')->nullable()->index();
                    $table->timestamps();
                });
            }
            $checked = true;
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }
}
