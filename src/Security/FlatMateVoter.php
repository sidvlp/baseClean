<?php

declare(strict_types=1);

namespace App\Security;

use App\Entity\FlatMate;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * @extends Voter<string, FlatMate>
 */
class FlatMateVoter extends Voter
{
    public const EDIT   = 'FLATMATE_EDIT';
    public const DELETE = 'FLATMATE_DELETE';

    public function __construct()
    {
    }

    protected function supports(string $attribute, mixed $subject): bool
    {
        return \in_array($attribute, [self::EDIT, self::DELETE], true)
            && $subject instanceof FlatMate;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();

        if (!$user instanceof FlatMate) {
            return false;
        }

        return match ($attribute) {
            self::EDIT   => $this->canEdit($user, $subject),
            self::DELETE => $this->canDelete($user, $subject),
            default      => false,
        };
    }

    private function canDelete(FlatMate $user, FlatMate $subject): bool
    {
        if (!\in_array('ROLE_ADMIN_FLATMATE', $user->getRoles(), true)) {
            return false;
        }

        if ($user->getId() === $subject->getId()) {
            return false;
        }

        return true;
    }

    private function canEdit(FlatMate $user, FlatMate $subject): bool
    {
        if ($user->getId() === $subject->getId()) {
            return true;
        }

        if (\in_array('ROLE_ADMIN_FLATMATE', $user->getRoles(), true)) {
            return true;
        }

        return false;
    }
}
