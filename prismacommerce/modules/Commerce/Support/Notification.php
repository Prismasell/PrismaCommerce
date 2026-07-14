<?php

namespace Modules\Commerce\Support;

/**
 * A channel-agnostic notification. `type` is a stable key (e.g. order.placed);
 * `recipient` identifies the target (customer id / email / name); `channels` are
 * the channel keys to send through (empty = the default channel). Built by the
 * notification module's builders and delivered through registered channels.
 */
final readonly class Notification
{
    /**
     * @param  array<string, mixed>  $recipient
     * @param  array<string, mixed>  $data
     * @param  array<int, string>  $channels
     */
    public function __construct(
        public string $type,
        public array $recipient = [],
        public array $data = [],
        public array $channels = [],
        public ?string $subject = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'type' => $this->type,
            'recipient' => $this->recipient,
            'data' => $this->data,
            'channels' => $this->channels,
            'subject' => $this->subject,
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromArray(array $payload): self
    {
        return new self(
            type: (string) ($payload['type'] ?? ''),
            recipient: (array) ($payload['recipient'] ?? []),
            data: (array) ($payload['data'] ?? []),
            channels: array_values((array) ($payload['channels'] ?? [])),
            subject: isset($payload['subject']) ? (string) $payload['subject'] : null,
        );
    }
}
