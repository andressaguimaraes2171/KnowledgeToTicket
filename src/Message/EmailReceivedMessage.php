<?php

declare(strict_types=1);

namespace App\Message;

final readonly class EmailReceivedMessage
{
    public function __construct(
        public string $emailId,
    ) {}
}
