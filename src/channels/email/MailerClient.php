<?php

namespace Envelope\channels\email;

interface MailerClient
{
    public function useSmtp(): void;

    public function setHost(string $host): void;

    public function enableSmtpAuth(): void;

    public function setUsername(string $username): void;

    public function setPassword(string $password): void;

    public function setEncryption(string $encryption): void;

    public function setPort(int $port): void;

    public function setFrom(string $address, string $name): void;

    public function addAddress(string $address, string $name = ''): void;

    public function addCc(string $address): void;

    public function addBcc(string $address): void;

    public function addAttachment(string $path, string $name): void;

    public function useHtml(bool $isHtml): void;

    public function setSubject(string $subject): void;

    public function setBody(string $body): void;

    public function send(): void;
}
