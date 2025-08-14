<?php

declare(strict_types=1);

namespace App\DTO;

use App\Entity\FlatMate;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Validator\Constraints as Assert;

class FlatMateDTO
{
    public ?FlatMate $flatMate = null;
    public ?string $image      = null;

    public function __construct(
        #[Assert\NotBlank(message: 'Vorname darf nicht leer sein')]
        public string $firstName = '',
        #[Assert\NotBlank(message: 'Nachname darf nicht leer sein')]
        public string $lastName = '',
        public ?string $roles = 'ROLE_FLATMATE',
        #[Assert\NotBlank(message: 'Benutzername darf nicht leer sein')]
        public string $username = '',
        public ?string $password = null,
        public ?UploadedFile $imageFile = null,
    ) {
    }

    public function toEntity(): FlatMate
    {
        $role = [$this->roles ?? 'ROLE_FLATMATE'];
        if ($this->flatMate === null) {
            return new FlatMate(
                $this->firstName,
                $this->lastName,
                $this->username,
                '',
                $role,
            );
        }

        $this->flatMate->setFirstName($this->firstName);
        $this->flatMate->setLastName($this->lastName);
        $this->flatMate->setUsername($this->username);
        $this->flatMate->setRoles($role);

        return $this->flatMate;
    }

    public static function toDTO(FlatMate $flatMate): FlatMateDTO
    {
        $flatMateDTO = new FlatMateDTO();

        $flatMateDTO->firstName  = $flatMate->getFirstName();
        $flatMateDTO->lastName   = $flatMate->getLastName();
        $flatMateDTO->username   = $flatMate->getUsername();
        $flatMateDTO->flatMate   = $flatMate;
        $flatMateDTO->image      = $flatMate->getImage();
        $flatMateDTO->roles      = $flatMate->getRoles()[0] ?? 'ROLE_FLATMATE';

        return $flatMateDTO;
    }
}
