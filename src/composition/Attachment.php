<?php

namespace Envelope\composition;

final class Attachment
{
    public function __construct(
        public readonly string $path,
        public readonly ?string $name = null
    ) {}

    public function name(): string
    {
        return $this->name ?? basename($this->path);
    }
}
