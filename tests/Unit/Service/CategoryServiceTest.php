<?php

namespace App\Tests\Unit\Entity;

use PHPUnit\Framework\TestCase;
use App\Entity\Book;
use App\Entity\Category;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\CategoryRepository;
use App\Service\BookService;

class CategoryServiceTest extends TestCase
{
    public function testGetAllCategory(): void 
    // Arrange 
    $category = (new Category())->setName("test");

}