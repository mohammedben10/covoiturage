<?php

namespace App\Controller;

use App\Repository\CityRepository;
use App\Repository\TripRepository;
use App\Repository\TripStopRepository;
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
        TripStopRepository $stopRepo,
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
                foreach ($stopRepo->findBy(['trip' => $trip], ['stopOrder' => 'ASC']) as $stop) {
                    if ($stop->getCity() === $from) { $fromStop = $stop; }
                    if ($stop->getCity() === $to) { $toStop = $stop; }
                }
                $results[] = [
                    'trip' => $trip,
                    'fromStop' => $fromStop,
                    'toStop' => $toStop,
                    'price' => number_format((float) $toStop->getPriceFromStart() - (float) $fromStop->getPriceFromStart(), 2, '.', ''),
                ];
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
}