<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BlogController extends AbstractController
{
    #[Route('/blog', name: 'blog_list')]
    public function list(): Response
    {
        $posts = [
            [
                'id' => 1,
                'title' => 'Premier article',
                'author' => 'Julia',
                'content' => 'Contenu long du premier article pour tester Twig et les filtres...',
                'publishedAt' => new \DateTimeImmutable('-2 days'),
            ],
            [
                'id' => 2,
                'title' => 'Symfony et Twig',
                'author' => 'Julia',
                'content' => 'Twig est un moteur de templates très pratique pour afficher des données...',
                'publishedAt' => new \DateTimeImmutable('-10 days'),
            ],
            [
                'id' => 3,
                'title' => 'Routage propre',
                'author' => 'Julia',
                'content' => 'Les routes peuvent être définies avec des attributs PHP 8, c’est très lisible...',
                'publishedAt' => new \DateTimeImmutable('now'),
            ],
        ];

        return $this->render('blog/list.html.twig', [
            'posts' => $posts,
        ]);
    }

    #[Route('/blog/{id}', name: 'blog_show', requirements: ['id' => '\d+'])]
        public function show(int $id): Response
    {
        $posts = [
            1 => [
                'id' => 1,
                'title' => 'Premier article',
                'author' => 'Julia',
                'content' => 'Contenu long du premier article...',
                'publishedAt' => new \DateTimeImmutable('-2 days'),
            ],
            2 => [
                'id' => 2,
                'title' => 'Symfony et Twig',
                'author' => 'Julia',
                'content' => 'Twig est un moteur de templates...',
                'publishedAt' => new \DateTimeImmutable('-10 days'),
            ],
            3 => [
                'id' => 3,
                'title' => 'Routage propre',
                'author' => 'Julia',
                'content' => 'Les routes peuvent être définies avec des attributs...',
                'publishedAt' => new \DateTimeImmutable('now'),
            ],
        ];

        if (!isset($posts[$id])) {
            throw $this->createNotFoundException('Article introuvable');
        }

        return $this->render('blog/show.html.twig', [
            'post' => $posts[$id],
        ]);
    }

    #[Route('/api/posts', name: 'api_posts')]
        public function apiPosts(): Response
    {
        return $this->json([
            ['id' => 1, 'title' => 'Premier article'],
            ['id' => 2, 'title' => 'Symfony et Twig'],
        ]);
    }

    #[Route('/api/posts/{id}', name: 'api_post')]
        public function apiPost(int $id): Response
    {
        if ($id !== 1) {
            return $this->json(['error' => 'Not found'], 404);
        }

        return $this->json(['id' => 1, 'title' => 'Premier article']);
    }
}
