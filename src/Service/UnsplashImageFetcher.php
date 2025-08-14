<?php

declare(strict_types=1);

namespace App\Service;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Unsplash\HttpClient;
use Unsplash\Photo;

readonly class UnsplashImageFetcher
{
    public function __construct(
        #[Autowire(param: 'upload_directory')]
        private string $uploadDirectory,
    ) {
        HttpClient::init([
            'applicationId' => $_ENV['UNSPLASH_ACCESS_KEY'],
            'secret'        => $_ENV['UNSPLASH_SECRET_KEY'],
            'callbackUrl'   => 'http://localhost',
            'utmSource'     => 'Putzplan',
        ]);
    }

    public function fetchAndProcess(): string
    {
        $photo    = Photo::random([
            'query' => 'cleaning',
        ]);

        $imageUrl = $photo->download();

        $imageContent = file_get_contents($imageUrl);
        if ($imageContent === false) {
            throw new \RuntimeException('Failed to download image');
        }

        $filename  = uniqid('generaltask_', true).'.jpg';
        $directory = $this->uploadDirectory.'/generaltask_images/';
        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        $savePath = $directory.$filename;
        file_put_contents($savePath, $imageContent);


        $this->processImage($savePath);

        return '/'.$filename;
    }

    private function processImage(string $imagePath): void
    {
        $srcImage = imagecreatefromjpeg($imagePath);

        if ($srcImage === false) {
            throw new \RuntimeException('Failed to create image from JPEG file: '.$imagePath);
        }

        $srcWidth  = imagesx($srcImage);
        $srcHeight = imagesy($srcImage);

        $sideLength = min($srcWidth, $srcHeight);

        $srcX       = (int) (($srcWidth - $sideLength) / 2);
        $srcY       = (int) (($srcHeight - $sideLength) / 2);
        $targetSize = 300;
        $dstImage   = imagecreatetruecolor($targetSize, $targetSize);
        if ($dstImage === false) {
            imagedestroy($srcImage);
            throw new \RuntimeException('Failed to create target image');
        }

        imagecopyresampled(
            $dstImage,
            $srcImage,
            0,
            0,
            $srcX,
            $srcY,
            $targetSize,
            $targetSize,
            $sideLength,
            $sideLength
        );

        imagefilter($dstImage, \IMG_FILTER_GRAYSCALE);
        imagejpeg($dstImage, $imagePath, 75);

        imagedestroy($srcImage);
        imagedestroy($dstImage);
    }
}
