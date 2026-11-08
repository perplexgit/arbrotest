# ADR-0002 — Interfaces smartphone et PC avec cœur commun

Date : 2026-11-08 (formalisation de la conversation des 7–8 novembre).
Statut : Acceptée comme direction, détails ouverts.
Validation : échanges utilisateur ; la synthèse initiale reste à relire.

## Contexte
Le projet doit servir réellement les usages smartphone et PC sans multiplier les règles métier.

## Options
Interface unique responsive ; deux interfaces indépendantes ; deux interfaces avec cœur partagé.

## Décision ou proposition
Deux interfaces adaptées, cœur et API communs. Réutiliser les composants utiles plutôt que les dupliquer systématiquement.

## Conséquences et limites
Coût de maintenance des vues distinctes ; cohérence fonctionnelle à tester. Ce choix est indépendant du choix DocumentRoot public/.

## Vérification et liens
T-003 ; ARCHITECTURE.md
Preuves de code et de tests : à compléter après vérification du dépôt et exécution.
Aucun commit historique n’est inventé.

## Évolution
Aucune décision remplaçante enregistrée. En cas de changement, ajouter une ADR liée et conserver celle-ci.
