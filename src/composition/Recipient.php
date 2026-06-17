<?php

namespace Envelope\composition;

use InvalidArgumentException;

final class Recipient
{
    public function __construct(
        public readonly string $name,
        public readonly string $address
    ) {
        if ($this->address === '') {
            throw new InvalidArgumentException('O endereço do destinatário não pode ser vazio.');
        }
    }

    public function assertValidForChannel(NotificationChannel $channel): void
    {
        match ($channel) {
            NotificationChannel::EMAIL => new EmailAddress($this->address),
            NotificationChannel::SMS, NotificationChannel::WHATSAPP => $this->assertPhoneNumber(),
            NotificationChannel::PUSH => $this->assertPushToken(),
        };
    }

    private function assertPhoneNumber(): void
    {
        if (!preg_match('/^\+?[1-9]\d{7,14}$/', $this->address)) {
            throw new InvalidArgumentException("Número de telefone inválido: {$this->address}");
        }
    }

    private function assertPushToken(): void
    {
        if (trim($this->address) === '') {
            throw new InvalidArgumentException('Token de push inválido.');
        }
    }
}
