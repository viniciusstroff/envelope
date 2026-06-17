<?php

use Envelope\channels\email\EmailConfig;
use Envelope\channels\email\MailerClient;
use Envelope\channels\email\SmtpEmailSender;
use Envelope\composition\Attachment;
use Envelope\composition\EmailMessage;
use Envelope\composition\Notification;
use Envelope\composition\Recipient;

it('returns a successful delivery result when the mail client sends the message', function () {
    $mailer = new class implements MailerClient {
        public array $addresses = [];
        public array $cc = [];
        public array $bcc = [];
        public array $attachments = [];
        public string $subject = '';
        public string $body = '';
        public bool $isHtml = false;

        public function useSmtp(): void {}
        public function setHost(string $host): void {}
        public function enableSmtpAuth(): void {}
        public function setUsername(string $username): void {}
        public function setPassword(string $password): void {}
        public function setEncryption(string $encryption): void {}
        public function setPort(int $port): void {}
        public function setFrom(string $address, string $name): void {}
        public function addAddress(string $address, string $name = ''): void { $this->addresses[] = [$address, $name]; }
        public function addCc(string $address): void { $this->cc[] = $address; }
        public function addBcc(string $address): void { $this->bcc[] = $address; }
        public function addAttachment(string $path, string $name): void { $this->attachments[] = [$path, $name]; }
        public function useHtml(bool $isHtml): void { $this->isHtml = $isHtml; }
        public function setSubject(string $subject): void { $this->subject = $subject; }
        public function setBody(string $body): void { $this->body = $body; }
        public function send(): void {}
    };

    $sender = new SmtpEmailSender(
        new EmailConfig('smtp.example.com', 587, 'user@example.com', 'secret'),
        $mailer
    );
    $notification = new Notification(
        subject: 'Legado',
        message: 'Mensagem legado',
        recipients: [new Recipient('Alice', 'alice@example.com')],
        emailPayload: new EmailMessage(
            subject: 'Assunto final',
            body: '<b>HTML</b>',
            cc: ['cc@example.com'],
            bcc: ['bcc@example.com'],
            attachments: [new Attachment('/tmp/file.txt', 'file.txt')],
            isHtml: true
        )
    );

    $result = $sender->send($notification);

    expect($result->isSuccessful())->toBeTrue()
        ->and($mailer->addresses)->toBe([['alice@example.com', 'Alice']])
        ->and($mailer->cc)->toBe(['cc@example.com'])
        ->and($mailer->bcc)->toBe(['bcc@example.com'])
        ->and($mailer->attachments)->toBe([['/tmp/file.txt', 'file.txt']])
        ->and($mailer->subject)->toBe('Assunto final')
        ->and($mailer->body)->toBe('<b>HTML</b>')
        ->and($mailer->isHtml)->toBeTrue();
});

it('returns a failed delivery result when the mail client throws an exception', function () {
    $mailer = new class implements MailerClient {
        public function useSmtp(): void {}
        public function setHost(string $host): void {}
        public function enableSmtpAuth(): void {}
        public function setUsername(string $username): void {}
        public function setPassword(string $password): void {}
        public function setEncryption(string $encryption): void {}
        public function setPort(int $port): void {}
        public function setFrom(string $address, string $name): void {}
        public function addAddress(string $address, string $name = ''): void {}
        public function addCc(string $address): void {}
        public function addBcc(string $address): void {}
        public function addAttachment(string $path, string $name): void {}
        public function useHtml(bool $isHtml): void {}
        public function setSubject(string $subject): void {}
        public function setBody(string $body): void {}
        public function send(): void { throw new RuntimeException('smtp down'); }
    };

    $sender = new SmtpEmailSender(
        new EmailConfig('smtp.example.com', 587, 'user@example.com', 'secret'),
        $mailer
    );
    $notification = new Notification(
        subject: 'Assunto',
        message: 'Mensagem',
        recipients: [new Recipient('Alice', 'alice@example.com')]
    );

    $result = $sender->send($notification);

    expect($result->isSuccessful())->toBeFalse()
        ->and($result->attempts)->toHaveCount(1)
        ->and($result->attempts[0]->error)->toContain('Falha ao enviar e-mail: smtp down');
});
