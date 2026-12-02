# Installation
## Prérequis
Docker et Docker Compose.

## Démarrage
```bash
docker compose up -d
docker compose exec app php bin/console doctrine:migrations:migrate -n
docker compose exec app php bin/console doctrine:fixtures:load -n