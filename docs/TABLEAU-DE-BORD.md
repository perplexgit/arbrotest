# Tableau de bord

État documentaire initial : 2026-11-08. Source : conversation de lancement jusqu’à la demande de création documentaire à 09:16 CET. Aucun commit de livraison documentaire encore vérifié.

## Situation
| Domaine | État | Preuve / limite |
|---|---|---|
| Production | À préserver | Base `arbroscope`, domaine distinct |
| Environnement refonte | Socle partiellement installé | Dossiers et réponses HTTP transmis par l’utilisateur |
| Apache | Syntaxe validée | `Syntax OK` rapporté ; configuration effective à relire |
| Interfaces de test | Accessibles | `/app/` et `/desktop/` : 200 ; racine : 302 vers desktop |
| Git local | Initialisé | Répertoire Git séparé, sortie utilisateur |
| GitHub | Dépôt privé identifié | `perplexgit/arbrotest`, vide lors de la consultation précédente ; premier push non confirmé |
| Base refonte | Droits configurés | Grants `arbrotest@localhost` transmis ; connexion applicative non testée |
| Modèle métier | À spécifier | Les exemples SQL de conversation ne sont pas un schéma validé |
| Documentation | Livraison initiale préparée | Installation, commit et push à confirmer |

## Priorités
1. T-001 : installer, relire et publier cette documentation.
2. T-002 : vérifier le dépôt et la configuration effective sans toucher à la production.
3. T-003 : corriger les incohérences API, photos, sessions et permissions.
4. T-004 : valider les règles d’identité, de fusion et de propriété des contributions.

## Accès documentaire
- [Vision](VISION-ET-REGLES.md) · [Architecture](ARCHITECTURE.md)
- [Planning](PLANNING.md) · [Journal](JOURNAL.md) · [Reprise](REPRISE.md)
- [Décisions](decisions/README.md) · [Spécifications](specifications/README.md)
- [Environnements](exploitation/ENVIRONNEMENTS.md) · [Installation](exploitation/INSTALLATION.md)
- [Code et commentaires](qualite/CONVENTIONS-DE-CODE.md) · [Tests](qualite/STRATEGIE-DE-TESTS.md)

## Blocages à ne pas oublier
- L’API a été interdite par Apache dans les exemples précédents, bien qu’elle soit prévue pour être appelée par les interfaces.
- Les photos affichables ont été décrites à la fois comme privées et comme directement accessibles : stratégie à unifier.
- Le comportement de fusion et la gouvernance après fusion ne sont pas définis.
- La protection des données et l’isolation système ne sont pas démontrées par de simples dossiers séparés.
