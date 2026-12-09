<?php

namespace App\Controller\Admin;

use App\Entity\Category;
use App\Entity\ProfilIcon;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Response;
use App\Service\StatisticsService;
#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{

    public function __construct(
        private readonly StatisticsService $statistics
    ) {}

    public function index(): Response
    {
        $dashboardStats = $this->statistics->getDashboardStats();
        
        return $this->render('admin/dashboard.html.twig', [
            'stats' => $dashboardStats,
        ]);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Webapp');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');
        yield MenuItem::linkTo(BookCrudController::class, 'book', 'fa-solid fa-book');
        yield MenuItem::linkTo(CategoryCrudController::class, 'categories', 'fa-solid fa-tag');
        yield MenuItem::linkTo(UserCrudController::class, 'users', 'fa-solid fa-user');
        yield MenuItem::linkTo(ProfilIconCrudController::class, 'profilIcon', 'fa-solid fa-user');
    }
}
