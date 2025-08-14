<?php

declare(strict_types=1);

namespace App\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class FlatMateImageExtension extends AbstractExtension
{
    public function getFunctions(): array
    {
        return [
            new TwigFunction('flatmateProfileImage', [$this, 'getFlatMateProfileImage']),
        ];
    }

    public function getFlatMateProfileImage(?string $filename): string
    {
        return 'profilePictures/'.($filename ?? 'placeholder.png');
    }
}
