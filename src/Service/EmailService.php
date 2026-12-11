<?php

namespace App\Service;

use App\Repository\UserRepository;

use App\Entity\User;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class EmailService
{
    public function __construct(
        private readonly MailerInterface $mailer
    ) {}

    public function sendEmail(User $user) : array
    {

        $email = new TemplatedEmail()
            ->from('hello@example.com')
            ->to($user->getEmail())
            //->cc('cc@example.com')
            //->bcc('bcc@example.com')
            //->replyTo('fabien@example.com')
            //->priority(Email::PRIORITY_HIGH)
            ->subject('Time for Symfony Mailer!')
            ->htmlTemplate('email/modele/email.html.twig')
            ->context([
                'utilisateur' => $user->getFirstname(),
                'userEmail' => $user->getEmail()
            ]);
        try {
            $this->mailer->send($email);
            return ["type" => "success", "message" => "L'email' " . $user->getEmail() . " a été envoyé"];
        } catch (TransportExceptionInterface $t) {
            //traitement de l'exception
            return ["type" => "warning", "message" => "L'email' " . $user->getEmail() . " n'a pas été envoyé"];
        }
    }

    public function sendResetPasswordEmail(User $user, string $resetUrl): void
{
    $email = new TemplatedEmail()
        ->from('webapp@adrar.local')
        // TODO : destinataire = adresse du User
        ->to($user->getEmail())
        ->subject('Réinitialisation de votre mot de passe')
        // TODO : sélectionner emails/reset_password.html.twig
        ->htmlTemplate('email/reset_password.html.twig')
        ->context([
            'expediteur' => 'webapp@adrar.local',
            'destinataire' => $user->getEmail(),
            'resetUrl' => $resetUrl,
        ]);
        
        //dd($email);
        // TODO : transmettre le TemplatedEmail au MailerInterface injecté.
        $this->mailer->send($email);
}
}
