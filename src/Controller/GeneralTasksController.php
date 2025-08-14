<?php

declare(strict_types=1);

namespace App\Controller;

use App\DTO\GeneralTaskCollectionDTO;
use App\DTO\GeneralTaskDTO;
use App\Entity\GeneralTask;
use App\Form\Type\GeneralTaskMultiEditType;
use App\Form\Type\GeneralTaskType;
use App\Message\ImageNotification;
use App\Repository\GeneralTaskRepository;
use App\Service\FileHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\Exception\ExceptionInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('general-tasks')]
class GeneralTasksController extends AbstractController
{
    public function __construct(
        private readonly GeneralTaskRepository $generalTaskRepository,
        private readonly FileHandler $fileHandler,
        private readonly MessageBusInterface $messageBus
    ) {
    }

    #[Route('/', name: 'app.general_task.show', methods: Request::METHOD_GET)]
    public function index(): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        return $this->render('generalTasks/overview.html.twig', [
            'generalTasks' => $this->generalTaskRepository->findAll(),
        ]);
    }

    /**
     * @throws ExceptionInterface
     */
    #[Route('/new', name: 'app.general_task.create', methods: [Request::METHOD_GET, Request::METHOD_POST])]
    #[IsGranted('ROLE_ADMIN_FLATMATE')]
    #[Route('/{id}/edit', name: 'app.general_task.update', methods: [Request::METHOD_GET, Request::METHOD_POST, Request::METHOD_PUT])]
    #[IsGranted('ROLE_ADMIN_FLATMATE')]
    public function createAndEditGeneralTask(Request $request, ?GeneralTask $generalTask): Response
    {
        $generalTaskDTO = $generalTask ? GeneralTaskDTO::toDTO($generalTask) : new GeneralTaskDTO();

        $form = $this->createForm(GeneralTaskType::class, $generalTaskDTO);
        $form->handleRequest($request);

        if (!($form->isSubmitted() && $form->isValid())) {
            return $this->render('generalTasks/createAndEdit.html.twig', [
                'form'   => $form,
                'isEdit' => $generalTask !== null,
            ]);
        }

        $generalTask = $generalTaskDTO->toEntity();

        $this->generalTaskRepository->save($generalTask);
        $this->messageBus->dispatch(new ImageNotification($generalTask->getId()));

        return $this->redirectToRoute('app.general_task.show');
    }

    #[Route('/multi', name: 'app.general_task.multi', methods: [Request::METHOD_GET, Request::METHOD_POST])]
    #[IsGranted('ROLE_ADMIN_FLATMATE')]
    public function multiEditGeneralTasks(Request $request): Response
    {
        $generalTasks             = $this->generalTaskRepository->findAll();
        $generalTaskDTOCollection = new GeneralTaskCollectionDTO();
        foreach ($generalTasks as $generalTask) {
            $generalTaskDTOCollection->addGeneralTask(GeneralTaskDTO::toDTO($generalTask));
        }

        $form = $this->createForm(GeneralTaskMultiEditType::class, $generalTaskDTOCollection);
        $form->handleRequest($request);

        if (!($form->isSubmitted() && $form->isValid())) {
            return $this->render('generalTasks/multiEdit.html.twig', [
                'form' => $form->createView(),
            ]);
        }

        foreach ($generalTaskDTOCollection->removedGeneralTasks as $removedGeneralTask) {
            $this->generalTaskRepository->delete($removedGeneralTask->toEntity());
        }

        foreach ($generalTaskDTOCollection->generalTasks as $generalTaskDTO) {
            $this->generalTaskRepository->save($generalTaskDTO->toEntity());
        }

        return $this->redirectToRoute('app.general_task.show');
    }

    #[Route('/{id}/delete', name: 'app.general_task.delete', methods: Request::METHOD_DELETE)]
    #[IsGranted('ROLE_ADMIN_FLATMATE')]
    public function deleteGeneralTask(GeneralTask $generalTask): Response
    {
        $image = $generalTask->getImage();

        if ($image !== null) {
            $this->fileHandler->delete($image, 'generaltask_images');
        }

        $this->generalTaskRepository->delete($generalTask);

        return $this->redirectToRoute('app.general_task.show');
    }
}
