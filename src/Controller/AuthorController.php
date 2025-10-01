<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AuthorController extends AbstractController
{
    // --- Reusable data function ---
    private function getAuthors(): array
    {
        return [
            [
                'id' => 1,
                'picture' => '/images/Hugo.jpg',
                'username' => 'Victor Hugo',
                'email' => 'victor.hugo@gmail.com',
                'nb_books' => 100
            ],
            [
                'id' => 2,
                'picture' => '/images/shakespeare.jpg',
                'username' => 'William Shakespeare',
                'email' => 'william.shakespeare@gmail.com',
                'nb_books' => 200
            ],
            [
                'id' => 3,
                'picture' => '/images/Taha.jpg',
                'username' => 'Taha Hussein',
                'email' => 'taha.hussein@gmail.com',
                'nb_books' => 300
            ],
        ];
    }

    #[Route('/authors', name: 'app_authors')]
    public function listAuthors(): Response
    {
        $authors = $this->getAuthors();

        $totalAuthors = count($authors);

        $totalBooks = 0;
        foreach ($authors as $author) {
            $totalBooks += $author['nb_books'];
        }

        return $this->render('author/list.html.twig', [
            'authors' => $authors,
            'totalAuthors' => $totalAuthors,
            'totalBooks' => $totalBooks,
        ]);
    }

    #[Route('/author/details/{id}', name: 'author_details')]
    public function authorDetails(int $id): Response
    {
        $authors = $this->getAuthors();

        $author = null;
        foreach ($authors as $a) {
            if ($a['id'] === $id) {
                $author = $a;
                break;
            }
        }

        if (!$author) {
            throw $this->createNotFoundException("Author with ID $id not found.");
        }

        return $this->render('author/showauthor.html.twig', [
            'author' => $author
        ]);
    }
}
