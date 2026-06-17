<?php

namespace Envelope\operations\Metrics;

interface MetricsCollector
{
    public function increment(string $metric, array $tags = []): void;
}
