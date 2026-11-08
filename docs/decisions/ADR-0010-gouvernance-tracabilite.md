# ADR-0010 — Gouvernance, traçabilité et succession

Date : 8 novembre 2026. Statut : principes acceptés dans la conversation jusqu’à 18:09 CET. Implémentation : absente à ce stade.

## Décisions acceptées
1. Un super-administrateur de plateforme existe pour gérer comptes, rôles, disponibilité du service et déblocages exceptionnels. Il n’est pas propriétaire par défaut de toutes les généalogies et n’acquiert pas automatiquement les droits de gestion d’un ensemble.
2. Le super-administrateur peut consulter exceptionnellement une fiche privée pour débloquer une situation. La consultation exige une justification écrite, une portée limitée, une durée limitée et une trace complète. Elle ne confère ni propriété permanente, ni droit de modification par défaut, ni droit de diffusion.
3. La consultation d’urgence est enregistrée dans un journal accessible aux administrateurs, sans notification automatique des responsables de la fiche. Le journal référence l’intervention, son motif, sa portée, sa durée et son résultat, sans exposer le contenu privé consulté.
4. La consultation du journal est elle-même tracée. Toute action significative est journalisée : connexions, modifications, décisions, accès, imports, exports, annulations et consultations.
5. Les journaux sont append-only et protégés contre modification ou suppression. Les erreurs sont réparées par annulation ou compensation explicite, sans effacer l’historique.
6. L’annulation d’un rapprochement peut être demandée par un administrateur de l’ensemble. Elle est validée ou refusée par le super-administrateur ou son délégué. La demande, la décision, la justification, les actions appliquées et leur résultat sont journalisés. L’annulation restaure une situation exploitable sans effacer l’historique ni détruire les contributions.
7. La validation peut être déléguée par le super-administrateur à des administrateurs de plateforme. La délégation est explicite, limitée, révocable et tracée.
8. En cas d’indisponibilité durable ou de décès du super-administrateur, une procédure de succession prédéfinie permet de désigner un successeur. La succession nécessite la confirmation explicite d’une personne de confiance de la plateforme, par un lien unique, temporaire et à usage unique, suivi d’un formulaire explicite. Toutes les étapes sont journalisées. Le successeur reçoit des droits limités à la continuité du service, sans devenir automatiquement propriétaire de toutes les généalogies ni recevoir un accès permanent à toutes les données privées.

## Formulaire de confirmation de succession
Le courriel explique concrètement les conséquences : droits du successeur, possibilité de consultation privée justifiée et journalisée, conservation des contributions et historiques, absence de propriété automatique. Il se termine par : « Êtes-vous d’accord pour activer la procédure de succession ? » avec les boutons « Oui, j’active la succession », « Non, je ne l’active pas » et « Je ne peux pas confirmer ».

Le formulaire confirme ensuite : l’indisponibilité ou le décès, la compréhension des conséquences, l’absence de pression ou d’usurpation, et la volonté d’activer la succession. Toute réponse négative, incertaine ou incomplète bloque la procédure.

## Alternatives écartées
Notification automatique des responsables lors d’une consultation d’urgence ; effacement des journaux ; annulation libre par l’administrateur d’ensemble sans validation ; succession automatique sur simple inactivité.

## Questions restantes
Critères précis d’indisponibilité, durée de la procédure, composition exacte du groupe de succession, périmètre exact des droits du successeur, politique de conservation des journaux.

## Critères de test à réaliser
- Une consultation d’urgence produit une entrée de journal complète.
- La consultation du journal produit elle-même une entrée.
- Aucun journal n’est modifié ou supprimé.
- Une annulation de rapprochement demande une validation explicite.
- Une délégation est tracée, limitée et révocable.
- La succession ne s’active pas sans confirmation complète de la personne de confiance.

[Lien avec l’identité](ADR-0008-identite-contributions.md) · [GEDCOM](ADR-0009-gedcom.md).
