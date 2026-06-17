<?php

namespace Envelope\operations\Idempotency;

interface IdempotencyStore
{
    public function has(string $key): bool;

    public function store(string $key): void;
}
