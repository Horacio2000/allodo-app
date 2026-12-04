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
| Base de données | PostgreSQL 16 | installé (les tests utilisent SQLite en mémoire) |
| Tests | Pest | à ajouter (PHPUnit pour l'instant) |
| PDF | laravel-dompdf | plus tard (lot 5) |
| PWA | manifeste + service worker (Workbox) | plus tard (lot 6) |

## Prérequis sur le PC

- PHP 8.3 avec les extensions `pdo_pgsql` et `pgsql` activées (pour PostgreSQL)
- Composer 2
- Node.js 20 ou plus, et npm
- Git
- PostgreSQL 16

Si le port 5432 est déjà pris (par exemple par un conteneur Docker d'un autre projet), PostgreSQL s'installe sur le port 5433 : mettre alors `DB_PORT=5433` dans `.env`. Le mot de passe va **uniquement** dans `.env`, jamais dans `.env.example` (ce fichier est envoyé sur GitHub).

## Architecture et conventions

**Une seule application Laravel** (monolithe, specs section 3) : les écrans et la logique métier vivent dans le même projet, déployé sur un seul serveur. Le site vitrine sera un projet séparé (`alodo-site`, Astro). Pas d'API séparée pour l'instant : elle ne deviendra utile que pour une application mobile native ou des partenaires.

| Dossier | Rôle |
| --- | --- |
| `routes/web.php` | les écrans d'Alodo (pages HTML rendues par le serveur, Blade et Livewire) |
| `routes/api.php` | uniquement les **webhooks** : appels entrants de services externes, préfixe `/api` |
| `app/Http/Controllers` | contrôleurs **courts** : lire la requête, appeler un service, renvoyer la réponse |
| `app/Services` | toute la **logique métier**, rangée par domaine (`Commission`, `Payments`, `Sms`…) |
| `app/Support` | petits outils transverses (par exemple `Fcfa::format()`) |
| `config/alodo.php` | réglages propres à Alodo (monnaie, téléphone) |

Conventions :

1. **La logique métier va dans un service, pas dans un contrôleur.** Calcul des tours, commission, pénalités, soldes : chacun a sa classe dans `app/Services`. On peut ainsi la tester seule et la réutiliser plus tard (écran, PDF, API).
2. **Les services de calcul sont « purs »** quand c'est possible : ils reçoivent des valeurs et renvoient un résultat, sans lire ni écrire en base. Exemple : `CommissionCalculator`.
3. **Chaque service externe passe par une interface** (`PaymentGateway`, `SmsSender`) : changer de fournisseur ne touche qu'une classe.
4. **Montants en FCFA = entiers.** Jamais de `float`, y compris dans les divisions (utiliser `intdiv`).
5. **Aucune suppression d'opération financière** : une erreur se corrige par une opération d'annulation (specs section 4.1).
6. **Chaque règle métier a son test** (`php artisan test`).

Webhooks en place (squelettes qui répondent `501 Not Implemented`) :

| Route | Usage | Prévu en |
| --- | --- | --- |
| `POST /api/webhooks/mobile-money/{fedapay\|kkiapay}` | résultat d'un paiement Mobile Money | V2 |
| `GET` et `POST /api/webhooks/whatsapp` | API WhatsApp Business (au MVP : liens wa.me) | V3 |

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
