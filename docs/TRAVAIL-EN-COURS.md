# Travail en cours et passation

## Révision documentaire T-011
Situation : reconstruction publiée dans fbe567f, relue sur GitHub au commit 0a14c94 le 8 novembre 2026. La règle documentaire obligatoire est également publiée dans req.md. Aucune modification PHP, Apache ou DB par ces changements documentaires. Publication et lecture ciblée vérifiées ; le critère de qualité reste l’usage réel par une nouvelle session ou un développeur. Voir la [revue](revues/2026-11-08.md).

## Chantier technique
ID : T-002, suivi de T-003 pour les corrections acceptées. Prêt à ouvrir.

### Objectif et première action
Établir la configuration réelle avant d’étendre le prototype. Demander les extraits utiles du VirtualHost de test et de ses règles héritées, expurgés de secrets ; relire le code courant et demander l’état local si une collision est possible. Ne pas demander le fichier des mots de passe.

### Livrable
Carte des points d’entrée et dossiers privés ; proposition motivée sur la racine web ; stratégie cohérente API/sessions/stockage ; tests avant/après et retour arrière des corrections. Mise à jour ADR-0006 et Architecture après constat et accord.

### Critères
Les interfaces fonctionnent ; l’API prévue n’est pas bloquée contradictoirement ; les secrets, docs et fichiers privés ne sont pas servis ; la connexion vise arbrotest uniquement ; aucune production modifiée ; résultats observés distingués de l’inspection de code.

## Chantier metier
ID : T-004. Prêt à ouvrir en parallèle de l’étude technique ; pas de modification SQL dans cet atelier.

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
