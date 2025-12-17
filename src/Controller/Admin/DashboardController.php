<?php

namespace App\Controller\Admin;

use App\Entity\Inventory;
use App\Entity\User;
use App\Entity\UserOrder;
use App\Entity\Visit;
use App\Kernel;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function __construct(
        private readonly RequestStack $requestStack,
    ) {
    }

    #[\Override]
    public function index(): Response
    {
        return $this->render('admin/dashboard.html.twig');
    }

    #[\Override]
    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Dashboard');
    }

    #[\Override]
    public function configureMenuItems(): iterable
    {
        // Find icons at https://fontawesome.com/v5/search?m=free&s=solid
        yield MenuItem::linkToRoute('Return To Site', 'fa fa-home', 'app_return');

        if ($this->isGranted('ROLE_STUWRK')) {
            yield MenuItem::section('Edit', 'fas fa-pen');
            yield MenuItem::linkToCrud('Visit', 'fas fa-user-clock', Visit::class);
            yield MenuItem::linkToCrud('Inventory', 'fas fa-warehouse', Inventory::class);
            yield MenuItem::linkToCrud('Order', 'fas fa-shopping-cart', UserOrder::class);
        }
        if ($this->isGranted('ROLE_SUPERVISOR')) {
            yield MenuItem::linkToCrud('User', 'fas fa-user', User::class);
        }

        yield MenuItem::section('Reports', 'fas fa-print');
        yield MenuItem::linkToRoute('Site Info', 'fas fa-wrench', 'admin_site_info');
    }

    #[Route('/admin/reports/site-info', name: 'admin_site_info')]
    public function reportSiteInfo(): Response
    {
        return $this->render('admin/site-info.html.twig', [
            'content' => [
                'version' => [
                    'php' => phpversion(),
                    'symfony' => Kernel::VERSION,
                    'web' => $this->requestStack->getCurrentRequest()
                        ->server->get('SERVER_SOFTWARE'),
                ],
            ],
        ]);
    }
}
