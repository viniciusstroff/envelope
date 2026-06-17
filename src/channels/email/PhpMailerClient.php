<?php

namespace Envelope\channels\email;

use PHPMailer\PHPMailer\PHPMailer;

final class PhpMailerClient implements MailerClient
{
    public function __construct(
        private PHPMailer $mailer = new PHPMailer(true)
    ) {}

    public function useSmtp(): void
    {
        $this->mailer->isSMTP();
    }

    public function setHost(string $host): void
    {
        $this->mailer->Host = $host;
    }

    public function enableSmtpAuth(): void
    {
        $this->mailer->SMTPAuth = true;
    }

    public function setUsername(string $username): void
    {
        $this->mailer->Username = $username;
    }

    public function setPassword(string $password): void
    {
        $this->mailer->Password = $password;
    }

    public function setEncryption(string $encryption): void
    {
        $this->mailer->SMTPSecure = $encryption;
    }

    public function setPort(int $port): void
    {
        $this->mailer->Port = $port;
    }

    public function setFrom(string $address, string $name): void
    {
        $this->mailer->setFrom($address, $name);
    }

    public function addAddress(string $address, string $name = ''): void
    {
        $this->mailer->addAddress($address, $name);
    }

    public function addCc(string $address): void
    {
        $this->mailer->addCC($address);
    }

    public function addBcc(string $address): void
    {
        $this->mailer->addBCC($address);
    }

    public function addAttachment(string $path, string $name): void
    {
        $this->mailer->addAttachment($path, $name);
    }

    public function useHtml(bool $isHtml): void
    {
        $this->mailer->isHTML($isHtml);
    }

    public function setSubject(string $subject): void
    {
        $this->mailer->Subject = $subject;
    }

    public function setBody(string $body): void
    {
        $this->mailer->Body = $body;
    }

    public function send(): void
    {
        $this->mailer->send();
    }
}
