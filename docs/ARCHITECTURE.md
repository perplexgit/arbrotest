# Architecture — état actuel, cible et raisons

## 1. Le code d’aujourd’hui
```text
Requête / -> public/index.php -> redirection 302 vers /app/ ou /desktop/
Requête /app/ -> public/app/index.php -> page de démonstration mobile
Requête /desktop/ -> public/desktop/index.php -> page de démonstration PC
```

| Code | Rôle réel | Limite |
|---|---|---|
| [Routeur](../public/index.php) | Démarrer une session, choisir la vue | Pas une authentification |
| [Page mobile](../public/app/index.php) | Titre et lien vers PC | Pas une interface métier |
| [Page PC](../public/desktop/index.php) | Titre et lien vers mobile | Pas une interface métier |

Les autres dossiers ont été créés sur le serveur mais ne portent pas encore de code métier publié dans l’état examiné.

## 2. La cible logique
Une interface reçoit l’action ; une entrée HTTP valide la demande ; l’autorisation serveur vérifie l’acteur et la ressource ; un service commun applique les règles ; les données et la trace sont enregistrées ; une réponse est présentée dans la vue adaptée.

```mermaid
flowchart TB
    M[Vue smartphone] --> H[Entrées HTTP]
    P[Vue PC] --> H
    H --> A[Authentification et autorisation]
    A --> S[Services communs]
    S --> D[(Données et historique)]
    S --> F[Stockage médias]
```
Cette cible n’est pas encore implémentée. Les noms de classes, framework et schéma ne sont pas figés.

## 3. Exemple : changer une date
La vue collecte une contribution ; le serveur contrôle les droits ; le service enregistre la version selon la règle de calques ; la réponse permet d’afficher la différence sans écrasement implicite. Le détail de ce traitement dépend du modèle métier à valider.

## 4. Exemple : ouvrir une photo privée
Le serveur contrôle le droit de consulter la ressource avant de servir le fichier autorisé. Un nom non devinable ne vaut pas autorisation. Les variantes, caches et chemins restent à concevoir dans ADR-0003.

## 5. Responsabilités prévues
| Zone | Responsabilité | À ne pas faire |
|---|---|---|
| app / desktop | Présentation et interaction | Dupliquer fusion ou droits |
| api | Entrées/sorties HTTP | Exposer les fonctions internes et secrets |
| core | Services métier communs | Dépendre du type d’écran |
| config | Initialisation | Publier des credentials |
| migrations | Évolution du schéma | Contenir des exports personnels |
| storage | Fichiers privés et générés | Exécuter du code téléversé |

## 6. Les arbitrages encore nécessaires
- Frontière web : public/ est accepté comme seule racine web le 8 novembre 2026 à 15:48 CET. Les deux interfaces et les URL sont conservées. La bascule est constatée par les sorties utilisateur ; les originaux sont retirés lors de la finalisation. Les preuves sont dans exploitation/VALIDATION-PUBLIC-2026-11-08.md. Voir ADR-0006 et le plan de migration.
- API : la cible est public/api/ pour les entrées HTTP, core/ pour les services internes. Aucun endpoint métier n’existe encore ; la bascule doit être vérifiée avant de considérer ce périmètre comme établi.
- Sessions : centraliser paramètres, stockage et préférence de vue ; le dossier storage/sessions n’est pas utilisé automatiquement.
- Médias : choisir une seule politique cohérente entre public et privé.
- Isolation : le même utilisateur PHP pour deux sites peut accéder aux deux ; distinguer séparation logique et barrière système.

[Décisions](decisions/README.md) · [Guide développeur](GUIDE-DEVELOPPEUR.md) · [Prochain travail](TRAVAIL-EN-COURS.md).

## Implantation publique validée
DocumentRoot : /var/www/sub-domains/arbrotest/public. Seuls public/index.php, public/app/ et public/desktop/ servent les vues ; public/api/ est réservé et vide. core, config, migrations, storage et docs restent hors racine web. La configuration de référence est [versionnée](exploitation/apache/arbrotest.conf) ; elle ne se déploie pas automatiquement. Les fonctions métier et la centralisation de session restent à construire.

## Socle PHP commun — lot prepare apres public/
Les trois entrees chargent core/bootstrap.php ; config/config.php contient les parametres non secrets. Database ouvre PDO a la demande ; bin/check-db.php teste la DB hors web. Le code commun ne se connecte pas a la base pour les pages de demonstration. Les details, limites et tests sont dans [SOCLE-PHP](exploitation/SOCLE-PHP.md). Ce lot ne cree ni authentification ni tables ; son fonctionnement serveur reste a tester.
