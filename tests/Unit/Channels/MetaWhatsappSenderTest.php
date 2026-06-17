<?php

use Envelope\channels\whatsapp\MetaWhatsappSender;
use Envelope\channels\whatsapp\WhatsappConfig;
use Envelope\channels\whatsapp\WhatsappTransport;
use Envelope\composition\Notification;
use Envelope\composition\NotificationChannel;
use Envelope\composition\Recipient;
use Envelope\composition\WhatsappMessage;

it('returns successful attempts when the transport accepts every whatsapp message', function () {
    $transport = new class implements WhatsappTransport {
        public array $requests = [];

        public function post(string $url, string $token, array $payload): array
        {
            $this->requests[] = [$url, $token, $payload];

            return ['status' => 200, 'body' => '{"ok":true}'];
        }
    };

    $sender = new MetaWhatsappSender(
        new WhatsappConfig('token', '123', '+5511999999999'),
        $transport
    );
    $notification = new Notification(
        subject: 'Assunto',
        message: 'Mensagem legado',
        recipients: [
            new Recipient('Bob', '+5511999999999'),
            new Recipient('Carol', '+5511888888888'),
        ],
        channels: [NotificationChannel::WHATSAPP],
        whatsappPayload: new WhatsappMessage('Mensagem final')
    );

    $result = $sender->send($notification);

    expect($result->isSuccessful())->toBeTrue()
        ->and($result->attempts)->toHaveCount(2)
        ->and($transport->requests)->toHaveCount(2)
        ->and($transport->requests[0][2]['text']['body'])->toBe('Mensagem final');
});

it('returns partial failure information when one recipient fails', function () {
    $transport = new class implements WhatsappTransport {
        public function post(string $url, string $token, array $payload): array
        {
            if ($payload['to'] === '+5511888888888') {
                return ['status' => 500, 'body' => 'provider error'];
            }

            return ['status' => 200, 'body' => '{"ok":true}'];
        }
    };

    $sender = new MetaWhatsappSender(
        new WhatsappConfig('token', '123', '+5511999999999'),
        $transport
    );
    $notification = new Notification(
        subject: 'Assunto',
        message: 'Mensagem',
        recipients: [
            new Recipient('Bob', '+5511999999999'),
            new Recipient('Carol', '+5511888888888'),
        ],
        channels: [NotificationChannel::WHATSAPP]
    );

    $result = $sender->send($notification);

    expect($result->isSuccessful())->toBeFalse()
        ->and($result->attempts)->toHaveCount(2)
        ->and($result->attempts[0]->success)->toBeTrue()
        ->and($result->attempts[1]->success)->toBeFalse()
        ->and($result->attempts[1]->error)->toContain('Erro ao enviar mensagem WhatsApp: provider error');
});
