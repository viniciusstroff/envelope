<?php

namespace Envelope\channels\push;

final class PushConfig
{
    public function __construct(
        public readonly string $apiKey
    ) {}
}
