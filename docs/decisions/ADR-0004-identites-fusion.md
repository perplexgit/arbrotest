# ADR-0004 — Réunir les généalogies qui se recoupent

Formalisation : 8 novembre 2026. Statut : Exigence retenue, mécanisme ouvert.

## Problème
L’utilisateur refuse des doublons durables et demande la vérification des parties communes.

## Options
Copies indépendantes, fiche partagée avec arbres durablement séparés, convergence contrôlée.

## Choix ou proposition
Après confirmation de l’identité, examiner les branches et fusionner les arbres concernés.

## Conséquences
Évite les copies durables mais impose validation, gestion des contradictions, gouvernance et correction d’erreur.

## Questions restantes et vérification
Un candidat n’est pas une identité confirmée. Le validateur, le rapport et les droits après fusion restent à définir.

[Document associé](../specifications/SPEC-001-regles-a-valider.md). L’existence de cette fiche ne prouve pas un code ou un test : consulter l’état de reprise et les preuves du travail correspondant. Une décision incompatible future doit être liée comme remplaçante.

## Complément du 8 novembre 2026
Le découpage exclusif en arbres sanguins n’est pas retenu. L’utilisateur confirme une fiche unique par personne et la conservation de contributions concurrentes. La procédure de rapprochement d’identité est précisée dans [ADR-0008](ADR-0008-identite-contributions.md), sans préjuger toute la gouvernance de fusion des ensembles. L’ancienne question « qui confirme l’identité ? » reçoit une réponse de principe ; le rôle habilité reste à définir précisément.
