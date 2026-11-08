# ADR-0012 — Propositions divergentes et certitude déclarée

Date : 8 novembre 2026, décisions acceptées entre 19:28 et 19:33 CET.
Statut : accepté dans la conversation ; à implémenter. Aucun test fonctionnel exécuté.

## Contexte et portée
Cette décision complète [ADR-0008](ADR-0008-identite-contributions.md), [ADR-0010](ADR-0010-gouvernance-tracabilite.md), [ADR-0011](ADR-0011-comptes-recuperation.md) et [SPEC-001](../specifications/SPEC-001-regles-a-valider.md). Pour les contributions divergentes décrites ici, elle précise la distinction entre visibilité immédiate de la proposition et validation administrative. Les formulations antérieures laissant ouvert le principe de l’auto-confirmation ne doivent pas être interprétées comme une remise en question de ce principe accepté.

## Décisions
1. L’importateur peut auto-confirmer la correspondance entre un enregistrement importé et une personne existante. Cela ne vaut pas validation des informations importées.
2. Une information divergente apparaît comme proposition attribuée à son auteur : par exemple « version de Claire — en attente de validation par un administrateur ». Les informations existantes ne sont pas écrasées. Un lien de parenté supplémentaire proposé conserve également ce statut.
3. La proposition est visible par tous les lecteurs déjà autorisés à consulter la fiche, sans publication des données privées ni élargissement des droits.
4. La validation relève de l’administrateur de l’ensemble généalogique concerné, avec recours au super-administrateur en cas d’absence ou de blocage.
5. Avant soumission, Claire est avertie de la divergence sur la fiche de Paul : la valeur existante et la valeur proposée sont présentées ensemble. Elle indique si elle confirme sa version ou demande confirmation en cas de doute. La confirmation explicite pèse davantage dans l’examen de la modification, sans validation automatique.
6. Chaque information divergente porte un niveau de certitude déclaré par Claire, visible par l’administrateur avec la proposition et le document éventuel. Ce niveau est un choix déclaratif selon le barème ci-dessous, pas une probabilité calculée ni une validation administrative.

## Barème accepté
| Niveau | Signification | Document |
|---|---|---|
| 100 % | Claire confirme sa version sur la base d’un document joint et déposé sur le site | Obligatoire |
| 75 % | Claire est certaine de sa version sans document | Non fourni |
| 50 % | Claire a un doute et demande confirmation | Facultatif |
| 25 % | Claire formule une supposition | Facultatif |

100 % signifie « certitude déclarée avec document joint », pas « information déjà validée ». Le document reste à examiner par l’administrateur.

## Notifications
Les contributeurs concernés sont avertis de l’auto-confirmation dans l’interface et par e-mail, sous réserve des préférences e-mail. La désactivation des e-mails est immédiate ; les notifications interface restent obligatoires et toutes les notifications, envoyées ou non, sont journalisées conformément à ADR-0011.

## Cas de référence
La fiche de Paul indique une naissance en 1921. Claire importe 1922 et un parent supplémentaire. Le système lui signale la divergence avant soumission. Elle confirme sa version ou demande confirmation, et choisit le niveau de certitude adapté. Sa date et son lien de parenté restent présentés comme propositions attribuées, visibles aux lecteurs autorisés et en attente de validation administrative.

## Critères de test à réaliser
- Une divergence est présentée à Claire avant soumission avec les deux valeurs.
- La proposition affiche son auteur, son statut et sa certitude déclarée.
- Le niveau 100 % ne peut pas être soumis sans document joint et déposé sur le site.
- Les quatre niveaux du barème sont proposés avec leur signification.
- Une proposition en attente n’écrase pas les informations existantes et n’apparaît pas comme validée.
- Les lecteurs non autorisés ne gagnent aucun accès à la fiche.
- L’administrateur dispose de la divergence, de la position de Claire, du niveau déclaré et du document éventuel.
- Le niveau de certitude ne déclenche aucune validation automatique.

## Détails restant à définir
Formats et limites des documents déposés, droits d’accès aux pièces, contrôles de sécurité et conservation ; granularité de la validation, traitement du refus et des demandes de complément ; usage des propositions non validées dans les calculs de relations. Aucun schéma SQL ni mécanisme de stockage n’est décidé ici.
