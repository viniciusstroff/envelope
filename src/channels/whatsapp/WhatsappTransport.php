<?php

namespace Envelope\channels\whatsapp;

interface WhatsappTransport
{
    /**
     * @return array{status:int,body:string}
     */
    public function post(string $url, string $token, array $payload): array;
}
