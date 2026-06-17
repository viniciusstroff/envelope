<?php

namespace Envelope\bootstrap;

use Envelope\channels\email\EmailConfig;
use Envelope\channels\email\SmtpEmailSender;
use Envelope\channels\whatsapp\MetaWhatsappSender;
use Envelope\channels\whatsapp\WhatsappConfig;
use Envelope\delivery\MultiChannelDispatcher;
use Envelope\delivery\NotificationSender;

final class NotificationProviderFactory
{
    public static function create(array $config): NotificationSender
    {
        $emailConfig = $config['email'] ?? [];
        $whatsappConfig = $config['whatsapp'] ?? [];

        $email = new SmtpEmailSender(new EmailConfig(
            host: $emailConfig['host'],
            port: $emailConfig['port'],
            username: $emailConfig['username'],
            password: $emailConfig['password'],
            encryption: $emailConfig['encryption'] ?? 'tls',
            fromName: $emailConfig['from_name'] ?? 'System',
            fromAddress: $emailConfig['from_address'] ?? null
        ));
        // $sms = new TwilioSmsSender(new SmsConfig(...$config['sms']));
        $whatsapp = new MetaWhatsappSender(new WhatsappConfig(
            apiToken: $whatsappConfig['api_token'],
            phoneNumberId: $whatsappConfig['phone_number_id'],
            fromNumber: $whatsappConfig['from_number']
        ));
        // $push = new FirebasePushSender(new PushConfig(...$config['push']));

        return new MultiChannelDispatcher(
            $email,
            // $sms,
            $whatsapp,
            // $push
        );
    }
}
