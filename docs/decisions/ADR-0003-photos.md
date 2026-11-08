# ADR-0003 — Protéger et attribuer les médias

Formalisation : 8 novembre 2026. Statut : Proposition.

## Problème
Les photos devront respecter la confidentialité et les contributions. Le chemin historique n’est pas une contrainte de la refonte.

## Options
Dossiers publics, stockage privé servi après contrôle, service externe.

## Choix ou proposition
Étudier originaux et dérivés privés, référencés et attribués, avec contrôle serveur avant lecture.

## Conséquences
Gestion plus explicite du cache, des traitements et du stockage ; ne pas confondre une variante de fichier avec une nouvelle contribution.

## Questions restantes et vérification
Visibilité, photo principale, rétention, suppression et dédoublonnage ouverts ; aucun partage en écriture de production.

[Document associé](../ARCHITECTURE.md). L’existence de cette fiche ne prouve pas un code ou un test : consulter l’état de reprise et les preuves du travail correspondant. Une décision incompatible future doit être liée comme remplaçante.
