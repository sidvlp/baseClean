<?php

declare(strict_types=1);

namespace App\DTO;

use App\Entity\GeneralTask;
use Symfony\Component\Validator\Constraints as Assert;

class GeneralTaskDTO
{
    public ?GeneralTask $generalTask = null;

    public function __construct(
        #[Assert\NotBlank]
        public string $name = '',
        #[Assert\NotBlank]
        public string $description = '',
    ) {
    }

    public function toEntity(): GeneralTask
    {
        if ($this->generalTask === null) {
            return new GeneralTask(
                $this->name,
                $this->description,
            );
        }
        $this->generalTask->setName($this->name);
        $this->generalTask->setDescription($this->description);

        return $this->generalTask;
    }

    public static function toDTO(GeneralTask $generalTask): GeneralTaskDTO
    {
        $generalTaskDTO = new GeneralTaskDTO();

        $generalTaskDTO->name        = $generalTask->getName();
        $generalTaskDTO->description = $generalTask->getDescription();
        $generalTaskDTO->generalTask = $generalTask;

        return $generalTaskDTO;
    }
}
