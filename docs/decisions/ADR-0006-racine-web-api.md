# ADR-0006 — Établir une frontière HTTP cohérente

Formalisation : 8 novembre 2026. Statut : Arbitrage ouvert.

## Problème
Les premiers snippets exposent la racine projet et bloquent l’API prévue ; ils doivent être rendus cohérents.

## Options
Racine projet avec refus explicites, ou public/ minimal contenant les deux interfaces et points d’entrée.

## Choix ou proposition
Évaluer public/ et préparer une migration avant déplacement. Ne pas confondre organisation HTTP et ergonomie.

## Conséquences
Moins de fichiers exposés par défaut, mais autorisations et configuration PHP restent nécessaires.

## Questions restantes et vérification
Relire la configuration effective, choisir les routes et tester les refus, sessions et accès médias.

[Document associé](../ARCHITECTURE.md). L’existence de cette fiche ne prouve pas un code ou un test : consulter l’état de reprise et les preuves du travail correspondant. Une décision incompatible future doit être liée comme remplaçante.
