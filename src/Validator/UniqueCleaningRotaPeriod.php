<?php

declare(strict_types=1);

namespace App\Validator;

use Symfony\Component\Validator\Constraint;

#[\Attribute]
class UniqueCleaningRotaPeriod extends Constraint
{
    public string $message = 'In diesem Zeitraum existiert bereits ein anderer Putzplan.';

    public function getTargets(): string
    {
        return self::CLASS_CONSTRAINT;
    }
}
