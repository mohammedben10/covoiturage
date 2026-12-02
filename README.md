# Covoiturage - Challenge PFE EMC

Application de covoiturage régional avec gestion des places par tronçon. 
Développé avec **Symfony 7.4, PHP 8.3, MySQL 8 et Docker**. Ce projet est une réponse au **Sujet 3** du challenge EMC (Education Media Company).

## 🚀 Fonctionnalités principales
- **Modèle de données complexe** : gestion des trajets avec étapes multiples (`TripStop`).
- **Calcul par tronçon** : les places libres sont calculées dynamiquement (`capacité - max(places prises)`).
- **Anti-surréservation** : verrou pessimiste (`PESSIMISTIC_WRITE`) pour gérer les réservations concurrentes.
- **Authentification** : comptes utilisateurs avec rôles (Admin, Conducteur, Passager).
- **Back-office** : administration complète via EasyAdmin.
- **Tests unitaires** : validation des règles métier avec PHPUnit.

## 🛠️ Stack technique
- Symfony 7.4 (PHP 8.3)
- MySQL 8
- Docker / Docker Compose
- EasyAdmin
- PHPUnit

## 📦 Installation
Veuillez consulter le fichier [INSTALL.md](INSTALL.md) pour les instructions de démarrage.

## 📝 Documentation
- Le modèle de données : [docs/MODELE.md](docs/MODELE.md)
- Les décisions de conception : [docs/DECISIONS.md](docs/DECISIONS.md)

## 🤖 Traces IA
Les traces d'utilisation des assistants IA (Claude, Gemini) sont disponibles dans le dossier `ia-traces/`.