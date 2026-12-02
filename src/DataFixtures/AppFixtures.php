<?php

namespace App\DataFixtures;

use App\Entity\Booking;
use App\Entity\City;
use App\Entity\Review;
use App\Entity\Trip;
use App\Entity\TripStop;
use App\Entity\User;
use App\Entity\Vehicle;
use App\Enum\BookingStatus;
use App\Enum\PaymentStatus;
use App\Enum\TripStatus;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher)
    {
    }

    public function load(ObjectManager $m): void
    {
        // Villes
        $cities = [];
        foreach ([
            ['Agadir', 'Souss-Massa'], ['Taroudant', 'Souss-Massa'], ['Tiznit', 'Souss-Massa'],
            ['Essaouira', 'Marrakech-Safi'], ['Marrakech', 'Marrakech-Safi'],
            ['Casablanca', 'Casablanca-Settat'],
        ] as [$name, $region]) {
            $c = new City();
            $c->setName($name);
            $c->setRegion($region);
            $m->persist($c);
            $cities[$name] = $c;
        }

        // Utilisateurs (mot de passe de démo : "password")
        $mkUser = function (string $email, string $first, string $last, string $phone, array $roles = ['ROLE_USER']) use ($m): User {
            $u = new User();
            $u->setEmail($email);
            $u->setFirstName($first);
            $u->setLastName($last);
            $u->setPhone($phone);
            $u->setRoles($roles);
            $u->setPassword($this->hasher->hashPassword($u, 'password'));
            $m->persist($u);
            return $u;
        };
        $mkUser('admin@covoit.ma', 'Admin', 'Covoit', '0600000000', ['ROLE_ADMIN']);
        $d1 = $mkUser('youssef@covoit.ma', 'Youssef', 'Benali', '0661000001');
        $d2 = $mkUser('fatima@covoit.ma', 'Fatima', 'Alaoui', '0661000002');
        $d3 = $mkUser('karim@covoit.ma', 'Karim', 'Idrissi', '0661000003');
        $ali = $mkUser('ali@covoit.ma', 'Ali', 'Amrani', '0662000001');
        $sara = $mkUser('sara@covoit.ma', 'Sara', 'Tazi', '0662000002');
        $omar = $mkUser('omar@covoit.ma', 'Omar', 'Chraibi', '0662000003');
        $hind = $mkUser('hind@covoit.ma', 'Hind', 'Bennani', '0662000004');

        // Véhicules
        $mkCar = function (User $o, string $b, string $mo, string $col, string $plate, int $seats) use ($m): Vehicle {
            $v = (new Vehicle())->setOwner($o)->setBrand($b)->setModel($mo)->setColor($col)->setLicensePlate($plate)->setSeats($seats);
            $m->persist($v);
            return $v;
        };
        $v1 = $mkCar($d1, 'Dacia', 'Logan', 'Blanc', '12345-A-1', 4);
        $v2 = $mkCar($d2, 'Renault', 'Clio', 'Gris', '23456-B-6', 4);
        $v3 = $mkCar($d3, 'Peugeot', '308', 'Noir', '34567-D-7', 4);

        // Trajet avec étapes : [ville, minutes depuis le départ, prix cumulé]
        $mkTrip = function (User $d, Vehicle $v, string $when, int $seats, TripStatus $st, array $stops) use ($m, $cities): array {
            $t = (new Trip())->setDriver($d)->setVehicle($v)->setDepartureAt(new \DateTimeImmutable($when))
                ->setSeatsOffered($seats)->setStatus($st);
            $m->persist($t);
            $out = [];
            foreach ($stops as $i => [$city, $mins, $price]) {
                $s = (new TripStop())->setTrip($t)->setCity($cities[$city])->setStopOrder($i)
                    ->setArrivalAt($t->getDepartureAt()->modify("+$mins minutes"))->setPriceFromStart($price);
                $m->persist($s);
                $out[] = $s;
            }
            return $out;
        };

        // Réservation d'une portion : indices d'étape de montée et de descente
        $book = function (User $p, array $stops, int $from, int $to, int $seats, BookingStatus $st = BookingStatus::Confirmed) use ($m): Booking {
            $price = number_format(((float) $stops[$to]->getPriceFromStart() - (float) $stops[$from]->getPriceFromStart()) * $seats, 2, '.', '');
            $b = (new Booking())->setPassenger($p)->setTrip($stops[0]->getTrip())
                ->setFromStop($stops[$from])->setToStop($stops[$to])->setSeats($seats)->setPrice($price)->setStatus($st);
            if ($st !== BookingStatus::Confirmed) {
                $b->setPaymentStatus(PaymentStatus::Refunded)->setCancelledAt(new \DateTimeImmutable('-1 day'));
            }
            $m->persist($b);
            return $b;
        };

        // Trajet A : Agadir -> Essaouira -> Casablanca (3 places, portions différentes)
        $a = $mkTrip($d1, $v1, '+2 days 08:00', 3, TripStatus::Scheduled, [
            ['Agadir', 0, '0.00'], ['Essaouira', 180, '80.00'], ['Casablanca', 420, '200.00'],
        ]);
        $book($ali, $a, 0, 2, 1);
        $book($sara, $a, 0, 1, 1);
        $book($omar, $a, 1, 2, 1);

        // Trajet B : Agadir -> Taroudant -> Marrakech
        $b = $mkTrip($d2, $v2, '+3 days 09:00', 4, TripStatus::Scheduled, [
            ['Agadir', 0, '0.00'], ['Taroudant', 60, '40.00'], ['Marrakech', 240, '150.00'],
        ]);
        $book($hind, $b, 0, 2, 2);
        $book($omar, $b, 0, 1, 1, BookingStatus::CancelledByPassenger);

        // Trajet C : Marrakech -> Casablanca
        $mkTrip($d3, $v3, '+4 days 14:00', 3, TripStatus::Scheduled, [
            ['Marrakech', 0, '0.00'], ['Casablanca', 180, '90.00'],
        ]);

        // Trajet D : terminé (permet de tester les avis)
        $d = $mkTrip($d1, $v1, '-7 days 08:00', 4, TripStatus::Completed, [
            ['Agadir', 0, '0.00'], ['Marrakech', 240, '150.00'],
        ]);
        $b1 = $book($ali, $d, 0, 1, 1);
        $b2 = $book($sara, $d, 0, 1, 2);
        foreach ([[$b1, $ali, 5, 'Conducteur ponctuel, voiture propre.'], [$b2, $sara, 4, 'Trajet agréable.']] as [$bk, $author, $rating, $comment]) {
            $m->persist((new Review())->setBooking($bk)->setAuthor($author)->setTarget($d1)->setRating($rating)->setComment($comment));
        }
        $m->persist((new Review())->setBooking($b1)->setAuthor($d1)->setTarget($ali)->setRating(5)->setComment('Passager sympa.'));

        // Trajet E : annulé par le conducteur
        $e = $mkTrip($d2, $v2, '+1 day 07:00', 4, TripStatus::Cancelled, [
            ['Agadir', 0, '0.00'], ['Essaouira', 180, '80.00'],
        ]);
        $book($sara, $e, 0, 1, 1, BookingStatus::CancelledByDriver);

        $m->flush();
    }
}