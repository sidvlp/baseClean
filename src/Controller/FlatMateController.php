<?php

declare(strict_types=1);

namespace App\Controller;

use App\DTO\FlatMateDTO;
use App\Entity\FlatMate;
use App\Form\Type\FlatMateType;
use App\Repository\FlatMateRepository;
use App\Security\FlatMateVoter;
use App\Service\FileHandler;
use Doctrine\DBAL\Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

#[Route('flat-mates')]
class FlatMateController extends AbstractController
{
    public function __construct(
        private readonly FlatMateRepository $flatMateRepository,
        private readonly FileHandler $fileHandler,
        private readonly UserPasswordHasherInterface $passwordHasher,
        private readonly TranslatorInterface $translator,
    ) {
    }

    #[Route('/', name: 'app.flatMates.show', methods: [Request::METHOD_GET])]
    public function index(): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        return $this->render('flatMates/overview.html.twig', [
            'flatMates' => $this->flatMateRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app.flatMates.create', methods: [Request::METHOD_GET, Request::METHOD_POST])]
    #[IsGranted('ROLE_ADMIN_FLATMATE')]
    public function createFlatMate(Request $request): Response
    {
        $flatMateDTO = new FlatMateDTO();
        $form        = $this->createForm(FlatMateType::class, $flatMateDTO, [
            'method' => 'POST',
        ]);
        $form->handleRequest($request);

        if (!($form->isSubmitted() && $form->isValid())) {
            return $this->render('flatMates/createAndEdit.html.twig', [
                'form'   => $form,
                'isEdit' => false,
            ]);
        }

        $flatMate = $flatMateDTO->toEntity();

        if ($flatMateDTO->password !== null) {
            $hashed = $this->passwordHasher->hashPassword($flatMate, $flatMateDTO->password);
            $flatMate->setPassword($hashed);
        }

        if ($flatMateDTO->imageFile) {
            $flatMate->setImage($this->fileHandler->upload($flatMateDTO->imageFile));
        }

        $this->flatMateRepository->save($flatMate);

        return $this->redirectToRoute('app.flatMates.show');
    }

    /**
     * @throws Exception
     */
    #[Route('/{id}/edit', name: 'app.flatMates.update', methods: [Request::METHOD_GET, Request::METHOD_PUT])]
    #[IsGranted(FlatMateVoter::EDIT, 'flatMate')]
    public function editFlatMate(Request $request, FlatMate $flatMate): Response
    {
        $flatMateDTO = FlatMateDTO::toDTO($flatMate);
        $form        = $this->createForm(FlatMateType::class, $flatMateDTO, [
            'method' => 'PUT',
        ]);
        $form->handleRequest($request);

        /** @var FlatMate $user */
        $user = $this->getUser();

        if (!\in_array('ROLE_ADMIN_FLATMATE', $user->getRoles(), true)) {
            $flatMateDTO->roles = $flatMate->getRoles()[0];
        }

        if (!($form->isSubmitted() && $form->isValid())) {
            return $this->render('flatMates/createAndEdit.html.twig', [
                'form'   => $form,
                'isEdit' => true,
            ]);
        }

        // Letzter Admin darf sich nicht die Rechte wegnehmen beim bearbeiten
        if (
            \in_array('ROLE_ADMIN_FLATMATE', $user->getRoles(), true)
            && $flatMateDTO->roles === 'ROLE_FLATMATE'
            && $flatMate->getId() === $user->getId()
            && $this->flatMateRepository->countAdmins() === 1
        ) {
            $form->addError(new FormError($this->translator->trans('admin.error.message')));

            return $this->render('flatMates/createAndEdit.html.twig', [
                'form'   => $form,
                'isEdit' => true,
            ]);
        }

        $flatMate = $flatMateDTO->toEntity();

        if ($flatMateDTO->password !== null) {
            $hashed = $this->passwordHasher->hashPassword($flatMate, $flatMateDTO->password);
            $flatMate->setPassword($hashed);
        }

        if ($request->request->get('remove_image') === '1') {
            $image = $flatMate->getImage();
            if (null !== $image) {
                $this->fileHandler->delete($image, 'profilePictures');
            }
            $flatMate->setImage(null);
        }

        if ($flatMateDTO->imageFile) {
            $image = $flatMate->getImage();
            if (null !== $image) {
                $this->fileHandler->delete($image, 'profilePictures');
            }
            $flatMate->setImage($this->fileHandler->upload($flatMateDTO->imageFile));
        }

        $this->flatMateRepository->save($flatMate);

        return $this->redirectToRoute('app.flatMates.show');
    }

    #[Route('/{id}/delete', name: 'app.flat_mate.delete', methods: [Request::METHOD_DELETE])]
    #[IsGranted(FlatMateVoter::DELETE, 'flatMate')]
    public function deleteFlatMate(FlatMate $flatMate): Response
    {
        $image = $flatMate->getImage();
        if (null !== $image) {
            $this->fileHandler->delete($image, 'profilePictures');
        }

        $this->flatMateRepository->delete($flatMate);

        return $this->redirectToRoute('app.flatMates.show');
    }
}
