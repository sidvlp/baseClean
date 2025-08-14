<?php

declare(strict_types=1);

namespace App\Service;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\String\Slugger\SluggerInterface;

readonly class FileHandler
{
    public function __construct(
        #[Autowire(param: 'upload_directory')]
        private string $uploadDirectory,
        private SluggerInterface $slugger,
    ) {
    }

    public function upload(UploadedFile $uploadedFile): string
    {
        $originalFilename = pathinfo($uploadedFile->getClientOriginalName(), \PATHINFO_FILENAME);
        $safeFilename     = $this->slugger->slug($originalFilename);
        $newFilename      = $safeFilename.'-'.uniqid().'.'.$uploadedFile->guessExtension();
        try {
            $uploadedFile->move($this->uploadDirectory.'profilePictures', $newFilename);
        } catch (FileException $e) {
            throw new FileException('File could not be uploaded', 1, $e);
        }

        return $newFilename;
    }

    public function delete(string $fileName, string $directory): void
    {
        $filepath = $this->uploadDirectory.'/'.$directory.'/'.$fileName;

        if (file_exists($filepath)) {
            unlink($filepath);
        }
    }
}
