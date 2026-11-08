# ADR-0007 — Transmettre la compréhension et le travail

Formalisation : 8 novembre 2026. Statut : Principe retenu.

## Problème
Plusieurs fenêtres et un futur développeur doivent poursuivre sans reconstituer les conversations.

## Options
Mémoire conversationnelle seule, nouvel outil de suivi, Markdown versionnés liés au code.

## Choix ou proposition
README et tableau de bord lisibles, état central, décisions, travail en cours et req.md.

## Conséquences
La mise à jour fait partie du travail ; elle ne doit pas devenir une deuxième application à maintenir. Les fenêtres ne sont pas synchronisées automatiquement.

## Questions restantes et vérification
La première édition publiée reste dans Git ; la nouvelle doit être testée à l’usage avant d’ajouter un autre outil.

[Document associé](../TRAVAIL-EN-COURS.md). L’existence de cette fiche ne prouve pas un code ou un test : consulter l’état de reprise et les preuves du travail correspondant. Une décision incompatible future doit être liée comme remplaçante.
