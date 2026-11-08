# Code et documentation maintenables

## Objectif
Un autre développeur doit comprendre responsabilités, règles, effets et limites sans interroger l’auteur. Les commentaires expliquent surtout le pourquoi, pas la syntaxe.

## Commenter utilement
- Module : responsabilité, dépendances, limites et décisions associées.
- Fonction importante : paramètres, résultat, erreurs et effets de bord.
- Algorithme sensible : invariants, cas limites, bornes et justification.
- Migration : prérequis, transformation et stratégie de récupération.
- Référence métier : lien ou identifiant ADR/SPEC lorsqu’il explique un choix.

Ne jamais inclure de secrets, de données familiales ou de commentaire qui promet une sécurité non implémentée. Mettre commentaires et code à jour ensemble.

## Qualité de contribution
Contrôles serveur, validation, gestion des erreurs non révélatrice, responsabilités séparées et tests de refus. Ne pas dupliquer les règles entre mobile et PC.

## Une information, une référence
Besoin dans Vision ; architecture dans Architecture ; pourquoi dans ADR ; état dans Reprise ; action et passation dans Travail en cours ; événement dans Journal. Les autres documents pointent vers la référence plutôt que répéter son statut.

## Fin d’intervention
Relire code, tests et documents touchés. Écrire ce qui est fait, non fait, testé et attendu. Ne pas obliger à modifier tous les Markdown pour une correction locale. Créer de nouveaux documents seulement pour une vraie question autonome et durable.
