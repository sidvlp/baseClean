<?php

// https://www.doctrine-project.org/projects/doctrine-orm/en/3.3/reference/association-mapping.html#one-to-many-bidirectional
declare(strict_types=1);

namespace App\Entity;

use App\Validator\UniqueCleaningRotaPeriod;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity]
#[UniqueCleaningRotaPeriod]
class CleaningRota
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME, unique: true)]
    private Uuid $id;

    /**
     * @var Collection<int, Task>
     */
    #[ORM\OneToMany(targetEntity: Task::class, mappedBy: 'cleaningRota', cascade: ['persist'], orphanRemoval: true)]
    private Collection $tasks;

    public function __construct(
        #[ORM\Column(type: Types::DATETIMETZ_IMMUTABLE)]
        private \DateTimeImmutable $dateValidFrom,
        #[ORM\Column(type: Types::DATETIMETZ_IMMUTABLE)]
        private \DateTimeImmutable $dateValidUntil,
    ) {
        $this->tasks = new ArrayCollection();
        $this->id    = Uuid::v4();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getDateValidFrom(): \DateTimeImmutable
    {
        return $this->dateValidFrom;
    }

    public function setDateValidFrom(\DateTimeImmutable $dateValidFrom): void
    {
        $this->dateValidFrom = $dateValidFrom;
    }

    public function getDateValidUntil(): \DateTimeImmutable
    {
        return $this->dateValidUntil;
    }

    public function setDateValidUntil(\DateTimeImmutable $dateValidUntil): void
    {
        $this->dateValidUntil = $dateValidUntil;
    }

    /**
     * @return Collection<int, Task>
     */
    public function getTasks(): Collection
    {
        return $this->tasks;
    }

    /**
     * @param Collection<int, Task> $tasks
     */
    public function setTasks(Collection $tasks): void
    {
        $this->tasks = $tasks;
    }

    public function getFormattedPlan(): string
    {
        if ($this->tasks->count() === 0) {
            return 'Für diesen Putzplan wurden noch keine Aufgaben zugewiesen.';
        }

        $lines = [];

        $lines[] = 'Startdatum: '.$this->getDateValidFrom()->format('d.m.Y');
        $lines[] = 'Enddatum: '.$this->getDateValidUntil()->format('d.m.Y');

        $lines[] = 'Zugeordnete Aufgaben:';

        foreach ($this->tasks as $task) {
            $lines[] = sprintf(
                '- %s: %s',
                $task->getFlatMate()?->getFullName() ?? 'Nicht zugewiesen',
                $task->getGeneralTask()->getDescription()
            );
        }

        return implode(\PHP_EOL, $lines);
    }
}
