<?php

namespace App\Controller;

use App\Entity\Author;
use App\Form\AuthorType;
use App\Repository\AuthorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/author')]
class AuthorController extends AbstractController
{
    // Method to list all authors
    #[Route('/list', name: 'author_list')]
    public function listAuthors(AuthorRepository $repository): Response
    {
        $authors = $repository->findAll();
        
        return $this->render('author/list.html.twig', [
            'authors' => $authors,
        ]);
    }

    // Method to add author with static data (without form)
    #[Route('/add-static', name: 'author_add_static')]
    public function addStaticAuthor(EntityManagerInterface $em): Response
    {
        $author = new Author();
        $author->setUsername('Victor Hugo');
        $author->setEmail('victor.hugo@example.com');

        $em->persist($author);
        $em->flush();

        $this->addFlash('success', 'Author added successfully!');
        
        return $this->redirectToRoute('author_list');
    }

    // Method to add author with form
    #[Route('/add', name: 'author_add')]
    public function addAuthor(Request $request, EntityManagerInterface $em): Response
    {
        $author = new Author();
        $form = $this->createForm(AuthorType::class, $author);
        
        $form->handleRequest($request);
        
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($author);
            $em->flush();
            
            $this->addFlash('success', 'Author added successfully!');
            return $this->redirectToRoute('author_list');
        }

        return $this->render('author/add.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    // Method to edit author
    #[Route('/edit/{id}', name: 'author_edit')]
    public function editAuthor(Author $author, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(AuthorType::class, $author);
        
        $form->handleRequest($request);
        
        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            
            $this->addFlash('success', 'Author updated successfully!');
            return $this->redirectToRoute('author_list');
        }

        return $this->render('author/edit.html.twig', [
            'form' => $form->createView(),
            'author' => $author,
        ]);
    }

    // Method to delete author
    #[Route('/delete/{id}', name: 'author_delete')]
    public function deleteAuthor(Author $author, EntityManagerInterface $em): Response
    {
        $em->remove($author);
        $em->flush();
        
        $this->addFlash('success', 'Author deleted successfully!');
        return $this->redirectToRoute('author_list');
    }
}