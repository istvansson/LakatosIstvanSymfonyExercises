<?php

namespace App\Controller;

use App\Entity\Book;
use App\Repository\BookRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
#[Route('/api/books')]
class BookController extends AbstractController
{
    // 1. GET ALL BOOKS
    #[Route('', name: 'api_books_get', methods: ['GET'])]
    public function index(BookRepository $bookRepository): JsonResponse
    {
        $books = $bookRepository->findAll();
        $data = [];

        foreach ($books as $book) {
            $data[] = [
                'id' => $book->getId(),
                'title' => $book->getTitle(),
                'author' => $book->getAuthor(),
                'price' => $book->getPrice(),
            ];
        }

        return new JsonResponse($data, Response::HTTP_OK);
    }

    // 2. CREATE A BOOK (POST)
    #[Route('', name: 'api_books_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $book = new Book();
        $book->setTitle($request->request->get('title'));
        $book->setAuthor($request->request->get('author'));
        $book->setPrice((float) $request->request->get('price'));

        $em->persist($book);
        $em->flush();

        return new JsonResponse(['status' => 'Book created!'], Response::HTTP_CREATED);
    }

    // 3. UPDATE A BOOK (POST/PUT)
    #[Route('/{id}', name: 'api_books_update', methods: ['POST', 'PUT'])]
    public function update(int $id, Request $request, BookRepository $bookRepository, EntityManagerInterface $em): JsonResponse
    {
        $book = $bookRepository->find($id);

        if (!$book) {
            return new JsonResponse(['error' => 'Book not found'], Response::HTTP_NOT_FOUND);
        }

        $book->setTitle($request->request->get('title') ?? $book->getTitle());
        $book->setAuthor($request->request->get('author') ?? $book->getAuthor());
        $book->setPrice((float) $request->request->get('price') ?? $book->getPrice());

        $em->flush();

        return new JsonResponse(['status' => 'Book updated!'], Response::HTTP_OK);
    }

    // 4. DELETE A BOOK
    #[Route('/{id}', name: 'api_books_delete', methods: ['DELETE'])]
    public function delete(int $id, BookRepository $bookRepository, EntityManagerInterface $em): JsonResponse
    {
        $book = $bookRepository->find($id);

        if (!$book) {
            return new JsonResponse(['error' => 'Book not found'], Response::HTTP_NOT_FOUND);
        }

        $em->remove($book);
        $em->flush();

        return new JsonResponse(['status' => 'Book deleted!'], Response::HTTP_OK);
    }
}
?>