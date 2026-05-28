<?php

namespace App\Controller;

use App\Entity\Facture;
use App\Entity\Paiement;
use App\Repository\FactureRepository;
use App\Repository\PaiementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/comptabilite')]
class ComptabiliteController extends AbstractController
{

    // =====================================
    // DASHBOARD
    // =====================================

    #[Route('/dashboard', methods: ['GET'])]

    public function dashboard(
        FactureRepository $factureRepo,
        PaiementRepository $paiementRepo
    ): JsonResponse {

        $totalFactures = count($factureRepo->findAll());
        $facturesPayees = count($factureRepo->findBy(['statut' => 'payee']));
        $facturesNonPayees = count($factureRepo->findBy(['statut' => 'non_payee']));

        $totalRecettes = 0;
        $totalDepenses = 0;
        $paiements = $paiementRepo->findAll();

        foreach ($paiements as $paiement) {
            $montant = (float) $paiement->getMontant();
            if ($paiement->getStatut() === 'effectue') {
                $totalRecettes += $montant;
            }
        }

        return $this->json([
            'totalFactures' => $totalFactures,
            'facturesPayees' => $facturesPayees,
            'facturesNonPayees' => $facturesNonPayees,
            'totalRecettes' => $totalRecettes,
            'totalDepenses' => $totalDepenses,
            'nombrePaiements' => count($paiements)
        ]);
    }

    // =====================================
    // LISTE COMPTES (simulé avec paiements)
    // =====================================

    #[Route('/comptes', methods: ['GET'])]

    public function listComptes(
        PaiementRepository $repo
    ): JsonResponse {

        $paiements = $repo->findAll();

        $data = [];

        foreach ($paiements as $paiement) {
            $data[] = [
                'id' => $paiement->getId(),
                'reference' => $paiement->getReference(),
                'montant' => $paiement->getMontant(),
                'methode' => $paiement->getMethode(),
                'statut' => $paiement->getStatut(),
                'datePaiement' => $paiement->getDatePaiement()?->format('Y-m-d')
            ];
        }

        return $this->json([
            'comptes' => $data
        ]);
    }

    // =====================================
    // LISTE TRANSACTIONS (simulé avec paiements)
    // =====================================

    #[Route('/transactions', methods: ['GET'])]

    public function listTransactions(
        PaiementRepository $repo,
        Request $request
    ): JsonResponse {

        $statut = $request->query->get('statut');

        if ($statut) {
            $paiements = $repo->findBy(['statut' => $statut]);
        } else {
            $paiements = $repo->findAll();
        }

        $data = [];

        foreach ($paiements as $paiement) {
            $data[] = [
                'id' => $paiement->getId(),
                'reference' => $paiement->getReference(),
                'montant' => $paiement->getMontant(),
                'type' => 'recette',
                'statut' => $paiement->getStatut(),
                'description' => 'Paiement',
                'dateTransaction' => $paiement->getDatePaiement()?->format('Y-m-d H:i:s'),
                'facture' => [
                    'id' => $paiement->getFacture()?->getId(),
                    'numeroFacture' => $paiement->getFacture()?->getNumeroFacture()
                ]
            ];
        }

        return $this->json([
            'transactions' => $data
        ]);
    }

    // =====================================
    // LISTE FACTURES
    // =====================================

    #[Route('/factures', methods: ['GET'])]

    public function listFactures(
        FactureRepository $repo,
        Request $request
    ): JsonResponse {

        $clientId = $request->query->get('client');
        $statut = $request->query->get('statut');

        if ($clientId) {
            $factures = $repo->findByClient((int) $clientId);
        } elseif ($statut) {
            $factures = $repo->findByStatut($statut);
        } else {
            $factures = $repo->findAll();
        }

        $data = [];

        foreach ($factures as $facture) {
            $data[] = [
                'id' => $facture->getId(),
                'numeroFacture' => $facture->getNumeroFacture(),
                'dateFacture' => $facture->getDateFacture()->format('Y-m-d'),
                'dateEcheance' => $facture->getDateEcheance()?->format('Y-m-d'),
                'montantHT' => $facture->getMontantHT(),
                'montantTTC' => $facture->getMontantTTC(),
                'montantTVA' => $facture->getMontantTVA(),
                'tauxTVA' => $facture->getTauxTVA(),
                'statut' => $facture->getStatut(),
                'typeFacture' => $facture->getTypeFacture(),
                'client' => [
                    'id' => $facture->getClient()?->getId(),
                    'nom' => $facture->getClient()?->getNom()
                ],
                'commande' => [
                    'id' => $facture->getCommande()?->getId(),
                    'reference' => $facture->getCommande()?->getReference()
                ]
            ];
        }

        return $this->json([
            'factures' => $data
        ]);
    }

    // =====================================
    // CREER FACTURE
    // =====================================

    #[Route('/factures', methods: ['POST'])]

    public function createFacture(
        Request $request,
        EntityManagerInterface $em
    ): JsonResponse {

        $data = json_decode($request->getContent(), true);

        $facture = new Facture();

        $facture->setMontantHT((string) ($data['montantHT'] ?? 0));
        $facture->setTauxTVA($data['tauxTVA'] ?? '19.00');
        $facture->setTypeFacture($data['typeFacture'] ?? 'vente');
        $facture->setStatut($data['statut'] ?? 'non_payee');
        $facture->setNotes($data['notes'] ?? null);

        if (!empty($data['dateEcheance'])) {
            $facture->setDateEcheance(new \DateTimeImmutable($data['dateEcheance']));
        }

        $facture->calculerMontants();

        $em->persist($facture);
        $em->flush();

        return $this->json([
            'message' => 'Facture créée',
            'id' => $facture->getId(),
            'numeroFacture' => $facture->getNumeroFacture()
        ], 201);
    }

    // =====================================
    // DETAILS FACTURE
    // =====================================

    #[Route('/factures/{id}', methods: ['GET'])]

    public function showFacture(
        Facture $facture
    ): JsonResponse {

        return $this->json([
            'id' => $facture->getId(),
            'numeroFacture' => $facture->getNumeroFacture(),
            'dateFacture' => $facture->getDateFacture()->format('Y-m-d'),
            'dateEcheance' => $facture->getDateEcheance()?->format('Y-m-d'),
            'montantHT' => $facture->getMontantHT(),
            'montantTTC' => $facture->getMontantTTC(),
            'montantTVA' => $facture->getMontantTVA(),
            'tauxTVA' => $facture->getTauxTVA(),
            'statut' => $facture->getStatut(),
            'typeFacture' => $facture->getTypeFacture(),
            'notes' => $facture->getNotes(),
            'client' => [
                'id' => $facture->getClient()?->getId(),
                'nom' => $facture->getClient()?->getNom()
            ],
            'commande' => [
                'id' => $facture->getCommande()?->getId(),
                'reference' => $facture->getCommande()?->getReference()
            ]
        ]);
    }

    // =====================================
    // MODIFIER FACTURE
    // =====================================

    #[Route('/factures/{id}', methods: ['PUT'])]

    public function updateFacture(
        Request $request,
        Facture $facture,
        EntityManagerInterface $em
    ): JsonResponse {

        $data = json_decode($request->getContent(), true);

        $facture->setMontantHT($data['montantHT'] ?? $facture->getMontantHT());
        $facture->setTauxTVA($data['tauxTVA'] ?? $facture->getTauxTVA());
        $facture->setStatut($data['statut'] ?? $facture->getStatut());
        $facture->setTypeFacture($data['typeFacture'] ?? $facture->getTypeFacture());
        $facture->setNotes($data['notes'] ?? $facture->getNotes());

        if (!empty($data['dateEcheance'])) {
            $facture->setDateEcheance(new \DateTimeImmutable($data['dateEcheance']));
        }

        $facture->calculerMontants();
        $facture->setUpdatedAt(new \DateTimeImmutable());

        $em->flush();

        return $this->json([
            'message' => 'Facture modifiée'
        ]);
    }





}
