<?php

namespace App\Mailer\Services;

class Transport
{
    public function sendMail(string $body, string $subject, string $recipient): void
    {
        $mailer = new \Laminas\Mail\Transport\Smtp();
        $options   = new \Laminas\Mail\Transport\SmtpOptions([
            'name' => 'localhost.smtp4dev',
            'host' => 'smtp4dev',
            'port' => 25,
        ]);
        $mailer->setOptions($options);

        $html = new \Laminas\Mime\Part($body);
        $html->type = \Laminas\Mime\Mime::TYPE_HTML;
        $html->charset = 'utf-8';
        $html->encoding = \Laminas\Mime\Mime::ENCODING_QUOTEDPRINTABLE;

        $body = new \Laminas\Mime\Message();
        $body->addPart($html);

        $message = new \Laminas\Mail\Message();
        $message->setBody($body);
        $message->setSubject($subject);
        $message->setEncoding('utf-8');
        $message->setSender('payment.test.admin@gmail.com');
        $message->setTo($recipient);

        $mailer->send($message);
    }
}