# CinéTech — Catalogue de Films (Projet Symfony v1.1.0)

Application web de gestion de catalogue de films par catégories, avec authentification, contrôle d'accès par rôles (`ROLE_USER`, `ROLE_ADMIN`), espace avis spectateurs et watchlist personnelle dynamique. Développée avec **Symfony 8**, **Doctrine ORM**, **Twig**, **PHPUnit** et **MySQL**.

## Fonctionnalités

- **Catalogue et fiches films :** Consultation de la liste complète des films (`/catalogue`) avec optimisation des requêtes SQL (jointures `QueryBuilder` sans boucle N+1) et accès aux fiches détaillées (`/catalogue/{id}`).
- **Administration sécurisée (`ROLE_ADMIN`) :** Création, modification et suppression des films (`/catalogue/nouveau`, `/catalogue/{id}/modifier`, `/catalogue/{id}/supprimer`) et gestion complète (CRUD) des catégories (`/category`) réservées aux administrateurs via `#[IsGranted('ROLE_ADMIN')]`.
- **Avis et notes des spectateurs (`Review`) :** Consultation publique des avis sur chaque fiche film et formulaire de publication réservé aux membres connectés (`ROLE_USER`) avec note de 1 à 5, commentaire obligatoire et rattachement sécurisé de l'auteur et de la date côté serveur.
- **Watchlist personnelle (`WatchlistItem`) :** Espace personnel (`/watchlist`) permettant à chaque membre connecté de sauvegarder des films dans sa sélection datée, de les retirer et de basculer leur état (**« À voir » / « Déjà vu »**) instantanément sans rechargement de page via `fetch()` et `JsonResponse`, avec vérification propriétaire anti-IDOR.
- **Validation et sécurité applicative :** Contraintes de validation serveur (`#[Assert]`), protection CSRF sur les formulaires et actions de suppression, échappement automatique Twig contre les failles XSS et audit des dépendances (`composer audit`).
- **Authentification complète :** Inscription (`/register`), connexion (`/login`), déconnexion (`/logout`) et hachage sécurisé des mots de passe.
- **Module Legacy & Rapport Box-Office (`/legacy/rapport`) :** Service `LegacyBoxOfficeService` fiabilisé (gestion des notes manquantes ou nulles, badges par défaut `STANDARD`, calcul des tarifs réduits cumulables) et verrouillé par des tests unitaires PHPUnit.
- **Jeu de données de test :** Génération automatique via Doctrine Fixtures et Faker (catégories, films et comptes de test).
- **Endpoint API :** Point de terminaison retournant l'état du service (`/api/catalogue`).

## Prérequis

- PHP 8.2 ou supérieur (avec l'extension `dom` / `xml` activée pour PHPUnit)
- Composer
- Serveur de base de données (MySQL, MariaDB ou PostgreSQL)
- Symfony CLI (recommandé pour le serveur de développement local)

## Installation

1. Cloner le dépôt :
   ```bash
   git clone <url-du-depot>
   cd symfony_course1

## Prérequis

- PHP 8.2 ou supérieur
- Composer
- Serveur de base de données (MySQL, MariaDB ou PostgreSQL)
- Symfony CLI (recommandé pour le serveur de développement local)

## Installation

1. Cloner le dépôt :
   ```bash
   git clone <url-du-depot>
   cd symfony_course1
   ```

2. Installer les dépendances PHP via Composer :
   ```bash
   composer install
   ```

3. Configurer les variables d'environnement :
   Copier le fichier `.env` vers `.env.local` et renseigner les paramètres de connexion à votre base de données (`DATABASE_URL`) :
   ```env
   DATABASE_URL="mysql://utilisateur:mot_de_passe@127.0.0.1:3306/cinetech?serverVersion=8.0"
   ```

4. Créer la base de données et exécuter les migrations :
   ```bash
   symfony console doctrine:database:create
   symfony console doctrine:migrations:migrate
   ```

5. Charger les données de test (fixtures) :
   ```bash
   symfony console doctrine:fixtures:load -n
   ```

## Comptes de test

Le chargement des fixtures crée automatiquement deux comptes utilisateurs :

| Rôle | Email | Mot de passe |
| :--- | :--- | :--- |
| **Administrateur** (`ROLE_ADMIN`) | `admin@cinetech.fr` | `admin123` |
| **Utilisateur** (`ROLE_USER`) | `user@cinetech.fr` | `user123` |

## Utilisation

Démarrer le serveur local Symfony :
```bash
symfony server:start
```
Ou avec le serveur interne de PHP :
```bash
php -S 127.0.0.1:8000 -t public
```

L'application est ensuite accessible aux adresses suivantes :
- Catalogue des films : `[http://127.0.0.1:8000/catalogue](http://127.0.0.1:8000/catalogue)`
- Détail d'un film & avis : `[http://127.0.0.1:8000/catalogue/](http://127.0.0.1:8000/catalogue/){id}`
- Ma Watchlist personnelle : `[http://127.0.0.1:8000/watchlist](http://127.0.0.1:8000/watchlist)`
- Basculer l'état d'un film en watchlist (API JSON) : `POST [http://127.0.0.1:8000/watchlist/toggle/](http://127.0.0.1:8000/watchlist/toggle/){id}`
- Ajouter un film (Admin) : `[http://127.0.0.1:8000/catalogue/nouveau](http://127.0.0.1:8000/catalogue/nouveau)`
- Modifier un film (Admin) : `[http://127.0.0.1:8000/catalogue/](http://127.0.0.1:8000/catalogue/){id}/modifier`
- Gestion des catégories (Admin) : `[http://127.0.0.1:8000/category](http://127.0.0.1:8000/category)`
- Inscription / Connexion : `[http://127.0.0.1:8000/register](http://127.0.0.1:8000/register)` et `[http://127.0.0.1:8000/login](http://127.0.0.1:8000/login)`
- Rapport Legacy Box-Office : `[http://127.0.0.1:8000/legacy/rapport](http://127.0.0.1:8000/legacy/rapport)`
- Statut API : `[http://127.0.0.1:8000/api/catalogue](http://127.0.0.1:8000/api/catalogue)`

## Structure du projet

- `src/Controller/` : Contrôleurs de l'application (`MovieController.php`, `CategoryController.php`, `WatchlistController.php`, `SecurityController.php`, `RegistrationController.php`).
- `src/Entity/` : Entités Doctrine (`Movie.php`, `Category.php`, `Zerox.php`, `Review.php`, `WatchlistItem.php`) et contraintes de validation (`#[Assert]`).
- `src/Form/` : Définition des formulaires Symfony (`MovieType.php`, `CategoryType.php`, `ReviewType.php`, `RegistrationFormType.php`).
- `src/Repository/` : Classes d'accès aux données Doctrine et requêtes optimisées (`MovieRepository.php`, `WatchlistItemRepository.php`, `ReviewRepository.php`).
- `src/Service/` : Services métier (`LegacyBoxOfficeService.php`).
- `src/DataFixtures/AppFixtures.php` : Génération des données de test (catégories, films et comptes utilisateurs).
- `templates/` : Vues Twig (`movie/`, `category/`, `watchlist/`, `security/`, `registration/`, `partials/_navbar.html.twig`).
- `tests/` : Tests unitaires et de non-régression PHPUnit (`Service/LegacyBoxOfficeServiceTest.php`).
- `config/packages/` : Configuration de Symfony (`security.yaml`, `twig.yaml`).
- `migrations/` : Fichiers de migration de la base de données.
