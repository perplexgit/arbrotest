# ADR-0005 — Conserver les versions et leurs auteurs

Formalisation : 8 novembre 2026. Statut : Exigence retenue, modèle ouvert.

## Problème
Les versions d’une personne ne doivent pas être écrasées par la fusion.

## Options
Dernière écriture gagnante, valeur imposée, contributions superposables.

## Choix ou proposition
Conserver le principe des calques appartenant à leurs auteurs, sans transfert implicite de maîtrise après fusion.

## Conséquences
Préserve provenance et différences ; demande une synthèse lisible et un traitement des relations contradictoires.

## Questions restantes et vérification
Granularité, droits de correction, affichage et usage dans les calculs ouverts. Aucune fiche canonique imposée.

[Document associé](../specifications/SPEC-001-regles-a-valider.md). L’existence de cette fiche ne prouve pas un code ou un test : consulter l’état de reprise et les preuves du travail correspondant. Une décision incompatible future doit être liée comme remplaçante.

## Complément du 8 novembre 2026
L’utilisateur accepte de conserver un désaccord visible plutôt que choisir immédiatement une seule valeur. Après intégration autorisée sur une identité confirmée, la contribution est visible immédiatement des lecteurs déjà autorisés (choix 3A). Cette visibilité ne valide pas sa vérité et n’élargit pas les droits. Voir [ADR-0008](ADR-0008-identite-contributions.md). Granularité, arbitrage et retrait restent ouverts.
