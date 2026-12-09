<?php

namespace App\Service;

use App\DTO\DashboardStatsDTO;
use App\Repository\BookRepository;
use App\Repository\CategoryRepository;
use App\Repository\UserRepository;

class StatisticsService
{
    public function __construct(
        private readonly BookRepository $bookRepository,
        private readonly CategoryRepository $categoryRepository,
        private readonly UserRepository $userRepository,
    ) {}

    public function getDashboardStats(): DashboardStatsDTO
    {
        $totalBooks = $this->bookRepository->countBooks();
        $reservedBooks = $this->bookRepository->countReservedBooks();
        $unreservedBooks = $this->bookRepository->countUnreservedBooks();
        $totalReservations = $this->bookRepository->countReservations();
        $totalUsers = $this->userRepository->countUser();
        $totalCategories = $this->categoryRepository->countCategories();
        $booksByCategory = $this->bookRepository->countBooksByCategory();
        $topReservedBooks = $this->bookRepository->findTopReservedBooks();

        // TODO : calculer le taux, y compris si $totalBooks vaut 0.
        if ($totalBooks === 0) {
            $reservationRate = 0.0;
        } else {
            $reservationRate = ($reservedBooks / $totalBooks) * 100;
        }
        
        $booksData = array_map( function ($row){
            return [
                'id' => $row[0]->getId(),
                'title' => (string) $row[0]->getTitle(),
                'total' => (int) $row['total_reservation']
            ];
        },$topReservedBooks);

        $categoriesData = array_map(function ($row){
            return [
                'category' => (string) $row['category'],
                'total' => (int) $row['total']
            ];
        },$booksByCategory);

        return new DashboardStatsDTO(
            $totalBooks,
            $reservedBooks,
            $unreservedBooks,
            $totalReservations,
            $totalUsers,
            $totalCategories,
            $reservationRate,
            $categoriesData,
            $booksData
        );
        // TODO : récupérer les autres indicateurs et normaliser les tableaux.
        // TODO : construire et retourner le DTO (arguments nommés conseillés).
    }
}
