<?php

namespace App\Service;

use App\Entity\Paiement;
use App\Repository\CommandeRepository;
use Doctrine\ORM\EntityManagerInterface;

class PaiementService
{
    public function __construct(
        private CommandeRepository $commandeRepository,
        private EntityManagerInterface $em
    ) {}

    public function payerCommande(int $commandeId, string $mode = 'carte'): Paiement
    {
        $commande = $this->commandeRepository->find($commandeId);

        if (!$commande) {
            throw new \Exception('Commande introuvable');
        }

        if ($commande->getStatutCommande() === 'payee') {
            throw new \Exception('Commande déjà payée');
        }

        if ((float)$commande->getMontantTotal() <= 0) {
            throw new \Exception('Commande invalide');
        }

        $paiement = new Paiement();
        $paiement->setCommande($commande);
        $paiement->setMontant((float)$commande->getMontantTotal());
        $paiement->setModePaiement($mode);

        // mise à jour statut commande
        $commande->setStatutCommande('payee');

        $this->em->persist($paiement);
        $this->em->flush();

        return $paiement;
    }
}