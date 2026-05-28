<?php

namespace App\Controller;

use App\Entity\Prescription;

use App\Repository\ClientRepository;
use App\Repository\CommandeRepository;
use App\Repository\PrescriptionRepository;

use App\Service\NotificationService;

use Doctrine\ORM\EntityManagerInterface;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

use Symfony\Component\HttpFoundation\File\Exception\FileException;

use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/prescriptions')]

class PrescriptionController
    extends AbstractController
{
    public function __construct(

        private PrescriptionRepository
            $prescriptionRepository,

        private ClientRepository
            $clientRepository,

        private CommandeRepository
            $commandeRepository,

        private EntityManagerInterface
            $entityManager,

        private NotificationService
            $notificationService

    ) {}

    // =====================================================
    // GET ALL
    // =====================================================

    #[Route('', methods: ['GET'])]

    public function index(): JsonResponse
    {
        $prescriptions =
            $this->prescriptionRepository
                ->findAllWithRelations();

        $data = [];

        foreach ($prescriptions as $prescription) {

            $data[] = [

                'id' =>
                    $prescription
                        ->getIdPrescription(),

                'dateUpload' =>
                    $prescription
                        ->getDateUpload()
                        ?->format('Y-m-d H:i:s'),

                'fichier' =>
                    $prescription
                        ->getFichier(),

                'sphereOD' =>
                    $prescription
                        ->getSphereOD(),

                'cylindreOD' =>
                    $prescription
                        ->getCylindreOD(),

                'axeOD' =>
                    $prescription
                        ->getAxeOD(),

                'additionOD' =>
                    $prescription
                        ->getAdditionOD(),

                'sphereOG' =>
                    $prescription
                        ->getSphereOG(),

                'cylindreOG' =>
                    $prescription
                        ->getCylindreOG(),

                'axeOG' =>
                    $prescription
                        ->getAxeOG(),

                'additionOG' =>
                    $prescription
                        ->getAdditionOG(),

                'ecartPupillaire' =>
                    $prescription
                        ->getEcartPupillaire(),

                'statutValidation' =>
                    $prescription
                        ->getStatutValidation(),

                'commentaire' =>
                    $prescription
                        ->getCommentaire(),

                'client' => [

                    'id' =>
                        $prescription
                            ->getClient()
                            ?->getId(),

                    'nom' =>
                        $prescription
                            ->getClient()
                            ?->getNom()
                ],

                'commande' => [

                    'id' =>
                        $prescription
                            ->getCommande()
                            ?->getId()
                ]
            ];
        }

        return $this->json($data);
    }

    // =====================================================
    // GET USER PRESCRIPTIONS
    // =====================================================

    #[Route('/user', methods: ['GET'])]

    public function getUserPrescriptions(
        PrescriptionRepository $repo
    ): JsonResponse {
        try {
            $user = $this->getUser();

            if (!$user) {
                return $this->json(['error' => 'User not authenticated'], 401);
            }

            // Check if user has ROLE_CLIENT (not an Admin)
            $userRoles = $user->getRoles();
            if (!in_array('ROLE_CLIENT', $userRoles)) {
                return $this->json(['error' => 'Only clients can access prescriptions', 'roles' => $userRoles], 403);
            }

            $prescriptions = $repo->findBy(['client' => $user], ['dateUpload' => 'DESC']);

            $data = [];
            foreach ($prescriptions as $prescription) {
                $data[] = [
                    'idPrescription' => $prescription->getIdPrescription(),
                    'fichier' => $prescription->getFichier(),
                    'statutValidation' => $prescription->getStatutValidation(),
                    'dateUpload' => $prescription->getDateUpload() ? $prescription->getDateUpload()->format('Y-m-d H:i:s') : null,
                    'commentaire' => $prescription->getCommentaire()
                ];
            }

            return $this->json($data);
        } catch (\Exception $e) {
            return $this->json([
                'error' => 'Error loading prescriptions: ' . $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ], 500);
        }
    }

    // =====================================================
    // GET ONE
    // =====================================================

    #[Route('/{id}', methods: ['GET'])]

    public function show(
        int $id
    ): JsonResponse {

        $prescription =
            $this->prescriptionRepository
                ->find($id);

        if (!$prescription) {

            return $this->json([

                'message' =>
                    'Prescription introuvable'

            ], Response::HTTP_NOT_FOUND);
        }

        return $this->json([

            'id' =>
                $prescription
                    ->getIdPrescription(),

            'dateUpload' =>
                $prescription
                    ->getDateUpload()
                    ?->format('Y-m-d H:i:s'),

            'fichier' =>
                $prescription
                    ->getFichier(),

            'sphereOD' =>
                $prescription
                    ->getSphereOD(),

            'cylindreOD' =>
                $prescription
                    ->getCylindreOD(),

            'axeOD' =>
                $prescription
                    ->getAxeOD(),

            'additionOD' =>
                $prescription
                    ->getAdditionOD(),

            'sphereOG' =>
                $prescription
                    ->getSphereOG(),

            'cylindreOG' =>
                $prescription
                    ->getCylindreOG(),

            'axeOG' =>
                $prescription
                    ->getAxeOG(),

            'additionOG' =>
                $prescription
                    ->getAdditionOG(),

            'ecartPupillaire' =>
                $prescription
                    ->getEcartPupillaire(),

            'statutValidation' =>
                $prescription
                    ->getStatutValidation(),

            'commentaire' =>
                $prescription
                    ->getCommentaire(),

            'client' => [

                'id' =>
                    $prescription
                        ->getClient()
                        ?->getId(),

                'nom' =>
                    $prescription
                        ->getClient()
                        ?->getNom()
            ],

            'commande' => [

                'id' =>
                    $prescription
                        ->getCommande()
                        ?->getId()
            ]

        ]);
    }

    // =====================================================
    // UPLOAD PRESCRIPTION
    // =====================================================

    #[Route('/upload', methods: ['POST'])]

    public function upload(
        Request $request
    ): JsonResponse {

        $file =
            $request->files->get(
                'fichier'
            );

        if (!$file) {

            return $this->json([

                'message' =>
                    'Aucun fichier envoyé'

            ], 400);
        }

        $client =
            $this->clientRepository->find(

                $request->request->get(
                    'client_id'
                )
            );

        $commande =
            $this->commandeRepository->find(

                $request->request->get(
                    'commande_id'
                )
            );

        if (!$client) {

            return $this->json([

                'message' =>
                    'Client introuvable'

            ], 404);
        }

        $newFilename =

            uniqid().
            '.'.
            $file->guessExtension();

        try {

            $file->move(

                $this->getParameter(
                    'prescriptions_directory'
                ),

                $newFilename

            );

        } catch (FileException $e) {

            return $this->json([

                'message' =>
                    'Erreur upload fichier'

            ], 500);
        }

        $prescription =
            new Prescription();

        $prescription->setClient(
            $client
        );

        $prescription->setCommande(
            $commande
        );

        $prescription->setFichier(
            $newFilename
        );

        $prescription->setStatutValidation(
            'EN_ATTENTE'
        );

        $this->entityManager->persist(
            $prescription
        );

        $this->entityManager->flush();

        return $this->json([

            'message' =>
                'Prescription uploadée',

            'file' =>
                $newFilename

        ], 201);
    }

    // =====================================================
    // UPLOAD PRESCRIPTION FROM PRODUCT PAGE (AUTH REQUIRED)
    // =====================================================

    #[Route('/upload-product', methods: ['POST'])]

    public function uploadFromProduct(
        Request $request
    ): JsonResponse {

        // Vérifier l'authentification
        $user = $this->getUser();
        if (!$user) {
            return $this->json([
                'message' => 'Authentification requise'
            ], 401);
        }

        $file =
            $request->files->get(
                'file'
            );

        if (!$file) {

            return $this->json([

                'message' =>
                    'Aucun fichier envoyé'

            ], 400);
        }

        // Validate file type
        $allowedTypes = ['application/pdf', 'image/jpeg', 'image/png', 'image/jpg'];
        if (!in_array($file->getMimeType(), $allowedTypes)) {
            return $this->json([
                'message' => 'Type de fichier non autorisé. Seuls PDF, JPG, PNG sont acceptés'
            ], 400);
        }

        // Validate file size (max 5MB)
        if ($file->getSize() > 5 * 1024 * 1024) {
            return $this->json([
                'message' => 'La taille du fichier ne doit pas dépasser 5MB'
            ], 400);
        }

        $productId = $request->request->get('productId');
        $productName = $request->request->get('productName');
        $productSlug = $request->request->get('productSlug');

        $newFilename =
            uniqid().
            '_'.
            $productId.
            '.'.
            $file->guessExtension();

        try {

            $uploadDir = $this->getParameter('prescriptions_directory');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $file->move(
                $uploadDir,
                $newFilename
            );

        } catch (FileException $e) {

            return $this->json([

                'message' =>
                    'Erreur upload fichier: ' . $e->getMessage()

            ], 500);
        }

        // Create prescription with authenticated user as client
        $prescription =
            new Prescription();

        $prescription->setClient($user);
        $prescription->setFichier(
            $newFilename
        );

        $prescription->setStatutValidation(
            'EN_ATTENTE'
        );

        // Store product info in commentaire for reference
        $prescription->setCommentaire(
            'Produit: ' . $productName . ' (ID: ' . $productId . ')'
        );

        $this->entityManager->persist(
            $prescription
        );

        $this->entityManager->flush();

        return $this->json([

            'message' =>
                'Prescription uploadée avec succès',

            'id' => $prescription->getIdPrescription(),
            'file' =>
                $newFilename

        ], 201);
    }

    // =====================================================
    // UPDATE
    // =====================================================

    #[Route('/{id}', methods: ['PUT'])]

    public function update(
        int $id,
        Request $request
    ): JsonResponse {

        $prescription =
            $this->prescriptionRepository
                ->find($id);

        if (!$prescription) {

            return $this->json([

                'message' =>
                    'Prescription introuvable'

            ], 404);
        }

        $data =
            json_decode(
                $request->getContent(),
                true
            );

        if (isset($data['sphereOD'])) {

            $prescription->setSphereOD(
                $data['sphereOD']
            );
        }

        if (isset($data['sphereOG'])) {

            $prescription->setSphereOG(
                $data['sphereOG']
            );
        }

        if (isset($data['cylindreOD'])) {

            $prescription->setCylindreOD(
                $data['cylindreOD']
            );
        }

        if (isset($data['cylindreOG'])) {

            $prescription->setCylindreOG(
                $data['cylindreOG']
            );
        }

        if (isset($data['axeOD'])) {

            $prescription->setAxeOD(
                $data['axeOD']
            );
        }

        if (isset($data['axeOG'])) {

            $prescription->setAxeOG(
                $data['axeOG']
            );
        }

        if (isset($data['additionOD'])) {

            $prescription->setAdditionOD(
                $data['additionOD']
            );
        }

        if (isset($data['additionOG'])) {

            $prescription->setAdditionOG(
                $data['additionOG']
            );
        }

        if (isset($data['ecartPupillaire'])) {

            $prescription->setEcartPupillaire(
                $data['ecartPupillaire']
            );
        }

        if (isset($data['commentaire'])) {

            $prescription->setCommentaire(
                $data['commentaire']
            );
        }

        $this->entityManager->flush();

        return $this->json([

            'message' =>
                'Prescription mise à jour'

        ]);
    }

    // =====================================================
    // DELETE
    // =====================================================

    #[Route('/{id}', methods: ['DELETE'])]

    public function delete(
        int $id
    ): JsonResponse {

        $prescription =
            $this->prescriptionRepository
                ->find($id);

        if (!$prescription) {

            return $this->json([

                'message' =>
                    'Prescription introuvable'

            ], 404);
        }

        $this->entityManager->remove(
            $prescription
        );

        $this->entityManager->flush();

        return $this->json([

            'message' =>
                'Prescription supprimée'

        ]);
    }

    // =====================================================
    // VALIDATE
    // =====================================================

    #[Route('/{id}/validate', methods: ['PUT'])]

    public function validate(
        int $id
    ): JsonResponse {

        $prescription =
            $this->prescriptionRepository
                ->find($id);

        if (!$prescription) {

            return $this->json([

                'message' =>
                    'Prescription introuvable'

            ], 404);
        }

        $prescription->valider();

        $this->entityManager->flush();

        // Envoyer notification au client
        if ($prescription->getClient()) {
            $this->notificationService->notifyPrescriptionAccepted(
                $prescription->getClient(),
                $prescription->getIdPrescription()
            );
        }

        return $this->json([

            'message' =>
                'Prescription validée'

        ]);
    }

    // =====================================================
    // REJECT
    // =====================================================

    #[Route('/{id}/reject', methods: ['PUT'])]

    public function reject(
        int $id,
        Request $request
    ): JsonResponse {

        $prescription =
            $this->prescriptionRepository
                ->find($id);

        if (!$prescription) {

            return $this->json([

                'message' =>
                    'Prescription introuvable'

            ], 404);
        }

        $data =
            json_decode(
                $request->getContent(),
                true
            );

        $motif =
            $data['commentaire']
            ?? 'Prescription refusée';

        $prescription->rejeter(
            $motif
        );

        $this->entityManager->flush();

        // Envoyer notification au client
        if ($prescription->getClient()) {
            $this->notificationService->notifyPrescriptionRejected(
                $prescription->getClient(),
                $motif
            );
        }

        return $this->json([

            'message' =>
                'Prescription refusée'

        ]);
    }

    // =====================================================
    // REUSE PRESCRIPTION
    // =====================================================

    #[Route('/reuse', methods: ['POST'])]

    public function reusePrescription(
        Request $request,
        PrescriptionRepository $repo,
        EntityManagerInterface $em
    ): JsonResponse {
        $prescriptionId = $request->request->get('prescriptionId');
        $productId = $request->request->get('productId');
        $productName = $request->request->get('productName');

        $prescription = $repo->find($prescriptionId);

        if (!$prescription) {
            return $this->json(['error' => 'Prescription not found'], 404);
        }

        $user = $this->getUser();
        if ($prescription->getClient() && $prescription->getClient()->getId() !== $user->getId()) {
            return $this->json(['error' => 'Unauthorized'], 403);
        }

        $currentComment = $prescription->getCommentaire();
        $newComment = $currentComment . " | Réutilisé pour: " . $productName . " (ID: " . $productId . ")";
        $prescription->setCommentaire($newComment);

        $em->flush();

        return $this->json([
            'message' => 'Ordonnance réutilisée avec succès',
            'id' => $prescription->getIdPrescription()
        ], 200);
    }
}