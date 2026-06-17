<?php

namespace Envelope\delivery;

final class DeliveryResult
{
    /**
     * @param DeliveryAttempt[] $attempts
     */
    public function __construct(
        public readonly array $attempts = []
    ) {}

    public function merge(self $other): self
    {
        return new self([...$this->attempts, ...$other->attempts]);
    }

    public function isSuccessful(): bool
    {
        foreach ($this->attempts as $attempt) {
            if (!$attempt->success) {
                return false;
            }
        }

        return true;
    }
}
