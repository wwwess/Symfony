<?php

namespace App\Controller;

use App\Entity\Book;
use App\Form\BookType;
use App\Repository\AuthorRepository;
use App\Repository\BookRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/book')]
class BookController extends AbstractController
{
    // Method to list all published books
    #[Route('/list', name: 'book_list')]
    public function listBooks(BookRepository $repository): Response
    {
        // Get only published books
        $books = $repository->findBy(['enabled' => true]);
        
        // Count published and unpublished books
        $publishedCount = $repository->count(['enabled' => true]);
        $unpublishedCount = $repository->count(['enabled' => false]);
        
        return $this->render('book/list.html.twig', [
            'books' => $books,
            'publishedCount' => $publishedCount,
            'unpublishedCount' => $unpublishedCount,
        ]);
    }

    // Method to add a book
    #[Route('/add', name: 'book_add')]
    public function addBook(Request $request, EntityManagerInterface $em): Response
    {
        $book = new Book();
        $form = $this->createForm(BookType::class, $book);
        
        $form->handleRequest($request);
        
        if ($form->isSubmitted() && $form->isValid()) {
            // Set published to true by default
            $book->setEnabled(true);
            
            // Increment nb_books for the author
            $author = $book->getAuthor();
            if ($author) {
                $author->setNbBooks($author->getNbBooks() + 1);
            }
            
            $em->persist($book);
            $em->flush();
            
            $this->addFlash('success', 'Book added successfully!');
            return $this->redirectToRoute('book_list');
        }

        return $this->render('book/add.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    // Method to edit a book
    #[Route('/edit/{id}', name: 'book_edit')]
    public function editBook(Book $book, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(BookType::class, $book);
        
        $form->handleRequest($request);
        
        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            
            $this->addFlash('success', 'Book updated successfully!');
            return $this->redirectToRoute('book_list');
        }

        return $this->render('book/edit.html.twig', [
            'form' => $form->createView(),
            'book' => $book,
        ]);
    }

    // Method to delete a book
    #[Route('/delete/{id}', name: 'book_delete')]
    public function deleteBook(Book $book, EntityManagerInterface $em): Response
    {
        // Decrement nb_books for the author
        $author = $book->getAuthor();
        if ($author) {
            $author->setNbBooks($author->getNbBooks() - 1);
        }
        
        $em->remove($book);
        $em->flush();
        
        $this->addFlash('success', 'Book deleted successfully!');
        return $this->redirectToRoute('book_list');
    }

    // Method to show book details
    #[Route('/show/{id}', name: 'book_show')]
    public function showBook(Book $book): Response
    {
        return $this->render('book/show.html.twig', [
            'book' => $book,
        ]);
    }

    // Method to delete authors with zero books
    #[Route('/cleanup-authors', name: 'author_cleanup')]
    public function cleanupAuthors(AuthorRepository $authorRepo, EntityManagerInterface $em): Response
    {
        $authors = $authorRepo->findBy(['nbBooks' => 0]);
        
        foreach ($authors as $author) {
            $em->remove($author);
        }
        
        $em->flush();
        
        $this->addFlash('success', count($authors) . ' author(s) with zero books deleted!');
        return $this->redirectToRoute('author_list');
    }
}