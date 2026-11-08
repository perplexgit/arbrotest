# ADR-0009 — Import et export GEDCOM comme exigence de conception

Date : 8 novembre 2026. Statut : exigence exprimée par l’utilisateur et retenue ; profils techniques encore proposés. Aucun importateur ou exportateur n’est implémenté dans ce lot documentaire.

## Besoin accepté
Permettre l’import et l’export de la généalogie au format GEDCOM. Prévoir cette interopérabilité avant de figer le modèle métier.

## Effets sur la conception
L’import doit respecter la fiche unique et la conservation des divergences. Les contributions, sources documentaires et provenance d’import doivent pouvoir être distinguées ; la forme exacte de leur stockage reste à concevoir. Ne pas confondre le compte importateur avec l’auteur historique de toutes les recherches.

## Propositions à arbitrer, pas encore des choix acceptés
- GEDCOM 7.0 comme cible moderne et 5.5.1 comme compatibilité d’import/export.
- GEDZIP pour les médias, éventuellement dans un lot ultérieur.
- Analyse en préparation, rapprochement et rapport avant application.
- Gestion du réimport sans duplication et conservation des éléments non compris.
- Export de synthèse, de contributions sélectionnées ou de toutes les informations autorisées : politique à définir.

## Limites
Les permissions, comptes et calques propres à Arbroscope ne sont pas promis comme intégralement transportables par GEDCOM. Un échange GEDCOM ne remplace pas une sauvegarde native complète. Pas de promesse de compatibilité parfaite avec tous les logiciels ni de support exhaustif immédiat.

## Références publiques consultées
- https://gedcom.io/specifications/FamilySearchGEDCOMv7.html
- https://gedcom.io/specifications/ged551.pdf
- https://gedcom.io/techfaqs/

## Liens
[Décision d’identité et de visibilité](ADR-0008-identite-contributions.md) · [Planning](../PLANNING.md).
