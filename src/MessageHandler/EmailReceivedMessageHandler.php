<?php

declare(strict_types=1);

namespace App\MessageHandler;

use App\Message\EmailReceivedMessage;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class EmailReceivedMessageHandler
{
    public function __invoke(EmailReceivedMessage $message): void
    {
        dump('Processing email: ' . $message->emailId);
    }
}
