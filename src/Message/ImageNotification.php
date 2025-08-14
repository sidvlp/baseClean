<?php

declare(strict_types=1);

namespace App\Message;

use Symfony\Component\Uid\Uuid;

readonly class ImageNotification
{
    public function __construct(
        private Uuid $generalTaskId,
    ) {
    }

    public function getGeneralTaskId(): Uuid
    {
        return $this->generalTaskId;
    }
}
