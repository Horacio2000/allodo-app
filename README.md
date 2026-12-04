# Alodo

Plateforme de gestion de tontines et d'associations au Bénin.

Ce dépôt contient l'**application** (Laravel). Le site vitrine sera un projet Astro séparé, créé plus tard.

## Stack technique

D'après les spécifications techniques v1.3 (section 2) :

| Couche | Technologie | État |
| --- | --- | --- |
| Langage et framework | PHP 8.3, Laravel 13 | installé (les specs v1.3 indiquent encore Laravel 12, à mettre à jour) |
| Interface | Blade, Livewire 3 | à ajouter (lot 1) |
| Interactions locales | Alpine.js | à ajouter (avec Livewire) |
| Styles | Tailwind CSS | à configurer (lot 1) |
| Base de données | PostgreSQL 16 | à installer sur le PC (SQLite en attendant) |
| Tests | Pest | à ajouter (PHPUnit pour l'instant) |
| PDF | laravel-dompdf | plus tard (lot 5) |
| PWA | manifeste + service worker (Workbox) | plus tard (lot 6) |

## Prérequis sur le PC

- PHP 8.3 avec les extensions `pdo_pgsql` et `pgsql` activées (pour PostgreSQL)
- Composer 2
- Node.js 20 ou plus, et npm
- Git
- PostgreSQL 16

## Installer le projet (première fois)

```powershell
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate
```

## Lancer l'application en local

```powershell
composer run dev
```

Cette commande démarre en même temps le serveur PHP, la file d'attente, les logs et Vite (CSS/JS). L'application est ensuite visible sur http://localhost:8000.

## Lancer les tests

```powershell
php artisan test
```

## Configuration de base

- Langue : français (`APP_LOCALE=fr`)
- Fuseau horaire : `Africa/Porto-Novo` (UTC+1, pas d'heure d'été)
- Monnaie : FCFA (code XOF), sans centimes. Réglages dans `config/alodo.php`.
- Formatage d'un montant : `App\Support\Fcfa::format(60000)` donne `60 000 FCFA`.

Règle importante (specs, section 4.1) : un montant est toujours un **entier**, jamais un nombre à virgule.

## Charte graphique (à reprendre)

- Rouge : `#D94535`
- Encre : `#1E252C`
- Polices : Outfit (titres) et Inter (texte)
- Animation de chargement « Le tour » : maquette `maquette-site/chargement-le-tour.html` dans les fichiers du projet, à intégrer plus tard.

## Documentation

Les documents de référence sont sur le Drive « Alodo - Documentation » (dossier `docs-pro`) :
1. Présentation, 2. Cahier des charges, 3. Spécifications techniques (v1.3).
