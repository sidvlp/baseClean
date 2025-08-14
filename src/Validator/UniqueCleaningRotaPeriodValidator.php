<?php

declare(strict_types=1);

namespace App\Validator;

use App\DTO\CleaningRotaDTO;
use App\Repository\CleaningRotaRepository;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

class UniqueCleaningRotaPeriodValidator extends ConstraintValidator
{
    public function __construct(
        private CleaningRotaRepository $cleaningRotaRepository
    ) {
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof UniqueCleaningRotaPeriod) {
            throw new UnexpectedTypeException($constraint, UniqueCleaningRotaPeriod::class);
        }

        if (!$value instanceof CleaningRotaDTO) {
            return;
        }

        $start = $value->dateValidFrom;
        $end   = $value->dateValidUntil;

        $conflict = $this->cleaningRotaRepository->findOverlappingPeriod($start, $end, $value->cleaningRota ?? null);

        if ($conflict) {
            $this->context->buildViolation($constraint->message)->addViolation();
        }
    }
}
