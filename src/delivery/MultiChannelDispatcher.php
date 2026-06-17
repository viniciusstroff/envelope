<?php

namespace Envelope\delivery;

use Envelope\channels\email\EmailSender;
use Envelope\channels\whatsapp\WhatsappSender;
use Envelope\composition\Notification;
use Envelope\composition\NotificationChannel;

final class MultiChannelDispatcher implements NotificationSender
{
    public function __construct(
        private EmailSender $email,
        // private SmsSender $sms,
        private WhatsappSender $whatsapp,
        // private PushSender $push
    ) {}

    public function send(Notification $notification): DeliveryResult
    {
        $result = new DeliveryResult();

        foreach ($notification->channels as $channel) {
            $channelResult = match ($channel) {
                NotificationChannel::EMAIL => $this->email->send($notification),
                // 'sms' => $this->sms->send($notification),
                NotificationChannel::WHATSAPP => $this->whatsapp->send($notification),
                // 'push' => $this->push->send($notification),
                default => throw new \InvalidArgumentException("Canal ainda não suportado: {$channel->value}")
            };

            $result = $result->merge($channelResult);
        }

        return $result;
    }
}
