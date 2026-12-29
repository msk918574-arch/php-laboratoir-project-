# Labomajara : Gestion d'un laboratoire (Projet 01)

Application web **Laravel MVC** developpee dans le cadre du module **Programmation PHP et Framework** (3IIR â€” G16, EMSI Rabat, 2026-2027), encadree par **Pr. Mohammed Ouadoud**.

## Equipe (Groupe 1)
- **Taha El Marzouqy** (`CrimsonUnicor`)
- **Mohammed Saad Kahhach** (`msk918574-arch`)
- *(Membre 3 â€” a completer)*
- *(Membre 4 â€” a completer)*

## Fonctionnalites
- **Tableau de bord** : indicateurs globaux (patients, medecins, demandes, factures) et dernieres demandes.
- **Patients, Medecins, Analyses** : operations CRUD completes avec validation Laravel (`$request->validate()`), messages flash et confirmation JS avant suppression.
- **Demandes d'analyses & Details** : selection multi-analyses avec calcul JS du total estime et **generation automatique de la facture**.
- **Prelevements & Resultats** : suivi par detail d'analyse avec mise a jour automatique du statut de la demande.
- **Factures & Paiements** : historique des paiements, calcul du reste a payer et mise a jour automatique du statut (`Non payee`, `Partielle`, `Payee`).
- **API REST JSON** : endpoints simples sous `/api/*` (`patients`, `analyses`, `demandes`, `factures`).

## Modele logique de donnees (9 tables)
`patients`, `medecins`, `analyses`, `demandes_analyses`, `details_demandes`, `prelevements`, `resultats`, `factures`, `paiements`.

## Technologies utilisees
- **Back-end** : PHP 8.2+, Laravel 12 (MVC, Eloquent ORM, Migrations, Seeders, Validation, Protection CSRF)
- **Base de donnees** : MySQL / MariaDB
- **Front-end** : HTML5, Blade, CSS3 / Bootstrap 5 (responsive), JavaScript natif
- **Versioning** : Git & GitHub

## Installation locale (Windows / XAMPP)
1. Cloner le depot :
   ```bash
   git clone https://github.com/msk918574-arch/php-laboratoir-project-.git
   cd php-laboratoir-project-
   ```
2. Installer les dependances PHP :
   ```bash
   composer install
   ```
3. Configurer l'environnement :
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
   Modifier ensuite `.env` selon votre configuration MySQL locale (`DB_PORT=3306` par defaut ou `3307`, `DB_DATABASE=gestion_laboratoire`).
4. Creer la base vide `gestion_laboratoire` dans MySQL / phpMyAdmin, puis executer les migrations et donnees de test :
   ```bash
   php artisan migrate --seed
   ```
5. Lancer le serveur de developpement :
   ```bash
   php artisan serve
   ```
   Ouvrir ensuite `http://127.0.0.1:8000`.

## Endpoints API REST
- `GET /api/patients` â€” Liste des patients
- `GET /api/patients/{id}` â€” Detail d'un patient et ses demandes
- `POST /api/patients` â€” Ajouter un patient (JSON)
- `DELETE /api/patients/{id}` â€” Supprimer un patient
- `GET /api/analyses` â€” Catalogue des analyses
- `GET /api/demandes` â€” Demandes avec patient, medecin, details et facture
- `GET /api/factures` â€” Factures avec paiements
