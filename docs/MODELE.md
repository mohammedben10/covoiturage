# Modèle de données

## Diagramme

```mermaid
erDiagram
    USER ||--o{ VEHICLE : possede
    USER ||--o{ TRIP : conduit
    VEHICLE ||--o{ TRIP : utilise
    TRIP ||--|{ TRIP_STOP : "a des etapes"
    CITY ||--o{ TRIP_STOP : "est visitee"
    USER ||--o{ BOOKING : reserve
    TRIP ||--o{ BOOKING : concerne
    TRIP_STOP ||--o{ BOOKING : "montee (fromStop)"
    TRIP_STOP ||--o{ BOOKING : "descente (toStop)"
    BOOKING ||--o{ REVIEW : "donne lieu a"
    USER ||--o{ REVIEW : "ecrit (author)"
    USER ||--o{ REVIEW : "recoit (target)"
```

## Entités

| Entité | Rôle | Champs clés |
|---|---|---|
| `User` | Compte unique, conducteur et/ou passager | email, roles, password (haché), firstName, lastName, phone, averageRating, isVerifiedDriver, createdAt |
| `City` | Ville desservie | name, region |
| `Vehicle` | Véhicule d'un conducteur | owner, brand, model, color, licensePlate (unique), seats |
| `Trip` | Trajet publié | driver, vehicle, departureAt, seatsOffered, status, createdAt |
| `TripStop` | Étape ordonnée d'un trajet | trip, city, stopOrder (unique par trajet), arrivalAt, priceFromStart |
| `Booking` | Réservation d'une portion | passenger, trip, fromStop, toStop, seats, price, status, paymentStatus, createdAt, cancelledAt |
| `Review` | Avis après trajet | booking, author, target, rating, comment, createdAt (unique par booking et author) |

## Choix de modélisation

- **Un seul `User` avec des rôles** : une personne peut être conducteur et passager sans second compte.
- **Départ et arrivée dérivés des `TripStop`** : une seule source de vérité, pas d'incohérence possible.
- **`TripStop.stopOrder`** : ordre explicite des étapes, unique par trajet.
- **`TripStop.priceFromStart`** : prix cumulé depuis le départ. Prix d'une portion = différence entre deux étapes.
- **`Booking.fromStop` / `toStop`** : portion réservée, base du calcul des places par tronçon.
- **`Trip.seatsOffered`** : capacité du trajet, distincte de `Vehicle.seats` (le conducteur peut offrir moins de places).
- **Prix en `decimal(8,2)`** : valeurs exactes, jamais de `float` pour l'argent.
- **Statuts en enums PHP** (`TripStatus`, `BookingStatus`, `PaymentStatus`) : valeurs fixées par le code.
- **Paiement simulé** : `Booking.paymentStatus` (pas d'entité `Payment`).
- **Suppression des étapes en cascade** avec leur trajet (`onDelete: CASCADE`).