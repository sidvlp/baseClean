<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity]
class Task
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME, unique: true)]
    private Uuid $id;

    public function __construct(
        #[ORM\ManyToOne(targetEntity: GeneralTask::class)]
        #[ORM\JoinColumn(name: 'generalTask', nullable: false, onDelete: 'CASCADE')]
        private GeneralTask $generalTask,
        #[ORM\ManyToOne(targetEntity: FlatMate::class)]
        #[ORM\JoinColumn(name: 'flatMate', nullable: true, onDelete: 'SET NULL')]
        private ?FlatMate $flatMate,
        #[ORM\ManyToOne(targetEntity: CleaningRota::class, inversedBy: 'tasks')]
        #[ORM\JoinColumn(name: 'cleaningRota', nullable: false)]
        private CleaningRota $cleaningRota,
    ) {
        $this->id = Uuid::v4();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getGeneralTask(): GeneralTask
    {
        return $this->generalTask;
    }

    public function setGeneralTask(GeneralTask $generalTask): void
    {
        $this->generalTask = $generalTask;
    }

    public function getFlatMate(): ?FlatMate
    {
        return $this->flatMate;
    }

    public function setFlatMate(FlatMate $flatMate): void
    {
        $this->flatMate = $flatMate;
    }

    public function getCleaningRota(): CleaningRota
    {
        return $this->cleaningRota;
    }

    public function setCleaningRota(CleaningRota $cleaningRota): void
    {
        $this->cleaningRota = $cleaningRota;
    }
}
