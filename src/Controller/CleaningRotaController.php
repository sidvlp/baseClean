<?php

declare(strict_types=1);

namespace App\Controller;

use App\DTO\CleaningRotaDTO;
use App\DTO\TaskDTO;
use App\Entity\CleaningRota;
use App\Entity\FlatMate;
use App\Entity\GeneralTask;
use App\Entity\Task;
use App\Form\Type\CleaningRotaType;
use App\Repository\CleaningRotaRepository;
use App\Repository\FlatMateRepository;
use App\Repository\GeneralTaskRepository;
use App\Service\FlatMateTasksCounter;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('cleaning-rota')]
class CleaningRotaController extends AbstractController
{
    public function __construct(
        private readonly CleaningRotaRepository $cleaningRotaRepository,
        private readonly GeneralTaskRepository $generalTaskRepository,
        private readonly FlatMateRepository $flatMateRepository,
        private readonly FlatMateTasksCounter $flatMateTasksCounter,
    ) {
    }

    #[Route('/', name: 'app.cleaning_rota.show', methods: Request::METHOD_GET)]
    public function index(): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $cleaningRotations  = $this->cleaningRotaRepository->findAll();

        /** @var array<string, array<string, array{flatMate: FlatMate, count: int}>> $flatMateTaskCounts */
        $flatMateTaskCounts = [];

        foreach ($cleaningRotations as $cleaningRota) {
            $flatMateTaskCounts[(string) $cleaningRota->getId()] =
                $this->flatMateTasksCounter->calculateFlatMateTaskCount($cleaningRota);
        }

        return $this->render('cleaningRotations/overview.html.twig', [
            'cleaningRotations'  => $cleaningRotations,
            'flatMateTaskCounts' => $flatMateTaskCounts,
        ]);
    }

    #[Route('/new', name: 'app.cleaning_rota.create', methods: [Request::METHOD_GET, Request::METHOD_POST])]
    #[Route('/{id}/edit', name: 'app.cleaning_rota.update', methods: [Request::METHOD_GET, Request::METHOD_POST, Request::METHOD_PUT])]
    #[IsGranted('ROLE_ADMIN_FLATMATE')]
    public function createAndEditCleaningRota(Request $request, ?CleaningRota $cleaningRota): Response
    {
        $cleaningRotaDTO = $cleaningRota ? CleaningRotaDTO::toDTO($cleaningRota) : new CleaningRotaDTO();
        $generalTasks    = $this->generalTaskRepository->findAll();

        if (null !== $cleaningRota) {
            $notAssignedGeneralTasks = $this->generalTaskRepository->findUnassignedForCleaningRota($cleaningRota);
            foreach ($notAssignedGeneralTasks as $notAssignedGeneralTask) {
                $taskDTO              = new TaskDTO();
                $taskDTO->generalTask = $notAssignedGeneralTask;
                $cleaningRotaDTO->tasks->add($taskDTO);
            }
        }

        if (null === $cleaningRota) {
            foreach ($generalTasks as $generalTask) {
                $taskDTO              = new TaskDTO();
                $taskDTO->generalTask = $generalTask;
                $cleaningRotaDTO->tasks->add($taskDTO);
            }
        }
        $form = $this->createForm(CleaningRotaType::class, $cleaningRotaDTO);
        $form->handleRequest($request);

        if (!($form->isSubmitted() && $form->isValid())) {
            return $this->render('cleaningRotations/createAndEdit.html.twig', [
                'form'   => $form,
                'isEdit' => $cleaningRota !== null,
            ]);
        }

        $cleaningRota = $cleaningRotaDTO->toEntity();
        $this->cleaningRotaRepository->save($cleaningRota);

        if ($cleaningRotaDTO->cleaningRota !== null) {
            return $this->redirectToRoute('app.cleaning_rota.details', [
                'id' => $cleaningRota->getId(),
            ]);
        }

        return $this->redirectToRoute('app.cleaning_rota.show');
    }

    #[Route('/{id}/details', name: 'app.cleaning_rota.details', methods: [Request::METHOD_GET, Request::METHOD_POST, Request::METHOD_PUT])]
    public function assignGeneralTasksToFlatmates(CleaningRota $cleaningRota): Response
    {
        $generalTasks = $this->generalTaskRepository->findAll();
        $assignedIds  = $cleaningRota->getTasks()
            ->map(fn (Task $task) => $task->getGeneralTask()->getId())
            ->toArray();

        $notAssignedGeneralTasks = array_filter($generalTasks, function (GeneralTask $generalTask) use ($assignedIds) {
            return !\in_array($generalTask->getId(), $assignedIds);
        });

        /** @var array<string, array{flatMate: FlatMate, tasks: GeneralTask[]}> $flatMateTasks */
        $flatMateTasks = [];
        $allFlatMates  = $this->flatMateRepository->findAll();

        foreach ($cleaningRota->getTasks() as $task) {
            $flatMate = $task->getFlatMate();
            if (null === $flatMate) {
                continue;
            }
            $flatMateId = $flatMate->getId()->toString();
            if (!isset($flatMateTasks[$flatMateId])) {
                $flatMateTasks[$flatMateId] = [
                    'flatMate' => $flatMate,
                    'tasks'    => [],
                ];
            }

            $flatMateTasks[$flatMateId]['tasks'][] = $task->getGeneralTask();
        }
        foreach ($allFlatMates as $flatMate) {
            $flatMateId = $flatMate->getId()->toString();

            if (!isset($flatMateTasks[$flatMateId])) {
                $flatMateTasks[$flatMateId] = [
                    'flatMate' => $flatMate,
                    'tasks'    => [],
                ];
            }
        }
        $previousCleaningRota = $this->cleaningRotaRepository->getPreviousCleaningRota($cleaningRota);
        $nextCleaningRota     = $this->cleaningRotaRepository->getNextCleaningRota($cleaningRota);

        return $this->render('cleaningRotations/details.html.twig', [
            'cleaningRotation'         => $cleaningRota,
            'notAssignedGeneralTasks'  => $notAssignedGeneralTasks,
            'flatMateTasks'            => $flatMateTasks,
            'previousCleaningRota'     => $previousCleaningRota,
            'nextCleaningRota'         => $nextCleaningRota,
        ]);
    }

    #[Route('/{id}/delete', name: 'app.cleaning_rota.delete', methods: Request::METHOD_DELETE)]
    #[IsGranted('ROLE_ADMIN_FLATMATE')]
    public function deleteCleaningRota(CleaningRota $cleaningRota): Response
    {
        $this->cleaningRotaRepository->delete($cleaningRota);

        return $this->redirectToRoute('app.cleaning_rota.show');
    }
}
