<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class PortfolioController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function home(): Response
    {
    
        return $this->render('portfolio/home.html.twig');
    }

    #[Route('/projects', name: 'app_projects')]
    public function projects(): Response
    {
        $projects = [
            [
                'title' => 'Site vitrine',
                'description' => 'Création d’un site vitrine avec Symfony',
                'technologies' => ['Symfony', 'Twig', 'CSS'],
            ],
            [
                'title' => 'Application ToDo',
                'description' => 'Gestion de tâches',
                'technologies' => ['PHP', 'MySQL'],
            ],
        ];

        return $this->render('portfolio/projects.html.twig', [
            'projects' => $projects,
        ]);
    }

    #[Route('/cv', name: 'app_cv')]
    public function cv(): Response
    {
        return $this->render('portfolio/cv.html.twig');
    }

    #[Route('/contact', name: 'app_contact')]
    public function contact(): Response
    {
        return $this->render('portfolio/contact.html.twig');
    }
}
