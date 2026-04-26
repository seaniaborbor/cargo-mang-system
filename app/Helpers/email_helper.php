<?php

use App\Config\EmailConfig;

function sendEmail($to, $subject, $message, $isHtml = true)
{
    return EmailConfig::send($to, $subject, $message, $isHtml);
}