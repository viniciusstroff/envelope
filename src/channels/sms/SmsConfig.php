<?php

namespace Envelope\channels\sms;

final class SmsConfig
{
    public function __construct(
        public readonly string $accountSid,
        public readonly string $authToken,
        public readonly string $from
    ) {}
}
