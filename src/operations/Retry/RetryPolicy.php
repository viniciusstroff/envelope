<?php

namespace Envelope\operations\Retry;

interface RetryPolicy
{
    public function shouldRetry(int $attempt, ?\Throwable $error = null): bool;
}
