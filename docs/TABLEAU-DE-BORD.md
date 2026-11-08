# Arbroscope — tableau de bord du projet

> Comprendre ce que nous construisons, savoir ce qui fonctionne et reprendre le prochain travail.

## 1. Le projet en une minute
Arbroscope doit permettre de démarrer une généalogie indépendante, de la consulter sur smartphone ou PC, et de la réunir avec une autre généalogie lorsqu’une personne commune est confirmée.

La réunion ne doit pas effacer les différences : les versions des personnes sont conservées sous forme de calques appartenant à leurs auteurs. Les droits de visite, de contribution et d’administration doivent rester distincts.

**La difficulté centrale est de réunir des identités et des relations sans confondre les personnes, perdre les versions ou transférer abusivement des droits.** Le dessin de l’arbre n’est qu’une partie du projet.

[Lire les scénarios et les règles](VISION-ET-REGLES.md).

## 2. La situation réelle
Le site de production reste en place. Le chantier arbrotest dispose d’un routeur et de deux écrans de démonstration. Les comptes, les fiches généalogiques, les calques et les fusions ne sont pas encore développés dans le code publié.

Le premier code (2aece4e), la première documentation (bd3be37), sa reconstruction (fbe567f) et la règle de mise à jour obligatoire dans req.md (0a14c94) sont publiés et ont été contrôlés sur GitHub le 8 novembre 2026. La publication technique est vérifiée ; la qualité documentaire reste à apprécier à l’usage. Voir la [revue du dépôt](revues/2026-11-08.md).

L’[état de référence](REPRISE.md) contient les preuves et limites, sans obliger à les répéter dans chaque document.

## 3. Comment le futur système s’organise
```mermaid
flowchart LR
    M[Interface smartphone] --> H[Entrées HTTP communes]
    P[Interface PC] --> H
    H --> S[Services métier et droits]
    S --> B[(Données généalogiques)]
    S --> F[Médias et contributions]
```
Ce schéma décrit la cible, pas une implémentation déjà présente. Les présentations peuvent différer ; les règles d’identité, de droits et de fusion sont communes. [Comprendre la technique](ARCHITECTURE.md).

## 4. La prochaine étape concrète
Deux chantiers peuvent avancer sans se gêner :

| Travail | Question à résoudre | Résultat attendu |
|---|---|---|
| Établir le socle réel | Que fait exactement le serveur et que faut-il corriger avant d’ajouter du métier ? | Inventaire et proposition cohérente de routage, sessions, API et accès privés |
| Définir les règles structurantes | Qui décide d’une identité, d’une fusion et de ce qui est visible après ? | Six scénarios tranchés et des critères testables avant de créer les tables |

Le [travail en cours](TRAVAIL-EN-COURS.md) précise où reprendre. Le [planning](PLANNING.md) explique l’ordre et les critères de passage, pas des dates inventées.

## 5. Pourquoi ces choix ?
| Choix | Intérêt | Coût ou vigilance |
|---|---|---|
| Environnement séparé | Préserver l’existant | Isolation effective à vérifier |
| Deux interfaces et un cœur | Ergonomie adaptée sans règles dupliquées | Davantage de présentation et de tests |
| Fusion après identité confirmée | Éviter les généalogies doublons durables | Gouvernance, conflits et réparation à concevoir |
| Calques d’auteurs | Conserver les versions et leur provenance | Affichage, droits et calculs plus exigeants |
| Documentation liée au code | Transmettre le projet sans relire les conversations | Mise à jour avec les changements réels |

[Voir les décisions, alternatives et limites](decisions/README.md).

## 6. Vous arrivez comme développeur ?
Lisez les règles, l’état réel, puis le [guide développeur](GUIDE-DEVELOPPEUR.md). Il mène aux fichiers présents et aux tests du prototype. Prenez ensuite un périmètre de travail, consultez ses décisions et définissez sa réussite avant d’écrire du code.

## 7. Retrouver l’histoire et poursuivre
- [Journal des évolutions](JOURNAL.md) : les événements qui expliquent le présent.
- [Travail en cours](TRAVAIL-EN-COURS.md) : le point de passage entre sessions.
- [Méthode de contribution](qualite/CONVENTIONS-DE-CODE.md) : code, commentaires et mise à jour ciblée.
- [req.md](../req.md) : entrée courte pour une nouvelle conversation.

## Derniers arbitrages métier — 8 novembre, 17:23 CET
Fiche unique, contributions et divergences conservées ; import/export GEDCOM requis. Rapprochement proposé par l’importateur et confirmé par habilité ; sans responsable, attente de l’administration générale ; après intégration autorisée, visibilité immédiate des contributions aux lecteurs déjà autorisés. [Décisions et limites](decisions/ADR-0008-identite-contributions.md) · [Interopérabilité](decisions/ADR-0009-gedcom.md). Ces comportements restent à développer.

## Derniers arbitrages métier — 8 novembre, 18:09 CET
Gouvernance et récupération précisées : super-administrateur de plateforme, consultation d’urgence justifiée et journalisée, traçabilité totale avec journaux append-only, annulation de rapprochement validée par le super-administrateur ou délégué, délégation explicite, succession par confirmation d’une personne de confiance de la plateforme. Récupération ordinaire par e-mail ; personnes de confiance multiples avec comptes actifs ; seuil de deux confirmations, procédure dégradée après 72 heures. [ADR-0010](decisions/ADR-0010-gouvernance-tracabilite.md) · [ADR-0011](decisions/ADR-0011-comptes-recuperation.md). Ces comportements restent à développer.
