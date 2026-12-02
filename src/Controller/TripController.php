<?php

namespace App\Controller;

use App\Entity\Trip;
use App\Entity\TripStop;
use App\Repository\CityRepository;
use App\Repository\TripRepository;
use App\Service\AvailabilityService;
use App\Service\BookingService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class TripController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        Request $request,
        CityRepository $cityRepo,
        TripRepository $tripRepo,
        EntityManagerInterface $em
    ): Response {
        $from = $cityRepo->find($request->query->getInt('from'));
        $to = $cityRepo->find($request->query->getInt('to'));
        $date = (string) $request->query->get('date', '');
        $results = [];
        $searched = false;

        if ($from && $to && $date !== '' && $from !== $to) {
            $searched = true;
            try {
                $day = new \DateTimeImmutable($date);
            } catch (\Exception) {
                $day = null;
            }

            foreach ($day ? $tripRepo->search($from, $to, $day) : [] as $trip) {
                $fromStop = $toStop = null;
                // On utilise l'EntityManager au lieu du Repository manquant
                foreach ($em->getRepository(TripStop::class)->findBy(['trip' => $trip], ['stopOrder' => 'ASC']) as $stop) {
                    if ($stop->getCity() === $from) { $fromStop = $stop; }
                    if ($stop->getCity() === $to) { $toStop = $stop; }
                }
                
                // Sécurité pour éviter une erreur si une étape n'est pas trouvée
                if ($fromStop && $toStop) {
                    $results[] = [
                        'trip' => $trip,
                        'fromStop' => $fromStop,
                        'toStop' => $toStop,
                        'price' => number_format((float) $toStop->getPriceFromStart() - (float) $fromStop->getPriceFromStart(), 2, '.', ''),
                    ];
                }
            }
        }

        return $this->render('home/index.html.twig', [
            'cities' => $cityRepo->findBy([], ['name' => 'ASC']),
            'from' => $from,
            'to' => $to,
            'date' => $date,
            'results' => $results,
            'searched' => $searched,
        ]);
    }

    #[Route('/reserver/{id}', name: 'app_book_trip', requirements: ['id' => '\d+'])]
    public function book(
        Trip $trip, 
        Request $request, 
        AvailabilityService $availability, 
        BookingService $bookingService,
        EntityManagerInterface $em
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_USER');
        $passenger = $this->getUser();
        
        $stops = $trip->getStops()->toArray();
        usort($stops, fn($a, $b) => $a->getStopOrder() <=> $b->getStopOrder());

        if ($request->isMethod('POST')) {
            $fromId = $request->request->get('from_stop');
            $toId = $request->request->get('to_stop');
            $seats = (int) $request->request->get('seats');

            $fromStop = $em->getRepository(TripStop::class)->find($fromId);
            $toStop = $em->getRepository(TripStop::class)->find($toId);

            try {
                $bookingService->book($passenger, $trip, $fromStop, $toStop, $seats);
                $this->addFlash('success', 'Réservation confirmée avec succès !');
                return $this->redirectToRoute('app_home');
            } catch (\Exception $e) {
                $this->addFlash('error', 'Erreur : ' . $e->getMessage());
            }
        }

        $freeSeats = $availability->freeSeats($trip, $stops[0]->getStopOrder(), end($stops)->getStopOrder());

        return $this->render('home/book.html.twig', [
            'trip' => $trip,
            'stops' => $stops,
            'freeSeats' => $freeSeats
        ]);
    }
}