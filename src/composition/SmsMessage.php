<?php

namespace Envelope\composition;

final class SmsMessage implements ChannelMessage
{
    public function __construct(
        public readonly string $message
    ) {}

    public function channel(): NotificationChannel
    {
        return NotificationChannel::SMS;
    }
}
