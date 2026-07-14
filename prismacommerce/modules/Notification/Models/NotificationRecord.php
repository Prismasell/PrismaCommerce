<?php

namespace Modules\Notification\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Commerce\Concerns\HasPublicId;

/**
 * A stored, sent notification (the database channel's backing record and the
 * notification audit log).
 *
 * @property array<string, mixed> $recipient
 * @property array<string, mixed> $data
 */
class NotificationRecord extends Model
{
    use HasPublicId;

    protected $table = 'notifications';

    protected $fillable = [
        'public_id',
        'type',
        'channel',
        'recipient',
        'data',
        'subject',
        'status',
        'sent_at',
    ];

    protected $casts = [
        'recipient' => 'array',
        'data' => 'array',
        'sent_at' => 'datetime',
    ];

    public function publicIdPrefix(): string
    {
        return 'ntf';
    }
}
