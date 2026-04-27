<?php

namespace App\Controller;

use App\Entity\Prescription;
use App\Repository\PrescriptionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/prescriptions')]
class PrescriptionController extends AbstractController
{
    public function __construct(
        private PrescriptionRepository $prescriptionRepository,
        private EntityManagerInterface $entityManager
    ) {}

    #[Route('', name: 'api_prescriptions_index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $prescriptions = $this->prescriptionRepository->findAll();
        $data = [];
        
        foreach ($prescriptions as $prescription) {
            $data[] = [
                'id' => $prescription->getIdPrescription(),
                'dateUpload' => $prescription->getDateUpload()->format('Y-m-d H:i:s'),
                'fichier' => $prescription->getFichier(),
                'sphereOD' => $prescription->getSphereOD(),
                'cylindreOD' => $prescription->getCylindreOD(),
                'axeOD' => $prescription->getAxeOD(),
                'additionOD' => $prescription->getAdditionOD(),
                'sphereOG' => $prescription->getSphereOG(),
                'cylindreOG' => $prescription->getCylindreOG(),
                'axeOG' => $prescription->getAxeOG(),
                'additionOG' => $prescription->getAdditionOG(),
                'ecartPupillaire' => $prescription->getEcartPupillaire(),
                'statutValidation' => $prescription->getStatutValidation(),
                'commentaire' => $prescription->getCommentaire(),
                'client' => $prescription->getClient() ? $prescription->getClient()->getId() : null,
            ];
        }
        
        return new JsonResponse($data);
    }

    #[Route('/{id}', name: 'api_prescriptions_show', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $prescription = $this->prescriptionRepository->find($id);
        
        if (!$prescription) {
            return new JsonResponse(['error' => 'Prescription not found'], Response::HTTP_NOT_FOUND);
        }
        
        return new JsonResponse([
            'id' => $prescription->getIdPrescription(),
            'dateUpload' => $prescription->getDateUpload()->format('Y-m-d H:i:s'),
            'fichier' => $prescription->getFichier(),
            'sphereOD' => $prescription->getSphereOD(),
            'cylindreOD' => $prescription->getCylindreOD(),
            'axeOD' => $prescription->getAxeOD(),
            'additionOD' => $prescription->getAdditionOD(),
            'sphereOG' => $prescription->getSphereOG(),
            'cylindreOG' => $prescription->getCylindreOG(),
            'axeOG' => $prescription->getAxeOG(),
            'additionOG' => $prescription->getAdditionOG(),
            'ecartPupillaire' => $prescription->getEcartPupillaire(),
            'statutValidation' => $prescription->getStatutValidation(),
            'commentaire' => $prescription->getCommentaire(),
            'client' => $prescription->getClient() ? $prescription->getClient()->getId() : null,
        ]);
    }

    #[Route('', name: 'api_prescriptions_create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        
        $prescription = new Prescription();
        $prescription->setFichier($data['fichier']);
        $prescription->setSphereOD($data['sphereOD'] ?? null);
        $prescription->setCylindreOD($data['cylindreOD'] ?? null);
        $prescription->setAxeOD($data['axeOD'] ?? null);
        $prescription->setAdditionOD($data['additionOD'] ?? null);
        $prescription->setSphereOG($data['sphereOG'] ?? null);
        $prescription->setCylindreOG($data['cylindreOG'] ?? null);
        $prescription->setAxeOG($data['axeOG'] ?? null);
        $prescription->setAdditionOG($data['additionOG'] ?? null);
        $prescription->setEcartPupillaire($data['ecartPupillaire'] ?? null);
        $prescription->setStatutValidation($data['statutValidation'] ?? 'en_attente');
        $prescription->setCommentaire($data['commentaire'] ?? null);
        
        $this->entityManager->persist($prescription);
        $this->entityManager->flush();
        
        return new JsonResponse([
            'id' => $prescription->getIdPrescription(),
            'message' => 'Prescription created successfully'
        ], Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'api_prescriptions_update', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $prescription = $this->prescriptionRepository->find($id);
        
        if (!$prescription) {
            return new JsonResponse(['error' => 'Prescription not found'], Response::HTTP_NOT_FOUND);
        }
        
        $data = json_decode($request->getContent(), true);
        
        if (isset($data['fichier'])) $prescription->setFichier($data['fichier']);
        if (isset($data['sphereOD'])) $prescription->setSphereOD($data['sphereOD']);
        if (isset($data['cylindreOD'])) $prescription->setCylindreOD($data['cylindreOD']);
        if (isset($data['axeOD'])) $prescription->setAxeOD($data['axeOD']);
        if (isset($data['additionOD'])) $prescription->setAdditionOD($data['additionOD']);
        if (isset($data['sphereOG'])) $prescription->setSphereOG($data['sphereOG']);
        if (isset($data['cylindreOG'])) $prescription->setCylindreOG($data['cylindreOG']);
        if (isset($data['axeOG'])) $prescription->setAxeOG($data['axeOG']);
        if (isset($data['additionOG'])) $prescription->setAdditionOG($data['additionOG']);
        if (isset($data['ecartPupillaire'])) $prescription->setEcartPupillaire($data['ecartPupillaire']);
        if (isset($data['statutValidation'])) $prescription->setStatutValidation($data['statutValidation']);
        if (isset($data['commentaire'])) $prescription->setCommentaire($data['commentaire']);
        
        $this->entityManager->flush();
        
        return new JsonResponse(['message' => 'Prescription updated successfully']);
    }

    #[Route('/{id}', name: 'api_prescriptions_delete', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $prescription = $this->prescriptionRepository->find($id);
        
        if (!$prescription) {
            return new JsonResponse(['error' => 'Prescription not found'], Response::HTTP_NOT_FOUND);
        }
        
        $this->entityManager->remove($prescription);
        $this->entityManager->flush();
        
        return new JsonResponse(['message' => 'Prescription deleted successfully']);
    }

    #[Route('/{id}/validate', name: 'api_prescriptions_validate', methods: ['POST'])]
    public function validate(int $id): JsonResponse
    {
        $prescription = $this->prescriptionRepository->find($id);
        
        if (!$prescription) {
            return new JsonResponse(['error' => 'Prescription not found'], Response::HTTP_NOT_FOUND);
        }
        
        $prescription->valider();
        $this->entityManager->flush();
        
        return new JsonResponse(['message' => 'Prescription validated successfully']);
    }

    #[Route('/{id}/reject', name: 'api_prescriptions_reject', methods: ['POST'])]
    public function reject(int $id, Request $request): JsonResponse
    {
        $prescription = $this->prescriptionRepository->find($id);
        
        if (!$prescription) {
            return new JsonResponse(['error' => 'Prescription not found'], Response::HTTP_NOT_FOUND);
        }
        
        $data = json_decode($request->getContent(), true);
        if (isset($data['commentaire'])) {
            $prescription->setCommentaire($data['commentaire']);
        }
        
        $prescription->refuser();
        $this->entityManager->flush();
        
        return new JsonResponse(['message' => 'Prescription rejected successfully']);
    }
}
