# Planning et tâches

Pas de dates prévisionnelles engagées : jalons dépendant de critères de validation. Les dates du journal sont des dates d’événements, pas des promesses.

| ID | Tâche | Statut initial | Dépendance | Critère de clôture |
|---|---|---|---|---|
| T-001 | Documentation initiale | Préparée, non publiée | — | Relecture utilisateur, commit et présence distante vérifiés |
| T-002 | État des lieux serveur et Git | À faire | T-001 | Conf réel et fichiers relus, état Git distant confirmé |
| T-003 | Socle et sécurité | À faire | T-002 | API cohérente, stockage privé, sessions et permissions testés |
| T-004 | Règles identité/fusion/calques | À faire | T-001 | Spécification et décisions explicitement validées |
| T-005 | Modèle de données et migrations | Bloquée | T-003, T-004 | Schéma relu, tests et restauration validés |
| T-006 | Premier parcours compte/arbre/personne | À faire | T-005 | Parcours et droits testés sur les deux interfaces |
| T-007 | Filiations, unions, navigation | À faire | T-006 | Relations et affichage testés, cas limites couverts |
| T-008 | Médias, sources et calques | À faire | T-004, T-006 | Attribution, visibilité et conflits testés |
| T-009 | Rapprochement et fusion contrôlée | À faire | T-007, T-008 | Rapport de comparaison, validation, atomicité et récupération testés |
| T-010 | Import et préparation de production | À faire | T-009 | Import répétable, rapprochements contrôlés, sauvegarde et retour arrière testés |

## Format d’une tâche
ID, objectif, statut, responsable/session, dépendances, fichiers, risques, critères d’acceptation, preuves, décision liée et prochaine action.

## Règles
Une tâche proposée n’est pas engagée ; une tâche codée n’est pas nécessairement testée. Ne pas annoncer de pourcentage d’avancement sans base mesurable. Tout changement de périmètre explicite ses effets sur le planning.
