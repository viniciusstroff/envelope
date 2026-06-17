<?php

namespace Envelope\channels\whatsapp;

use Envelope\composition\Notification;
use Envelope\composition\NotificationChannel;
use Envelope\delivery\DeliveryAttempt;
use Envelope\delivery\DeliveryResult;

final class MetaWhatsappSender implements WhatsappSender
{
    private const GRAPH_URL = 'https://graph.facebook.com/v19.0/';

    public function __construct(
        private WhatsappConfig $config,
        private ?WhatsappTransport $transport = null
    ) {}

    public function send(Notification $notification): DeliveryResult
    {
        $attempts = [];
        $message = $notification->whatsappMessage();

        foreach ($notification->recipients as $recipient) {
            try {
                $this->sendMessage($recipient->address, $message->message);
                $attempts[] = new DeliveryAttempt(
                    channel: NotificationChannel::WHATSAPP,
                    recipient: $recipient->address,
                    success: true
                );
            } catch (\RuntimeException $e) {
                $attempts[] = new DeliveryAttempt(
                    channel: NotificationChannel::WHATSAPP,
                    recipient: $recipient->address,
                    success: false,
                    error: $e->getMessage()
                );
            }
        }

        return new DeliveryResult($attempts);
    }

    private function sendMessage(string $to, string $message): void
    {
        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $to,
            'type' => 'text',
            'text' => ['body' => $message],
        ];

        $url = self::GRAPH_URL . $this->config->phoneNumberId . '/messages';

        $transport = $this->transport ?? new CurlWhatsappTransport();
        $response = $transport->post($url, $this->config->apiToken, $payload);

        if ($response['status'] >= 400) {
            throw new \RuntimeException("Erro ao enviar mensagem WhatsApp: {$response['body']}");
        }
    }
}
