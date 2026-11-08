# Feuille de route

Ordre de travail et critères de passage ; pas de calendrier inventé. L’état courant est dans Reprise, la prochaine action dans Travail en cours.

| Étape | Résultat attendu | Pour passer à la suite |
|---|---|---|
| T-001 puis T-011 : mémoire de projet | Documentation compréhensible et reliée au réel | Première édition publiée ; nouvelle édition relue et vérifiée après livraison |
| T-002/T-003 : socle | Configuration et accès cohérents | Points d’entrée, sessions, secrets et connexion de test vérifiés |
| T-004 : règles métier | Scénarios d’identité/fusion/calques résolus | Règles structurantes acceptées |
| T-005 : données | Schéma et migrations | Contraintes, cas limites et restauration testés sur base dédiée |
| T-006 : premier parcours | Compte, démarrage et première personne | Parcours et autorisations démontrés sur les deux usages |
| T-007 : relations | Filiations, unions et navigation | Cas pertinents et incohérences testés |
| T-008 : contributions | Calques, sources et médias | Versions, droits et visibilité vérifiés |
| T-009 : convergence | Rapprochement et fusion contrôlée | Comparaison, validation, cohérence et récupération démontrées |
| T-010 : reprise et production | Import contrôlé et préparation de bascule | Import répétable, sauvegarde, comparaison et retour arrière |

## Pourquoi cet ordre
La façon de fusionner et de préserver les versions peut changer le modèle de données. Elle doit précéder les tables définitives. L’étude du serveur peut avancer parallèlement à cette clarification métier.

## Ce qui est vraiment planifié maintenant
Les deux premiers chantiers détaillés se trouvent dans [Travail en cours](TRAVAIL-EN-COURS.md). Les étapes suivantes sont des jalons à affiner, pas des lots prêts à coder ni des durées engagées.

## Changer le planning
Expliquer le changement de priorité ou périmètre et ses dépendances. Une estimation future doit mentionner ses hypothèses. Ne pas publier un pourcentage sans méthode de calcul utile.

## Interopérabilité et arbitrages du 8 novembre
Importer et exporter GEDCOM est une exigence transversale à intégrer avant T-005 (modèle de données). La réalisation du parseur/exporteur reste à planifier après définition des profils et règles ; aucun support exhaustif immédiat n’est promis. T-004 a résolu une partie des scénarios d’identité et de visibilité via les choix 1B/2A/3A. Les règles de synthèse, retrait et réparation restent bloquantes pour les portions correspondantes du modèle.

## Gouvernance et récupération — 8 novembre, 18:09 CET
Les règles de gouvernance, traçabilité, annulation, délégation, succession et récupération sont précisées dans ADR-0010 et ADR-0011. Elles doivent être intégrées avant T-005 (modèle de données) : le journal d’événements, les rôles et les flux de récupération influencent le schéma. La réalisation reste à planifier ; aucun support technique n’est implémenté.
