<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AuthPageController extends AbstractController
{
    #[Route('/login', name: 'login_page', methods: ['GET'])]
    public function login(): Response
    {
        return $this->render('auth/login.html.twig');
    }

    #[Route('/register', name: 'register_page', methods: ['GET'])]
    public function register(): Response
    {
        return $this->render('auth/register.html.twig');
    }
}