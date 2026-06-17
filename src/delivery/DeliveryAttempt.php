<?php

namespace Envelope\delivery;

use Envelope\composition\NotificationChannel;

final class DeliveryAttempt
{
    public function __construct(
        public readonly NotificationChannel $channel,
        public readonly string $recipient,
        public readonly bool $success,
        public readonly ?string $error = null
    ) {}
}
