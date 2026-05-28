<?php

namespace App\Controller;

use App\Entity\Paiement;
use App\Repository\CommandeRepository;
use App\Repository\PaiementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/paiements')]
class PaiementController extends AbstractController
{
    public function __construct(
        private PaiementRepository $paiementRepository,
        private CommandeRepository $commandeRepository,
        private EntityManagerInterface $em
    ) {}

    // =====================================================
    // GET ALL PAYMENTS
    // =====================================================

    #[Route('', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $paiements =
            $this->paiementRepository->findAll();

        $data = [];

        foreach ($paiements as $p) {

            $data[] = [

                'id' => $p->getId(),

                'reference' => $p->getReference(),

                'montant' => $p->getMontant(),

                'modePaiement' => $p->getModePaiement(),

                'statut' => $p->getStatut(),

                'transactionId' => $p->getTransactionId(),

                'datePaiement' =>
                    $p->getDatePaiement()?->format('Y-m-d H:i:s'),

                'createdAt' =>
                    $p->getCreatedAt()?->format('Y-m-d H:i:s'),

                'commande' =>
                    $p->getCommande()?->getId()

            ];
        }

        return $this->json($data);
    }

    // =====================================================
    // GET ONE PAYMENT
    // =====================================================

    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $p =
            $this->paiementRepository->find($id);

        if (!$p) {

            return $this->json([
                'error' => 'Paiement not found'
            ], 404);
        }

        return $this->json([

            'id' => $p->getId(),

            'reference' => $p->getReference(),

            'montant' => $p->getMontant(),

            'modePaiement' => $p->getModePaiement(),

            'statut' => $p->getStatut(),

            'transactionId' => $p->getTransactionId(),

            'datePaiement' =>
                $p->getDatePaiement()?->format('Y-m-d H:i:s'),

            'createdAt' =>
                $p->getCreatedAt()?->format('Y-m-d H:i:s'),

            'commande' =>
                $p->getCommande()?->getId()

        ]);
    }

    // =====================================================
    // CREATE PAYMENT
    // =====================================================

    #[Route('', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data =
            json_decode(
                $request->getContent(),
                true
            );

        // =========================
        // VALIDATION
        // =========================

        if (!isset($data['commande'])) {

            return $this->json([
                'error' => 'commande required'
            ], 400);
        }

        $commande =
            $this->commandeRepository
                ->find($data['commande']);

        if (!$commande) {

            return $this->json([
                'error' => 'Commande not found'
            ], 404);
        }

        // =========================
        // CREATE
        // =========================

        $paiement = new Paiement();

        $paiement->setReference(

            'PAY-' . time()

        );

        $paiement->setMontant(

            $data['montant'] ?? 0

        );

        $paiement->setModePaiement(

            $data['modePaiement']
                ?? 'Cash'

        );

        $paiement->setStatut(

            $data['statut']
                ?? 'pending'

        );

        $paiement->setTransactionId(

            $data['transactionId']
                ?? null

        );

        $paiement->setDatePaiement(

            new \DateTimeImmutable()

        );

        $paiement->setCommande(

            $commande

        );

        $this->em->persist($paiement);

        $this->em->flush();

        return $this->json([

            'message' => 'Paiement created',

            'id' => $paiement->getId(),

            'reference' => $paiement->getReference()

        ], 201);
    }

    // =====================================================
    // UPDATE PAYMENT
    // =====================================================

    #[Route('/{id}', methods: ['PUT'])]
    public function update(
        int $id,
        Request $request
    ): JsonResponse
    {
        $paiement =
            $this->paiementRepository
                ->find($id);

        if (!$paiement) {

            return $this->json([
                'error' => 'Paiement not found'
            ], 404);
        }

        $data =
            json_decode(
                $request->getContent(),
                true
            );

        // =========================
        // UPDATE FIELDS
        // =========================

        if (isset($data['montant'])) {

            $paiement->setMontant(
                $data['montant']
            );
        }

        if (isset($data['modePaiement'])) {

            $paiement->setModePaiement(
                $data['modePaiement']
            );
        }

        if (isset($data['statut'])) {

            $paiement->setStatut(
                $data['statut']
            );
        }

        if (isset($data['transactionId'])) {

            $paiement->setTransactionId(
                $data['transactionId']
            );
        }

        $this->em->flush();

        return $this->json([

            'message' => 'Paiement updated'

        ]);
    }

    // =====================================================
    // DELETE PAYMENT
    // =====================================================

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $paiement =
            $this->paiementRepository
                ->find($id);

        if (!$paiement) {

            return $this->json([
                'error' => 'Paiement not found'
            ], 404);
        }

        $this->em->remove($paiement);

        $this->em->flush();

        return $this->json([

            'message' => 'Paiement deleted'

        ]);
    }
}