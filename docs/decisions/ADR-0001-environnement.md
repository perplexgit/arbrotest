# ADR-0001 — Isoler la refonte

Formalisation : 8 novembre 2026. Statut : Retenu.

## Problème
La refonte touche les données et les droits ; elle ne doit pas casser le site en service.

## Options
Modifier la production, app2 sous le même site, ou environnement dédié.

## Choix ou proposition
Arbrotest est le chantier séparé, avec sa base arbrotest ; arbroscope reste la production.

## Conséquences
Permet une évolution progressive ; exige d’établir les accès et les écritures réels. Dossiers et base distincts ne sont pas une barrière système absolue.

## Questions restantes et vérification
Vérifier le niveau d’isolation et la récupération dans le chantier technique.

[Document associé](../exploitation/ENVIRONNEMENTS.md). L’existence de cette fiche ne prouve pas un code ou un test : consulter l’état de reprise et les preuves du travail correspondant. Une décision incompatible future doit être liée comme remplaçante.
