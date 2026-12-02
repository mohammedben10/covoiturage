<?php

namespace App\Controller\Admin;

use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function index(): Response
    {
        return parent::index();

        // Option 1. You can make your dashboard redirect to some common page of your backend
        //
        // return $this->redirectToRoute('admin_user_index');

        // Option 2. You can make your dashboard redirect to different pages depending on the user
        //
        // if ('jane' === $this->getUser()->getUsername()) {
        //     return $this->redirectToRoute('...');
        // }

        // Option 3. You can render some custom template to display a proper dashboard with widgets, etc.
        // (tip: it's easier if your template extends from @EasyAdmin/page/content.html.twig)
        //
        // return $this->render('some/path/my-dashboard.html.twig');
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Html');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Tableau de bord', 'fa fa-home');
        yield MenuItem::linkToCrud('Utilisateurs', 'fa fa-user', \App\Entity\User::class);
        yield MenuItem::linkToCrud('Villes', 'fa fa-city', \App\Entity\City::class);
        yield MenuItem::linkToCrud('Véhicules', 'fa fa-car', \App\Entity\Vehicle::class);
        yield MenuItem::linkToCrud('Trajets', 'fa fa-route', \App\Entity\Trip::class);
        yield MenuItem::linkToCrud('Étapes', 'fa fa-location-dot', \App\Entity\TripStop::class);
        yield MenuItem::linkToCrud('Réservations', 'fa fa-ticket', \App\Entity\Booking::class);
        yield MenuItem::linkToCrud('Avis', 'fa fa-star', \App\Entity\Review::class);
    }
}
