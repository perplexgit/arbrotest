# ADR-0002 — Adapter les interfaces, partager les règles

Formalisation : 8 novembre 2026. Statut : Direction retenue.

## Problème
Smartphone et PC n’ont pas la même ergonomie ; les règles doivent rester cohérentes.

## Options
UI responsive commune ; applications indépendantes ; présentations adaptées avec cœur partagé.

## Choix ou proposition
Conserver des présentations adaptées et un cœur commun ; réutiliser les composants pertinents, responsive compris.

## Conséquences
Liberté de présentation, mais coût de maintenance et de tests supérieur à une vue unique. Pas deux algorithmes de droits ou de fusion.

## Questions restantes et vérification
Rendu exact, sélection de vue, appareils intermédiaires et composants communs à définir. La racine public/ est un choix distinct.

[Document associé](../ARCHITECTURE.md). L’existence de cette fiche ne prouve pas un code ou un test : consulter l’état de reprise et les preuves du travail correspondant. Une décision incompatible future doit être liée comme remplaçante.
