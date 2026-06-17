<?php

namespace Envelope\channels\email;

final class EmailConfig
{
    public function __construct(
        public readonly string $host,
        public readonly int $port,
        public readonly string $username,
        public readonly string $password,
        public readonly string $encryption = 'tls',
        public readonly string $fromName = 'System',
        public readonly ?string $fromAddress = null
    ) {}
}
