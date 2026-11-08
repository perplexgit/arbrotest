# SPEC-001 — Rendre les règles structurantes non ambiguës

Statut : partiellement validée le 8 novembre 2026 (fiche unique, divergences et choix 1B/2A/3A). Les questions restantes se traitent dans le chantier métier de Travail en cours.

| Sujet | Question à trancher | Effet sur la conception |
|---|---|---|
| Appartenance | Compte, personne, gestion : quel lien ? | Cardinalités et périmètres de droits |
| Identité | Importateur propose, personne habilitée confirme ; définir le rôle exact et les preuves visibles | Workflow et confidentialité |
| Attente | Que peut-on saisir pendant la vérification ? | Doublons candidats et blocages |
| Réunion | Qui valide le rapport et administre ensuite ? | Autorisations et gouvernance |
| Calque | Fiche entière, champs ou assertions ? | Structure et versions |
| Contradiction | Contributions intégrées immédiatement visibles aux lecteurs autorisés ; synthèse et usage dans les calculs à définir | Synthèse et moteur de relations |
| Correction | Comment défaire une erreur après contributions ? | Historique et récupération |
| Déconnexion | Que devient un ensemble séparé par suppression de lien ? | Définition formelle d’arbre |
| Personnes vivantes | Qui voit et recherche quoi ? | Tous les accès et suggestions |

## Livrable
Réponses datées aux six scénarios du chantier métier, règles retenues et critères de test ; questions différées clairement isolées. Ne pas présenter une proposition technique comme une décision de l’utilisateur.

## Import futur
Les enregistrements historiques, notamment #mariage, devront être compris depuis le code et les données source avant conversion ; aucune structure supposée ne doit être importée aveuglément.

## Résolutions partielles — choix 1B, 2A et 3A du 8 novembre 2026
Cette spécification n’est plus entièrement ouverte : les résolutions ci-dessous complètent les questions initiales, qui gardent leurs aspects non résolus.

| Sujet | Accepté | Encore ouvert |
|---|---|---|
| Identité | Proposition de l’importateur, confirmation par une personne habilitée sur la fiche | Définition de l’habilitation, cas où l’importateur est lui-même habilité |
| Responsable absent | Dossier en attente de l’administrateur général | Désignation et procédure de cette administration |
| Divergence | Conservation des versions, sans écrasement ; visibilité immédiate après intégration autorisée | Valeur de synthèse et cartes compactes |
| Droits | Lecture limitée aux lecteurs déjà autorisés ; pas de pouvoir supplémentaire acquis | Gouvernance complète des ensembles |
| GEDCOM | Import et export demandés | Profils, médias, politique d’export et mécanisme de réimport |

### Cas de référence à construire
Marie existe avec naissance en 1921 ; un import propose 1922. Une divergence de date ne crée pas à elle seule une deuxième personne. Avant rattachement, l’identité est confirmée selon 1B/2A. Après intégration autorisée, la fiche unique conserve les deux affirmations, leurs attributions et provenances. Selon 3A, les lecteurs déjà autorisés voient la nouvelle affirmation sans attendre un arbitrage éditorial de sa valeur.

Aucun test n’est annoncé exécuté : il s’agit de comportements à implémenter. Voir [ADR-0008](../decisions/ADR-0008-identite-contributions.md) et [ADR-0009](../decisions/ADR-0009-gedcom.md).

## Résolutions complémentaires — gouvernance et récupération (8 novembre 2026, 18:09 CET)

| Sujet | Accepté | Encore ouvert |
|---|---|---|
| Super-administrateur | Rôle de plateforme ; déblocages exceptionnels ; pas de propriété par défaut | Périmètre exact des droits |
| Consultation d’urgence | Possible, justifiée, limitée, journalisée ; journal réservé aux administrateurs ; pas de notification automatique | Politique de conservation |
| Traçabilité | Tout est tracé ; journaux append-only ; corrections par annulation/compensation | Schéma des événements |
| Annulation de rapprochement | Demande par administrateur d’ensemble ; validation par super-admin ou délégué | Délégation et périmètre |
| Délégation | Possible, explicite, limitée, révocable, tracée | Rôles délégables |
| Succession | Confirmation par personne de confiance de la plateforme ; formulaire explicite ; droits limités | Critères d’indisponibilité et composition du groupe |
| Récupération de compte | Lien/code e-mail unique ; nouveau mot de passe ; sessions invalidées | Durée du lien et règles anti-abus |
| Personnes de confiance | Plusieurs, comptes actifs obligatoires ; pas d’accès automatique aux généalogies | Nombre maximal et contrôles |
| Seuil de récupération | Deux confirmations ; procédure dégradée après 72 heures si une seule | Contrôles exacts de la procédure dégradée |

## Résolution complémentaire — désactivation immédiate des e-mails (8 novembre 2026, 19:07 CET)

| Sujet | Accepté | Encore ouvert |
|---|---|---|
| Notifications e-mail | Désactivables par contributeur ; effet immédiat, sans délai de grâce | Préférences et interface de réglage |
| Notifications interface | Obligatoires, non désactivables | Présentation et regroupement |
| Journalisation | Toutes les notifications, envoyées ou non, sont journalisées | Format et conservation |

Voir [ADR-0010](../decisions/ADR-0010-gouvernance-tracabilite.md) et [ADR-0011](../decisions/ADR-0011-comptes-recuperation.md).
