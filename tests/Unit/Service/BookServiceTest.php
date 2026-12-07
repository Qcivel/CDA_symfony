<?php

namespace App\Tests\Unit\Entity;

use PHPUnit\Framework\TestCase;
use App\Entity\Book;
use App\Entity\Category;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\BookRepository;
use App\Service\BookService;

class BookServiceTest extends TestCase
{
    public function testGetBookByIdReturnGoodValue(): void
    {
        // Arrange
        $book = (new Book())->setTitle('Dune');
        $books2 =  (new Book())->setTitle('Alien');

        //Simuler le Book Repository
        $repository = $this->createStub(BookRepository::class);
        //Simuler l'appel de la méthode find -> $book qu'elle doit retourner
        $repository->method('find')->willReturn($book);

        //simuler Entity manage 
        $em = $this->createStub(EntityManagerInterface::class);
        $em->method('persist');
        $em->method('flush');


        $bookService = new BookService($repository, $em);


        $bookActual = $bookService->saveBook($book);


        self::assertSame($book, $bookActual);


        //Instancier un BookService
        $service = new BookService($repository, $em);

        // Act
        $actual = $service->getBookById(42);

        // Assert
        self::assertSame($book, $actual);
    }

    public function testGetBookByIdReturnNull(): void
    {
        //Simuler le Book Repository
        $repository = $this->createStub(BookRepository::class);
        //Simuler l'appel de la méthode find -> $book qu'elle doit retourner
        $repository->method('find')->willReturn(null);

        //simuler Entity manage 
        $em = $this->createStub(EntityManagerInterface::class);
        
        $em->method('find');

        //Instancier un BookService
        $service = new BookService($repository, $em);

        // Act
        $actual = $service->getBookById(404);

        // Assert
        self::assertNull($actual);
    }

    
}
