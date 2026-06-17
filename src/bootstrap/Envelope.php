<?php

namespace Envelope\bootstrap;

use Envelope\delivery\NotificationSender;

final class Envelope
{
    public static function make(array $config): NotificationSender
    {
        return NotificationProviderFactory::create($config);
    }
}
