<?php

namespace Envelope\composition;

use InvalidArgumentException;

final class Notification
{
    /** @var NotificationChannel[] */
    public readonly array $channels;

    public function __construct(
        public readonly string $subject,
        public readonly string $message,
        /** @var Recipient[] */
        public readonly array $recipients,
        array $channels = [NotificationChannel::EMAIL],
        public readonly ?EmailMessage $emailPayload = null,
        public readonly ?WhatsappMessage $whatsappPayload = null,
        public readonly ?SmsMessage $smsPayload = null,
        public readonly ?PushMessage $pushPayload = null,
    ) {
        $this->channels = array_map(
            static fn (NotificationChannel|string $channel): NotificationChannel => $channel instanceof NotificationChannel
                ? $channel
                : NotificationChannel::from($channel),
            $channels
        );

        if ($this->channels === []) {
            throw new InvalidArgumentException('A notificação deve ter ao menos um canal.');
        }

        foreach ($this->channels as $channel) {
            $this->validateRecipientsForChannel($channel);
            $this->validatePayloadForChannel($channel);
        }
    }

    public function emailMessage(): EmailMessage
    {
        return $this->emailPayload ?? new EmailMessage(
            subject: $this->subject,
            body: $this->message
        );
    }

    public function whatsappMessage(): WhatsappMessage
    {
        return $this->whatsappPayload ?? new WhatsappMessage(
            message: $this->message
        );
    }

    public function smsMessage(): SmsMessage
    {
        return $this->smsPayload ?? new SmsMessage(
            message: $this->message
        );
    }

    public function pushMessage(): PushMessage
    {
        return $this->pushPayload ?? new PushMessage(
            title: $this->subject,
            body: $this->message
        );
    }

    private function validateRecipientsForChannel(NotificationChannel $channel): void
    {
        foreach ($this->recipients as $recipient) {
            if (!$recipient instanceof Recipient) {
                throw new InvalidArgumentException('Todos os destinatários devem ser instâncias de Recipient.');
            }

            $recipient->assertValidForChannel($channel);
        }
    }

    private function validatePayloadForChannel(NotificationChannel $channel): void
    {
        if (
            $channel === NotificationChannel::PUSH
            && $this->pushPayload === null
            && ($this->subject === '' || $this->message === '')
        ) {
            throw new InvalidArgumentException('O canal push exige título e mensagem.');
        }
    }
}
