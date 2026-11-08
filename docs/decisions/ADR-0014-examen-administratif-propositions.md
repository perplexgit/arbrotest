# ADR-0014 — Examen administratif des propositions

Date : 8 novembre 2026. Décision acceptée à 20:00 CET.
Statut : accepté dans la conversation ; à implémenter. Aucun test fonctionnel exécuté.

## Portée
Complète [ADR-0012](ADR-0012-propositions-divergences-certitude.md) et [ADR-0013](ADR-0013-fiche-valeur-principale-indicateurs.md). Précise les actions administratives qui y restaient ouvertes.

## Décisions acceptées
1. L’administrateur examine chaque information proposée séparément. Il peut valider une date sans valider le lien de parenté proposé dans le même import.
2. Valider : la proposition devient la valeur principale ; les versions antérieures restent conservées, attribuées et consultables, conformément à ADR-0013.
3. Demander un complément : la proposition reste en attente. L’administrateur formule une question précise ; le contributeur peut répondre ou joindre un document.
4. Refuser : la valeur principale ne change pas. La proposition reste conservée dans l’historique avec un motif de refus obligatoire.
5. Le contributeur est averti de la décision ou de la demande de complément.
6. Chaque décision est datée, attribuée à l’administrateur et conservée dans l’historique.
7. La compétence reste celle définie dans ADR-0012 : administrateur de l’ensemble concerné, avec recours au super-administrateur en cas d’absence ou de blocage.

## États à représenter
En attente ; complément demandé ; validé ; refusé. La certitude déclarée reste distincte de ces états et ne remplace pas l’examen administratif. Les indicateurs restent soumis à ADR-0013 : pas de coche sans détail utile, historique non déployé par défaut, accès limité aux lecteurs autorisés. La légende exacte des couleurs n’est pas arrêtée par cette décision.

## Cas de référence
Claire propose une naissance en 1922 et un parent supplémentaire. L’administrateur peut valider 1922, demander une pièce concernant le parent ou refuser ce lien avec justification. La naissance principale devient 1922 après validation ; l’ancienne valeur demeure consultable. Le traitement d’une proposition ne vaut pas acceptation globale de l’import. Claire est avertie du résultat ou de la demande de complément.

## Critères de test à réaliser
- Deux informations du même import peuvent recevoir des décisions différentes.
- Une validation met à jour la valeur principale sans effacer les versions précédentes.
- Une demande de complément conserve la proposition en attente et permet une réponse ou un document.
- Un refus exige un motif, conserve la proposition dans l’historique et ne change pas la valeur principale.
- Le contributeur est averti de chaque décision ou demande de complément.
- L’historique conserve la date, l’administrateur et la décision.
- Les autorisations de consultation et de validation restent respectées.

## Limites et suite
Les canaux précis et préférences des notifications de modération restent à préciser ; les règles e-mail propres à l’auto-confirmation ne sont pas étendues implicitement. Le retour exact d’une demande de complément vers l’examen et la réouverture d’une proposition refusée restent à définir. Prochaine étape envisagée : maquette de la fiche synthétique, du détail d’une information et de l’écran d’examen administratif. Aucun code, schéma SQL ou stockage n’est créé par cette décision documentaire.
