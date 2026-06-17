<?php

namespace Envelope\operations\Audit;

interface AuditTrail
{
    public function record(string $event, array $payload = []): void;
}
