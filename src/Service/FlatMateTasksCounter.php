<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\CleaningRota;
use App\Entity\FlatMate;
use App\Repository\FlatMateRepository;

readonly class FlatMateTasksCounter
{
    public function __construct(
        private FlatMateRepository $flatMateRepository,
    ) {
    }

    /**
     * @return array<string, array{flatMate: FlatMate, count: int}>
     */
    public function calculateFlatMateTaskCount(CleaningRota $cleaningRota): array
    {
        $count = [];

        $allFlatMates = $this->flatMateRepository->findAll();

        foreach ($cleaningRota->getTasks() as $task) {
            $flatMate = $task->getFlatMate();
            if (null === $flatMate) {
                continue;
            }
            $flatMateId = (string) $flatMate->getId();

            if (!isset($count[$flatMateId])) {
                $count[$flatMateId] = [
                    'flatMate' => $flatMate,
                    'count'    => 1,
                ];
            } else {
                ++$count[$flatMateId]['count'];
            }
        }

        foreach ($allFlatMates as $flatMate) {
            $flatMateId = (string) $flatMate->getId();

            if (!isset($count[$flatMateId])) {
                $count[$flatMateId] = [
                    'flatMate' => $flatMate,
                    'count'    => 0,
                ];
            }
        }

        return $count;
    }
}
