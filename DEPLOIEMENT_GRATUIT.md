# Mettre HASNA FARM en ligne gratuitement

## 1. Sur GitHub

Le dépôt que vous avez créé est vide. Depuis cette page GitHub, ne cliquez pas encore sur `uploading an existing file` tant que le projet n'est pas préparé.

À envoyer sur GitHub :
- `admin/`
- `assets/`
- `config/`
- `modules/`
- `pages/`
- `process/`
- `index.php`
- `database.sql`
- `database_infinityfree.sql`
- `README.md`
- `.gitignore`
- `DEPLOIEMENT_GRATUIT.md`

À ne pas envoyer :
- `config/database.local.php`
- `.env`
- `tools/`
- `image/`
- sauvegardes de base de données

## 2. Hébergement gratuit conseillé pour tester

Utiliser InfinityFree pour le test gratuit :
- PHP + MySQL
- sous-domaine gratuit
- phpMyAdmin
- gestionnaire de fichiers

GitHub garde le code. InfinityFree fait tourner le site.

## 3. Sur InfinityFree

1. Créer un compte.
2. Créer un site gratuit.
3. Créer une base MySQL.
4. Ouvrir phpMyAdmin.
5. Sélectionner la base créée par InfinityFree.
6. Importer `database_infinityfree.sql`.
7. Envoyer les fichiers du site dans le dossier public de l'hébergement.
8. Créer le fichier `config/database.local.php` à partir de `config/database.local.example.php`.
9. Remplir les informations MySQL données par InfinityFree.
10. Tester l'accueil, les pages, la réservation, WhatsApp et l'admin.

## 4. Contrôle et modifications

Pour modifier le site :

1. Modifier le projet sur le PC.
2. Tester en local avec XAMPP.
3. Envoyer les changements sur GitHub.
4. Mettre à jour les fichiers sur InfinityFree.

## 5. Sécurité minimale

Avant une vraie publication :
- garder le dépôt GitHub privé ;
- ne jamais envoyer `config/database.local.php` ;
- changer le mot de passe admin si le site devient public ;
- garder HTTPS actif ;
- faire des sauvegardes régulières de la base.
