<?php

namespace App\Controller;

use App\Form\ForgotPasswordType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Form\ResetPasswordType;
use App\Service\PasswordResetService;
use SymfonyCasts\Bundle\ResetPassword\Model\ResetPasswordRequestInterface;

class PasswordResetController extends AbstractController
{
    public function __construct(
        private readonly PasswordResetService $passwordResetService
    ) {}

    #[Route('/forgot-password', name: 'app_forgot_password', methods: ['GET', 'POST'])]
    public function request(Request $request): Response
    {
        $form = $this->createForm(ForgotPasswordType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $email = $form->getData()['email'];

            // TODO (étape 5) : appeler PasswordResetService.
            $this->passwordResetService->requestReset($email);
            return $this->redirectToRoute('app_forgot_password_sent');
        }

        return $this->render('security/forgot_password.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/forgot-password/sent', name: 'app_forgot_password_sent', methods: ['GET'])]
    public function sent(): Response
    {
        return $this->render('security/forgot_password_sent.html.twig');
    }

    #[Route('/reset-password/link/{token}', name: 'app_reset_password_link', methods: ['GET'])]
    public function link(string $token, Request $request): Response
    {
        $request->getSession()->set('password_reset_token', $token);
        $response = $this->redirectToRoute('app_reset_password');
        $response->headers->set('Referrer-Policy', 'no-referrer');
        $response->headers->set('Cache-Control', 'no-store');

        return $response;
    }

    #[Route('/reset-password', name: 'app_reset_password', methods: ['GET', 'POST'])]
    public function reset(Request $request): Response
    {
        $session = $request->getSession();
        $token = $session->get('password_reset_token');

        try {
            if (!is_string($token) || $token === '') {
                return $this->redirectToRoute('app_forgot_password');
            }

            $passwordResetService->validateToken($token);

            $form = $this->createForm(ResetPasswordType::class);
            $form->handleRequest($request);

            if ($form->isSubmitted() && $form->isValid()) {
                $plainPassword = $form->getData()['plainPassword'];
                // TODO : appeler resetPassword() avec le jeton et le mot de passe.
                // TODO : retirer password_reset_token de la session.
                // TODO : rediriger vers app_login (sans connexion automatique).
            }

            $response = $this->render('security/reset_password.html.twig', [
                'form' => $form->createView(),
            ]);
            $response->headers->set('Referrer-Policy', 'no-referrer');
            $response->headers->set('Cache-Control', 'no-store');
            return $response;
        } catch (ResetPasswordExceptionInterface) {
            $session->remove('password_reset_token');
            // TODO : message générique « Lien invalide ou expiré » via flash si pris en charge.
            return $this->redirectToRoute('app_forgot_password');
        }
    }
}
