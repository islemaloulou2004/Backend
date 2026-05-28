<?php

namespace App\Service;

use App\Entity\Notification;
use App\Entity\Utilisateur;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Address;
use Twig\Environment;

class NotificationService
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private MailerInterface $mailer,
        private Environment $twig
    ) {}

    /**
     * Envoyer une notification (in-app + email)
     */
    public function sendNotification(
        Utilisateur $utilisateur,
        string $titre,
        string $message,
        string $typeNotification,
        string $roleCible = 'CLIENT',
        ?string $lien = null,
        bool $sendEmail = true
    ): Notification {
        // Créer la notification in-app
        $notification = new Notification();
        $notification->setUtilisateur($utilisateur);
        $notification->setTitre($titre);
        $notification->setMessage($message);
        $notification->setTypeNotification($typeNotification);
        $notification->setCanal('app');
        $notification->setStatut('envoye');
        $notification->setRoleCible($roleCible);
        $notification->setLien($lien);
        $notification->setIsRead(false);

        $this->entityManager->persist($notification);
        $this->entityManager->flush();

        // Envoyer l'email si demandé et si l'utilisateur a un email
        if ($sendEmail && $utilisateur->getEmail()) {
            $this->sendEmailNotification(
                $utilisateur->getEmail(),
                $utilisateur->getNom() ?? 'Client',
                $titre,
                $message,
                $typeNotification
            );
        }

        return $notification;
    }

    /**
     * Envoyer un email de notification
     */
    private function sendEmailNotification(
        string $email,
        string $nom,
        string $titre,
        string $message,
        string $type
    ): void {
        try {
            $emailMessage = (new Email())
                ->from(new Address('noreply@multikart.com', 'Multikart'))
                ->to($email)
                ->subject($titre)
                ->html($this->twig->render('emails/notification.html.twig', [
                    'nom' => $nom,
                    'titre' => $titre,
                    'message' => $message,
                    'type' => $type
                ]));

            $this->mailer->send($emailMessage);
        } catch (\Exception $e) {
            // Log l'erreur mais ne pas bloquer le processus
            error_log('Erreur envoi email: ' . $e->getMessage());
        }
    }

    /**
     * Notification d'acceptation d'ordonnance
     */
    public function notifyPrescriptionAccepted(Utilisateur $utilisateur, int $prescriptionId): Notification
    {
        return $this->sendNotification(
            $utilisateur,
            'Ordonnance acceptée',
            'Votre ordonnance a été acceptée par l\'administrateur. Vous pouvez maintenant passer votre commande.',
            'ordonnance',
            'CLIENT',
            '/prescriptions',
            true
        );
    }

    /**
     * Notification de rejet d'ordonnance
     */
    public function notifyPrescriptionRejected(Utilisateur $utilisateur, string $motif): Notification
    {
        return $this->sendNotification(
            $utilisateur,
            'Ordonnance refusée',
            'Votre ordonnance a été refusée. Motif: ' . $motif,
            'ordonnance',
            'CLIENT',
            '/prescriptions',
            true
        );
    }

    /**
     * Notification d'acceptation de commande
     */
    public function notifyOrderAccepted(Utilisateur $utilisateur, string $reference): Notification
    {
        return $this->sendNotification(
            $utilisateur,
            'Commande acceptée',
            'Votre commande ' . $reference . ' a été acceptée et est en cours de préparation.',
            'commande',
            'CLIENT',
            '/order-details/' . $reference,
            true
        );
    }

    /**
     * Notification de rejet de commande
     */
    public function notifyOrderRejected(Utilisateur $utilisateur, string $reference, string $motif): Notification
    {
        return $this->sendNotification(
            $utilisateur,
            'Commande refusée',
            'Votre commande ' . $reference . ' a été refusée. Motif: ' . $motif,
            'commande',
            'CLIENT',
            '/order-details/' . $reference,
            true
        );
    }

    /**
     * Notification de réception de commande
     */
    public function notifyOrderReceived(Utilisateur $utilisateur, string $reference): Notification
    {
        return $this->sendNotification(
            $utilisateur,
            'Commande reçue',
            'Votre commande ' . $reference . ' a bien été reçue. Merci de votre confiance.',
            'commande',
            'CLIENT',
            '/order-details/' . $reference,
            true
        );
    }

    /**
     * Notification de mise à jour de statut de commande
     */
    public function notifyOrderStatusUpdate(Utilisateur $utilisateur, string $reference, string $statut): Notification
    {
        $messages = [
            'en_cours' => 'Votre commande est en cours de préparation.',
            'expediee' => 'Votre commande a été expédiée.',
            'livree' => 'Votre commande a été livrée.',
            'annulee' => 'Votre commande a été annulée.'
        ];

        $message = $messages[$statut] ?? 'Le statut de votre commande a été mis à jour.';

        return $this->sendNotification(
            $utilisateur,
            'Statut commande mis à jour',
            'Commande ' . $reference . ': ' . $message,
            'commande',
            'CLIENT',
            '/order-details/' . $reference,
            true
        );
    }
}
