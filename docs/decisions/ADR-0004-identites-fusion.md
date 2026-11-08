# ADR-0004 — Identités et fusion des arbres

Date : 2026-11-08 (formalisation de la conversation des 7–8 novembre).
Statut : Exigence acceptée ; mécanisme à définir.
Validation : échanges utilisateur ; la synthèse initiale reste à relire.

## Contexte
L’utilisateur refuse les arbres doublons durables et demande la fusion lors du partage confirmé d’une personne ou de sa propre appartenance.

## Options
Arbres indépendants avec copies ; arbres référencés mais toujours distincts ; convergence par fusion contrôlée.

## Décision ou proposition
Retenir la convergence après vérification. Une proposition de correspondance ne déclenche pas une fusion automatique.

## Conséquences et limites
Définir rapprochement, validation, examen des branches, conflits, gouvernance, confidentialité et récupération. Aucun algorithme ni modèle SQL définitif.

## Vérification et liens
T-004 ; T-009 ; SPEC-001
Preuves de code et de tests : à compléter après vérification du dépôt et exécution.
Aucun commit historique n’est inventé.

## Évolution
Aucune décision remplaçante enregistrée. En cas de changement, ajouter une ADR liée et conserver celle-ci.
