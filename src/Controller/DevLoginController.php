<?php

namespace SportOase\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DevLoginController extends AbstractController
{
    #[Route('/dev/login', name: 'dev_login_page')]
    public function loginPage(): Response
    {
        // Nur im Dev-Mode verfügbar
        if ($_ENV['DEV_MODE'] !== 'true' || $_ENV['ENABLE_SSO'] !== 'false') {
            throw $this->createAccessDeniedException('Dev-Login ist nur im Entwicklungsmodus verfügbar');
        }

        return $this->render('dev/login.html.twig');
    }

    #[Route('/dev/login', name: 'dev_login', methods: ['POST'])]
    public function login(): Response
    {
        // Die eigentliche Authentifizierung übernimmt der DevAuthenticator
        return $this->redirectToRoute('sportoase_dashboard');
    }
}
