# HASNA FARM

Systeme local de reservation et de caisse securisee pour HASNA FARM.

## Environnement prevu

- XAMPP avec Apache, MySQL et PHP
- Frontend HTML, CSS et JavaScript vanilla
- Backend PHP principal
- Node.js optionnel pour extensions futures

## Etat actuel

Etapes 1 a 7 terminees : structure du projet, base MySQL, accueil, services, reservation, connexion MySQL, caisse securisee, dashboard admin, logs et securite.

## Structure

```text
/hasnafarm
   /assets
      /css
      /js
      /images
   /config
   /process
   /pages
   /admin
   /modules
   index.php
   database.sql
   README.md
```

## Installation base de donnees

1. Demarrer Apache et MySQL dans XAMPP.
2. Ouvrir phpMyAdmin.
3. Importer le fichier `database.sql`.
4. Verifier que la base `hasna_farm` contient les tables :
   - `users`
   - `services`
   - `reservations`
   - `cash_register`
   - `logs`

## Plan de developpement

- Etape 1 : Creer structure projet + base MySQL
- Etape 2 : Creer page d'accueil + services [TERMINEE]
- Etape 3 : Creer systeme de reservation [TERMINEE]
- Etape 4 : Connecter base de donnees [TERMINEE]
- Etape 5 : Creer module caisse securise [TERMINEE]
- Etape 6 : Creer dashboard admin [TERMINEE]
- Etape 7 : Ajouter logs et securite [TERMINEE]

Ne pas passer a l'etape suivante sans validation.





## Comptes locaux de test

- Admin : identifiant `admin`, mot de passe `admin123`
- Caissier : identifiant `cashier`, mot de passe `cashier123`
- Manager : identifiant `manager`, mot de passe `manager123`

Ces comptes sont prevus pour le developpement local. Changez les mots de passe avant un usage reel.

## Amelioration ajoutee apres analyse

- Code reservation persistant en base via `reservations.reservation_code`
- Index unique sur `reservation_code`
- Audit caisse renforce avec `cash_register.validated_by` et `cash_register.validated_at`
- Dashboard et caisse affichent le code reservation stocke
