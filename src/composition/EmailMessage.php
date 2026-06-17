<?php

namespace Envelope\composition;

final class EmailMessage implements ChannelMessage
{
    /**
     * @param string[] $cc
     * @param string[] $bcc
     * @param Attachment[]   $attachments
     */
    public function __construct(
        public readonly string $subject,
        public readonly string $body,
        public readonly array $cc = [],
        public readonly array $bcc = [],
        public readonly array $attachments = [],
        public readonly bool $isHtml = true,
    ) {}

    public function channel(): NotificationChannel
    {
        return NotificationChannel::EMAIL;
    }
}
