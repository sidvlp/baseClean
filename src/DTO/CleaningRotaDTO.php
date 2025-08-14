<?php

declare(strict_types=1);

namespace App\DTO;

use App\Entity\CleaningRota;
use App\Entity\Task;
use App\Validator\UniqueCleaningRotaPeriod;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\Validator\Constraints as Assert;

#[UniqueCleaningRotaPeriod]
class CleaningRotaDTO
{
    public ?CleaningRota $cleaningRota = null;

    public function __construct(
        #[Assert\GreaterThanOrEqual(
            new \DateTimeImmutable('today'),
            message: 'Das Startdatum muss mindestends heute sein.',
            groups: ['create']
        )]
        #[Assert\LessThan(propertyPath: 'dateValidUntil', message: 'Das Startdatum muss vor dem Enddatum liegen.'), ]
        public \DateTimeImmutable $dateValidFrom = new \DateTimeImmutable(''),
        #[Assert\GreaterThan(propertyPath: 'dateValidFrom', message: 'Das Enddatum muss hinter dem Startdatum liegen.')]
        public \DateTimeImmutable $dateValidUntil = new \DateTimeImmutable('+7 days'),
        /**
         * @var Collection<int, TaskDTO>
         */
        public Collection $tasks = new ArrayCollection(),
    ) {
    }

    public function toEntity(): CleaningRota
    {
        if ($this->cleaningRota === null) {
            $cleaningRota = new CleaningRota(
                $this->dateValidFrom,
                $this->dateValidUntil,
            );
        } else {
            $cleaningRota = $this->cleaningRota;
            $cleaningRota->setDateValidFrom($this->dateValidFrom);
            $cleaningRota->setDateValidUntil($this->dateValidUntil);
            $cleaningRota->getTasks()->clear();
        }

        foreach ($this->tasks as $taskDTO) {
            if (null != $taskDTO->flatMate) {
                $task = new Task(
                    $taskDTO->generalTask,
                    $taskDTO->flatMate,
                    $cleaningRota,
                );
                $cleaningRota->getTasks()->add($task);
            }
        }

        return $cleaningRota;
    }

    public static function toDTO(CleaningRota $cleaningRota): CleaningRotaDTO
    {
        $cleaningRotaDTO = new CleaningRotaDTO();

        $cleaningRotaDTO->dateValidUntil = $cleaningRota->getDateValidUntil();
        $cleaningRotaDTO->dateValidFrom  = $cleaningRota->getDateValidFrom();
        $cleaningRotaDTO->cleaningRota   = $cleaningRota;

        foreach ($cleaningRota->getTasks() as $task) {
            $taskDTO              = new TaskDTO();
            $taskDTO->generalTask = $task->getGeneralTask();
            $taskDTO->flatMate    = $task->getFlatMate();

            $cleaningRotaDTO->tasks->add($taskDTO);
        }

        return $cleaningRotaDTO;
    }
}
