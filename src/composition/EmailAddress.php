<?php
namespace Envelope\composition;

use InvalidArgumentException;

final class EmailAddress
{
    public function __construct(
        private string $address
    ) {
        if (!filter_var($address, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Endereço de e-mail inválido: {$address}");
        }
    }

    public function value(): string
    {
        return $this->address;
    }
}
