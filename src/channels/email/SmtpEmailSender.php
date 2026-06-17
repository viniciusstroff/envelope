<?php

namespace Envelope\channels\email;

use Envelope\composition\EmailAddress;
use Envelope\composition\Notification;
use Envelope\composition\NotificationChannel;
use Envelope\delivery\DeliveryAttempt;
use Envelope\delivery\DeliveryResult;

final class SmtpEmailSender implements EmailSender
{
    public function __construct(
        private EmailConfig $config,
        private ?MailerClient $mailer = null
    ) {}

    public function send(Notification $notification): DeliveryResult
    {
        $mail = $this->mailer ?? new PhpMailerClient();
        $emailMessage = $notification->emailMessage();

        try {
            $mail->useSmtp();
            $mail->setHost($this->config->host);
            $mail->enableSmtpAuth();
            $mail->setUsername($this->config->username);
            $mail->setPassword($this->config->password);
            $mail->setEncryption($this->config->encryption);
            $mail->setPort($this->config->port);

            $mail->setFrom(
                $this->config->fromAddress ?? $this->config->username,
                $this->config->fromName
            );

            foreach ($notification->recipients as $recipient) {
                $mail->addAddress((new EmailAddress($recipient->address))->value(), $recipient->name);
            }

            foreach ($emailMessage->cc as $cc) {
                $mail->addCc((new EmailAddress($cc))->value());
            }

            foreach ($emailMessage->bcc as $bcc) {
                $mail->addBcc((new EmailAddress($bcc))->value());
            }

            foreach ($emailMessage->attachments as $attachment) {
                $mail->addAttachment($attachment->path, $attachment->name());
            }

            $mail->useHtml($emailMessage->isHtml);
            $mail->setSubject($emailMessage->subject);
            $mail->setBody($emailMessage->body);

            $mail->send();

            return new DeliveryResult(array_map(
                static fn ($recipient) => new DeliveryAttempt(
                    channel: NotificationChannel::EMAIL,
                    recipient: $recipient->address,
                    success: true
                ),
                $notification->recipients
            ));
        } catch (\Exception $e) {
            return new DeliveryResult(array_map(
                static fn ($recipient) => new DeliveryAttempt(
                    channel: NotificationChannel::EMAIL,
                    recipient: $recipient->address,
                    success: false,
                    error: "Falha ao enviar e-mail: " . $e->getMessage()
                ),
                $notification->recipients
            ));
        }
    }
}
