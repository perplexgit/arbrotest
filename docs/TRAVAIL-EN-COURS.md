# Travail en cours et passation

## Révision documentaire T-011
Situation : reconstruction publiée dans fbe567f, relue sur GitHub au commit 0a14c94 le 8 novembre 2026. La règle documentaire obligatoire est également publiée dans req.md. Aucune modification PHP, Apache ou DB par ces changements documentaires. Publication et lecture ciblée vérifiées ; le critère de qualité reste l’usage réel par une nouvelle session ou un développeur. Voir la [revue](revues/2026-11-08.md).

## Chantier technique
ID : T-002, suivi de T-003. Inventaire initial reçu : Git propre sous jkl22 sur f5d4157 ; httpd -S reconnaît le VirtualHost de test une fois sur chaque port 80 et 443. L’utilisateur accepte public/ à 15:48 CET le 8 novembre. Bascule, syntaxe et tests transmis et conformes vers 15:59 CET. Finalisation des copies et des documents ; publication à vérifier. T-002/T-003 ne sont pas clos globalement : sessions et connexion DB restent à traiter.

### Objectif et première action
Établir la configuration réelle avant d’étendre le prototype. Demander les extraits utiles du VirtualHost de test et de ses règles héritées, expurgés de secrets ; relire le code courant et demander l’état local si une collision est possible. Ne pas demander le fichier des mots de passe.

### Livrable
Carte des points d’entrée et dossiers privés ; proposition motivée sur la racine web ; stratégie cohérente API/sessions/stockage ; tests avant/après et retour arrière des corrections. Mise à jour ADR-0006 et Architecture après constat et accord.

### Critères
Les interfaces fonctionnent ; l’API prévue n’est pas bloquée contradictoirement ; les secrets, docs et fichiers privés ne sont pas servis ; la connexion vise arbrotest uniquement ; aucune production modifiée ; résultats observés distingués de l’inspection de code.

## Chantier metier
ID : T-004. En cours : fiche unique, GEDCOM requis, conservation des divergences et choix 1B/2A/3A validés ; rôle habilité et autres règles à préciser. Pas de modification SQL dans cet atelier.

### Objectif
Transformer six cas en règles acceptées, avec les conséquences explicites.

| Cas | Décision utile |
|---|---|
| Claire commence sa généalogie | Lien entre compte, personne et administration |
| Claire visite Paul | Droits de visite sans appartenance ni administration |
| Deux homonymes | Procédure de confirmation et informations visibles |
| Une branche commune | Validation de fusion et administration après réunion |
| Deux versions contradictoires | Contenu des calques et règles d’affichage/calcul |
| Une fausse fusion | Correction après de nouvelles contributions |

### Livrable et critères
SPEC-001 renseignée, ADR-0004 et ADR-0005 précisées, exemples avant/après compréhensibles. Un développeur sait répondre aux six cas sans inventer une permission. Les règles qui changent les données sont décidées avant le schéma ; les détails différés sont identifiés.

## Coordination
Aucune autre session n’est déclarée dans la conversation disponible ; cela ne prouve pas l’absence de travail local. Les deux chantiers peuvent avancer tant que les mêmes fichiers centraux ne sont pas modifiés simultanément sans coordination.

## Bloc de passation à renseigner à chaque intervention
- Tâche / session / personne intervenante :
- Commit lu et fichiers concernés :
- Résultat préparé / appliqué / publié :
- Tests exécutés et limites :
- Décision attendue :
- Prochaine action :

Créer des fiches séparées quand plusieurs travaux réellement actifs rendent cette page trop longue, pas une fiche hypothétique pour chaque fonctionnalité future.

## Passation après bascule public/
Résultat utilisateur : syntaxe et rechargement réussis ; nouvelle racine prouvée par sonde ; URL conservées ; PHP exécuté ; aucun contenu interne sur les chemins testés. Finalisation locale : retrait des trois originaux et de la sonde après recontrôle. Prochaine action : relire le diff, publier puis vérifier GitHub. Ensuite : initialisation PHP commune, paramètres de session et test DB privé, sans schéma métier. [Validation détaillée](exploitation/VALIDATION-PUBLIC-2026-11-08.md).

## T-003 — Initialisation commune, sessions et DB
La migration public/ est publiee dans 3ca55db. Lot courant : bootstrap commun aux trois entrees, configuration non secrete, session ARBROTESTSESSID et connexion PDO paresseuse a arbrotest ; test DB CLI prive. Les constats utilisateur montrent credentials 644 et sessions httpd_sys_content_t : corrections ciblees fournies, execution non presume. Tests attendus : lint, connexion en lecture seule, pages HTTP et cookie masque, persistance de preference. Aucun schema metier ni authentification. Prochaine action : appliquer les permissions/contextes puis le lot et transmettre les resultats ; ne pas marquer T-003 termine avant validation. [SOCLE-PHP](exploitation/SOCLE-PHP.md).

## T-004 — Avancement au 8 novembre, 17:23 CET
Fiche unique et conservation des divergences confirmées ; import/export GEDCOM requis. Choix 1B, 2A, 3A acceptés : confirmation d’identité par habilité, recours à l’administration générale sans responsable, visibilité immédiate aux lecteurs autorisés après intégration. Les pièces [ADR-0008](decisions/ADR-0008-identite-contributions.md), [ADR-0009](decisions/ADR-0009-gedcom.md) et SPEC-001 portent les détails.

Prochaine question : qui possède l’habilitation de confirmation et que faire si l’importateur la possède lui-même ? Puis synthèse d’affichage, correction/retrait, relations contestées et récupération. Pas de schéma métier créé.

## Relecture du socle publié
Commit 1b8ffeb constaté sur GitHub. bootstrap, configuration, Database et check-db relus par l’assistant. Tests utilisateur : DB CLI sous apache et SELECT de contrôle OK ; cookie ARBROTESTSESSID avec Secure/HttpOnly/SameSite=Lax ; HTML des deux interfaces reçu. Pas de preuve nouvelle de DB sous FPM ni de persistance multi-requêtes dans les résultats disponibles. Les étapes de publication du socle précédemment annoncées comme à faire sont dépassées par ce constat.

## T-004 — Avancement au 8 novembre, 18:09 CET
Gouvernance et récupération précisées : super-administrateur de plateforme, consultation d’urgence justifiée et journalisée, traçabilité totale avec journaux append-only, annulation de rapprochement sur demande de l’administrateur d’ensemble validée par le super-administrateur ou délégué, délégation explicite, succession par confirmation d’une personne de confiance de la plateforme. Récupération ordinaire par e-mail ; personnes de confiance multiples avec comptes actifs ; seuil de deux confirmations, procédure dégradée après 72 heures. Voir [ADR-0010](decisions/ADR-0010-gouvernance-tracabilite.md) et [ADR-0011](decisions/ADR-0011-comptes-recuperation.md).

Prochaine question : définition précise de l’habilitation de confirmation d’identité et cas d’auto-confirmation par l’importateur habilité. Puis synthèse d’affichage, retrait/correction, relations contestées. Pas de schéma métier créé.

## T-004 — Avancement au 8 novembre, 19:07 CET
Désactivation immédiate des notifications e-mail liées à l’auto-confirmation d’un rapprochement : chaque contributeur peut les désactiver dans ses préférences ; effet immédiat, sans délai de grâce ; notifications interface obligatoires ; journalisation de toutes les notifications, envoyées ou non. Voir [ADR-0011](decisions/ADR-0011-comptes-recuperation.md) et SPEC-001.

Prochaine question : définition précise de l’habilitation de confirmation d’identité et cas d’auto-confirmation par l’importateur habilité. Puis synthèse d’affichage, retrait/correction, relations contestées. Pas de schéma métier créé.
