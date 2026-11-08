# Conventions de code et commentaires

Statut : convention documentaire initiale, à enrichir avec le socle choisi. Aucun framework imposé.

## Responsabilités
Interfaces : présentation et interactions ; API : entrées/sorties HTTP ; cœur : règles métier ; configuration : initialisation. Les autorisations sont vérifiées côté serveur à chaque action sensible, pas seulement dans l’affichage.

## Commentaires attendus
- Module : rôle, responsabilités, dépendances, règles de sécurité et liens ADR/SPEC pertinents.
- Fonctions importantes : paramètres, résultat, erreurs et effets de bord ; types explicites lorsqu’ils sont établis.
- Algorithmes : invariants, décisions non évidentes, cas limites et raisons des bornes.
- Migrations : objectif, prérequis, effets sur les données et procédure de récupération.
- Ne pas paraphraser chaque instruction. Ne jamais ajouter de secrets ou d’informations personnelles dans les commentaires.
- Actualiser code, commentaires et documents ensemble.

## Format de référence
`Voir ADR-0004 et SPEC-001 : une similitude n’autorise pas une fusion silencieuse.`

## Revues
Vérifier lisibilité, validation des entrées, permissions, confidentialité, transactions si nécessaires, erreurs non révélatrices, tests et conséquences sur les deux interfaces. Les choix précis deviennent des ADR lorsqu’ils structurent le projet.
