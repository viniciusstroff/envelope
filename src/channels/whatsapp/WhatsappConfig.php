<?php

namespace Envelope\channels\whatsapp;

final class WhatsappConfig
{
    public function __construct(
        public readonly string $apiToken,
        public readonly string $phoneNumberId,
        public readonly string $fromNumber
    ) {}
}
