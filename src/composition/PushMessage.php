<?php

namespace Envelope\composition;

final class PushMessage implements ChannelMessage
{
    public function __construct(
        public readonly string $title,
        public readonly string $body,
        public readonly array $data = []
    ) {}

    public function channel(): NotificationChannel
    {
        return NotificationChannel::PUSH;
    }
}
