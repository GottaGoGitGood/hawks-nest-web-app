<?php

namespace App\Controller\Admin;

use App\Entity\Inventory;
use App\Entity\OrderLineItem;
use App\Entity\User;
use App\Entity\Visit;
use App\Entity\Order;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    #[\Override]
    public function index(): Response
    {
        return $this->render('dashboard.html.twig');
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
        if ($this->isGranted('ROLE_STUWRK')) {
            yield MenuItem::linkToCrud('Visit', 'fas fa-user-clock', Visit::class);
            yield MenuItem::linkToCrud('Inventory', 'fas fa-warehouse', Inventory::class);
            yield MenuItem::linkToCrud('Orders', 'fas fa-shopping-cart', Order::class);
            yield MenuItem::linkToCrud('Order Line Item', 'fas fa-boxes', OrderLineItem::class);

        }

if ($this->isGranted('ROLE_ADMIN')) {
    yield MenuItem::linkToCrud('Orders', 'fas fa-shopping-cart', Order::class);
}


        if ($this->isGranted('ROLE_SUPERVISOR')) {
            yield MenuItem::linkToCrud('User', 'fas fa-user', User::class);
        }
        yield MenuItem::linkToRoute('Return To Site', 'fa fa-home', 'app_return');
        // yield MenuItem::linkToCrud('The Label', 'fas fa-list', EntityClass::class);
    }
}
