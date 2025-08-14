<?php

declare(strict_types=1);

namespace App\Message;

use App\Repository\GeneralTaskRepository;
use App\Service\UnsplashImageFetcher;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class ImageNotificationHandler
{
    public function __construct(
        private GeneralTaskRepository $repository,
        private UnsplashImageFetcher $unsplashImageFetcher,
    ) {
    }

    public function __invoke(ImageNotification $message): void
    {
        $generalTask = $this->repository->find($message->getGeneralTaskId());
        if (!$generalTask) {
            return;
        }

        $imagePath = $this->unsplashImageFetcher->fetchAndProcess();
        $generalTask->setImage($imagePath);
        $this->repository->save($generalTask);
    }
}
