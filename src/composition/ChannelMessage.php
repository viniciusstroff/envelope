<?php

namespace Envelope\composition;

interface ChannelMessage
{
    public function channel(): NotificationChannel;
}
