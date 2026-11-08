# ADR-0006 — Seul public/ constitue la racine web

Statut : acceptée par l’utilisateur le 8 novembre 2026 à 15:48 CET.
Mise en œuvre : bascule et tests transmis par l’utilisateur le 8 novembre 2026 vers 15:59 CET ; finalisation locale accompagnée des vérifications du programme. Publication à constater ensuite.

## Problème
La racine du projet exposait potentiellement code interne, documentation et stockage. Les premiers exemples interdisaient tout api/ malgré le besoin d’entrées HTTP et mélangeaient médias publics et privés.

## Options et choix
Racine projet avec refus explicites, ou public/ minimal. Choix validé : DocumentRoot /var/www/sub-domains/arbrotest/public. Les vues smartphone et PC restent distinctes et partagent le cœur métier. Les URL /, /app/ et /desktop/ sont conservées.

## Organisation cible
- public/index.php, public/app/ et public/desktop/ : points d’entrée et interfaces.
- public/api/ : futurs points d’entrée HTTP ; sa création ne signifie pas qu’une API existe.
- core/, config/, migrations/, storage/ et docs/ : hors racine web.
- Pas d’Alias ni de lien symbolique vers les médias ; aucun accès direct requis aux originaux ou dérivés privés.

## Conséquences
Moins de fichiers exposés par défaut ; .htaccess inutile pour le prototype, donc AllowOverride None. Les contrôles métier et d’autorisation restent nécessaires. Ne pas placer de téléversements non fiables dans public/. Les paramètres PHP-FPM globaux existants ne sont pas remplacés par cette décision.

## Migration et preuves
Préparer des copies des trois points d’entrée, conserver les originaux pour retour arrière, sauvegarder le VirtualHost, changer sa racine et tester avant nettoyage. Pas de modification de production, de DB ou de session dans cette étape.

Les anciennes copies et la sonde sont retirées à la finalisation ; les liens vers les points d’entrée sont actualisés. Les résultats sont conservés dans la note de validation. La publication reste à constater. Voir [plan de migration](../exploitation/MIGRATION-PUBLIC.md).
