<?php

declare(strict_types=1);

namespace App\Twig;

use App\Entity\CleaningRota;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class ActiveCleaningRotaExtension extends AbstractExtension
{
    public function getFunctions(): array
    {
        return [
            new TwigFunction('cleaningRotaStatus', $this->cleaningRotaStatus(...)),
        ];
    }

    public function cleaningRotaStatus(CleaningRota $cleaningRota): string
    {
        $now = new \DateTimeImmutable();

        if ($cleaningRota->getDateValidFrom() <= $now && $cleaningRota->getDateValidUntil() >= $now) {
            return 'border-green-500';
        }

        if ($cleaningRota->getDateValidFrom() > $now) {
            return 'border-yellow-500';
        }

        return 'border-gray-300';
    }
}
