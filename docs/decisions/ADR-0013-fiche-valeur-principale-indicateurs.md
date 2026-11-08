# ADR-0013 — Valeur principale et accès discret aux versions

Date : 8 novembre 2026. Décisions acceptées entre 19:43 et 19:48 CET.
Statut : accepté dans la conversation ; à implémenter. Aucun test fonctionnel exécuté.

## Portée
Complète [ADR-0012](ADR-0012-propositions-divergences-certitude.md) et précise l’affichage des versions sur la fiche personne. Cette décision ne définit pas encore toute la procédure de refus ou de demande de complément.

## Valeur principale après validation
Quand l’administrateur valide une proposition, celle-ci devient la valeur principale affichée sur la fiche. L’ancienne valeur reste conservée comme version alternative consultable, avec son auteur et son historique. La validation ne supprime ni la divergence ni les contributions antérieures.

Exemple : Paul indique 1921 ; Claire propose 1922. Après validation administrative de la proposition de Claire, 1922 devient la valeur principale ; 1921 reste une version alternative attribuée et consultable. Le niveau de certitude déclaré reste distinct de la validation administrative.

## Règles IHM acceptées
- La fiche affiche par défaut les informations principales, sans dérouler l’historique ni toutes les versions.
- Un indicateur discret et cliquable est placé près de l’information concernée lorsqu’il existe des versions alternatives, une proposition en attente, un historique ou un autre détail utile à consulter.
- En l’absence de ces détails, aucun indicateur ni coche n’est affiché. Une valeur simplement validée ne reçoit donc pas systématiquement une coche verte.
- L’utilisateur peut accéder facilement et rapidement aux détails de l’information sans quitter la fiche, puis revenir à la lecture synthétique.
- Les détails permettent de consulter, selon les droits d’accès, les versions et leurs auteurs, les propositions et leur certitude déclarée, les documents associés et les décisions datées.
- L’accès aux détails n’élargit aucun droit de consultation.

## Couleurs et symboles : propositions non arrêtées
Un système de couleurs et de symboles est envisagé, mais sa légende exacte reste à valider. Les pistes évoquées sont : vert pour une validation à consulter, orange pour une attente, rouge pour une contestation à examiner, neutre pour un historique ou des alternatives. Le statut de contestation reste à définir. Aucune de ces pistes ne justifie l’affichage d’un indicateur sans détail utile. Une ancienne version n’est pas classée fausse ni affichée en rouge au seul motif qu’une autre version est devenue principale. Les pourcentages de certitude ne sont pas assimilés aux couleurs de statut.

## Critères de test à réaliser
- La validation de 1922 en fait la valeur principale sans supprimer 1921, son attribution ou son historique.
- Une information sans version, proposition, historique ni autre détail utile ne présente aucune coche.
- Une information comportant des détails utiles présente un accès discret à proximité.
- L’activation de cet accès révèle les détails de la bonne information sans quitter la fiche.
- Les détails ne sont pas développés par défaut et restent limités aux droits du lecteur.
- Une alternative conservée n’est pas signalée comme fausse du seul fait de son remplacement en valeur principale.

## Détails restant à définir
Légende finale des couleurs et symboles ; présentation du panneau ou autre composant de détail ; regroupement de plusieurs statuts pour une même information ; procédure de refus et de demande de complément. Aucun changement PHP, SQL ou de stockage n’est défini ni exécuté par cette décision documentaire.
