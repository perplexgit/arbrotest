# ADR-0006 — Racine web et exposition HTTP

Date : 2026-11-08 (formalisation de la conversation des 7–8 novembre).
Statut : Proposée ; correction prioritaire.
Validation : échanges utilisateur ; la synthèse initiale reste à relire.

## Contexte
Les snippets successifs contiennent des contradictions : API inaccessible, dérivés photo publics malgré droits annoncés, abandon injustifié de public/.

## Options
Racine projet avec refus explicites ; public/ contenant les deux interfaces et les points d’entrée.

## Décision ou proposition
Réexaminer une racine public/ minimale tout en conservant les deux interfaces. Ne pas déplacer automatiquement le code existant avant audit et accord.

## Conséquences et limites
Les deux modèles peuvent servir deux interfaces. Protéger aussi les documents nouvellement créés et les fichiers cachés ; vérifier les règles effectives et les handlers PHP.

## Vérification et liens
T-002 ; T-003 ; ARCHITECTURE.md
Preuves de code et de tests : à compléter après vérification du dépôt et exécution.
Aucun commit historique n’est inventé.

## Évolution
Aucune décision remplaçante enregistrée. En cas de changement, ajouter une ADR liée et conserver celle-ci.
