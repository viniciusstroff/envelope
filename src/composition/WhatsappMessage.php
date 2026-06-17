<?php

namespace Envelope\composition;

final class WhatsappMessage implements ChannelMessage
{
    public function __construct(
        public readonly string $message
    ) {}

    public function channel(): NotificationChannel
    {
        return NotificationChannel::WHATSAPP;
    }
}
