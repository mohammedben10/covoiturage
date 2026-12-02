# Décisions de conception

## Réponses aux « Questions à trancher »

### 1. Une place libérée à une étape intermédiaire peut-elle être revendue pour la suite ?
**Oui.** Chaque trajet est découpé en **tronçons** (entre deux étapes consécutives). Une réservation occupe les tronçons de sa portion.

`places libres = seatsOffered − max(places prises sur les tronçons demandés)`

Exemple : Agadir → Essaouira → Casablanca, 3 places. Sara descend à Essaouira : sa place redevient libre sur Essaouira → Casablanca et peut être vendue.
**Pourquoi :** maximise le remplissage et correspond à l'usage réel (le client dit que les passagers ne font pas toujours le trajet complet).

### 2. Comment se calcule le prix d'une portion ?
`prix = (priceFromStart(arrivée) − priceFromStart(départ)) × nombre de places`

- Le conducteur fixe un **prix cumulé** à chaque étape.
- Le prix est **figé dans `Booking.price`** à la réservation : une modification ultérieure des tarifs ne change pas les réservations existantes.
- Montants en `decimal(8,2)`, jamais en `float`.

### 3. Que se passe-t-il quand le conducteur modifie un horaire ou supprime une étape après des réservations ?
⚠️ **À adapter à ton code :** *Il est interdit de supprimer une étape ou de modifier un horaire tant que des réservations confirmées existent. Le conducteur doit annuler le trajet, ce qui annule et rembourse toutes les réservations.*
**Pourquoi :** protéger les passagers (leur portion dépend des étapes) et éviter des incohérences de prix et de places.

### 4. Un passager peut-il réserver plusieurs places en une fois ?
**Oui** (`Booking.seats`). La réservation n'est acceptée que si le nombre de places demandé est ≤ au minimum de places libres sur **tous** les tronçons de la portion. Sinon elle est refusée en entier (pas de réservation partielle).

### 5. Qui note qui, et quand ?
- **Passager ↔ conducteur**, dans les deux sens.
- Uniquement **après un trajet effectué** (`TripStatus::Completed`) et pour une réservation **confirmée**.
- **Un seul avis par auteur et par réservation** (contrainte unique en base).
- Note de 1 à 5, commentaire facultatif.

## Décisions techniques

### Anti-surréservation (concurrence)
La réservation s'exécute dans une **transaction** avec un **verrou pessimiste** sur la ligne du trajet (`PESSIMISTIC_WRITE`, soit `SELECT ... FOR UPDATE`). Les places sont **recalculées à l'intérieur de la transaction** après obtention du verrou. Deux réservations simultanées sur le même trajet sont donc sérialisées : la seconde voit les places réellement restantes.
**Alternative écartée :** verrou optimiste avec version : provoque des échecs à réessayer, moins adapté à une forte contention sur un trajet populaire.

### Règles d'annulation
⚠️ **À adapter à ton code** (remplace les valeurs par celles de ton service) :
| Qui annule | Règle | Effet |
|---|---|---|
| **Passager** | Jusqu'à **X heures** avant le départ | Statut `cancelled_by_passenger`, paiement `refunded`, places libérées |
| **Passager** | Moins de **X heures** avant le départ | ⚠️ *refusée / sans remboursement (à préciser)* |
| **Conducteur** | À tout moment avant le départ | Trajet `cancelled`, **toutes** les réservations confirmées passent à `cancelled_by_driver` et sont remboursées |
Une réservation déjà annulée ne peut pas être annulée de nouveau. Un trajet terminé ou déjà parti ne peut plus être annulé.

### Autres choix
- **Paiement simulé** : champ `paymentStatus` (`paid`, `refunded`) sur `Booking`, sans entité `Payment`.
- **Mots de passe** hachés par le composant Security de Symfony.
- **Rôles** : `ROLE_USER` (tous), `ROLE_ADMIN` (back-office).
- **Données de démo** : fixtures couvrant les cas limites (portions différentes, annulation passager, annulation conducteur, trajet terminé avec avis).
- **Tests** : PHPUnit sur les règles du niveau 2 (places par tronçon, surréservation, annulations, avis).

## Avec une semaine de plus
- Gestion des correspondances entre trajets.
- Notifications (e-mail) lors des réservations et annulations.
- Vrai prestataire de paiement et politique de remboursement partiel.
- Tests de charge sur la concurrence.