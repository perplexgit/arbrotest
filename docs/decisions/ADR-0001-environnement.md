# ADR-0001 — Environnement de refonte séparé

Date : 2026-11-08 (formalisation de la conversation des 7–8 novembre).
Statut : Acceptée.
Validation : échanges utilisateur ; la synthèse initiale reste à relire.

## Contexte
L’utilisateur a choisi arbrotest.cque.fr pour tout refondre sans casser la production.

## Options
Modifier directement la production ; dupliquer app2 ; créer un environnement dédié.

## Décision ou proposition
Environnement dédié arbrotest ; base arbrotest distincte de arbroscope.

## Conséquences et limites
Autorise la refonte progressive. Nécessite une configuration, des secrets, des médias et des sessions distincts ; l’isolation système doit encore être vérifiée.

## Vérification et liens
T-002 ; exploitation/ENVIRONNEMENTS.md
Preuves de code et de tests : à compléter après vérification du dépôt et exécution.
Aucun commit historique n’est inventé.

## Évolution
Aucune décision remplaçante enregistrée. En cas de changement, ajouter une ADR liée et conserver celle-ci.
