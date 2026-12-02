# Installation

## Prérequis
Docker et Docker Compose.

## Lancement
```bash
git clone https://github.com/mohammedben10/covoiturage.git
cd covoiturage
docker compose up -d
docker compose exec app composer install
docker compose exec app php bin/console doctrine:migrations:migrate -n
docker compose exec app php bin/console doctrine:fixtures:load -n