<?php

declare(strict_types=1);

namespace App\DTO;

use App\Entity\CleaningRota;
use App\Entity\FlatMate;
use App\Entity\GeneralTask;
use App\Entity\Task;

class TaskDTO
{
    public ?Task $task = null;

    public function __construct(
        public GeneralTask $generalTask = new GeneralTask('', ''),
        public ?FlatMate $flatMate = null,
        public CleaningRota $cleaningRota = new CleaningRota(new \DateTimeImmutable('now'), new \DateTimeImmutable('tomorrow')),
    ) {
    }
}
