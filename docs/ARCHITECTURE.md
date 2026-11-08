# Architecture

## Direction retenue
Deux interfaces adaptées (smartphone et PC), un cœur métier, une API et une base communs. Cette direction n’impose pas de dupliquer tous les écrans ou composants. Le responsive reste utilisable dans chaque interface.

## Arborescence installée rapportée
```
arbrotest/
  index.php
  app/        # interface smartphone
  desktop/    # interface PC
  api/        # points d’entrée HTTP prévus
  core/       # services métier internes
  config/     # configuration interne sans secrets versionnés
  migrations/
  storage/
    photos/{originals,display,deleted}/
    sessions/
```
Les fichiers applicatifs rapportés sont `index.php`, `app/index.php` et `desktop/index.php`. Les autres dossiers étaient vides lors du listing.

## Liens vers le code rapporté
- [Routeur](../index.php)
- [Accueil mobile](../app/index.php)
- [Accueil PC](../desktop/index.php)

Ces liens visent le code courant et nécessitent sa publication. Les preuves historiques recevront un lien de commit après vérification.

## Arbitrages à traiter
- Racine web actuelle : racine du projet. Une racine `public/` reste compatible avec DEUX interfaces. L’ancienne affirmation contraire était erronée. Évaluer ce choix dans ADR-0006 avant d’étendre le routage.
- API : les points d’entrée doivent être joignables et appliquer authentification, autorisation, validation et protection adaptée aux opérations ; le cœur interne ne doit pas être exposé.
- Photos : privilégier une stratégie explicitement validée pour originaux, dérivés, droits, attribution, conservation et suppression. Pas de lien symbolique vers la production.
- Sessions : le routeur initial appelle `session_start()` sans configuration centralisée. Le stockage dédié, le nom et les attributs de cookie doivent être vérifiés sur tous les points d’entrée. La présence d’un dossier sessions ne suffit pas.
- L’utilisateur PHP partagé `apache` ne crée pas une isolation forte entre applications. Évaluer des pools/utilisateurs distincts avant de traiter des données réelles sensibles.

## Hors périmètre validé
Aucun framework, schéma SQL définitif, mécanisme de cache hors ligne, moteur de fusion ou modèle de calques n’est encore adopté.
