# État réel — point de référence unique

Contrôle GitHub du 8 novembre 2026 : HEAD observé `bd3be37ab2bd09b566863390d94de83a7ad9ff07`. Cette édition documentaire est préparée sur cette base ; elle n’est pas présumée déjà publiée.

| Élément | État constaté | Preuve et limite |
|---|---|---|
| Premier code | Publié | Commit 2aece4e, historique GitHub vérifié |
| Première documentation | Publiée | Commit bd3be37 et documents lus |
| Routeur | Prototype présent | index.php relu ; session, User-Agent et redirections |
| Interfaces | Deux démonstrations | app/index.php et desktop/index.php relus ; titres et liens seulement |
| Site de refonte | Réponses initiales rapportées | Racine 302, deux pages 200 dans les sorties utilisateur ; pas de nouveau test réseau ici |
| Apache | Vérification initiale rapportée | Syntax OK ; configuration effective complète non relue |
| Accès .git | Refus initial rapporté | Sortie HTTP 403 fournie ; ne valide pas toutes les protections |
| Base et compte | Droits rapportés | arbrotest@localhost avec droits sur arbrotest.* ; connexion PHP non démontrée |
| Identifiants | Emplacement convenu | Hors projet ; contenu, présence et permissions non inspectés |
| Métier | Non implémenté dans le code publié | Pas de comptes, personnes, relations, calques, médias ou fusion |
| Sessions | Démarrage dans le routeur | Pas d’initialisation commune ni d’isolation démontrée par le code |
| Tests automatisés | Non présents dans l’état examiné | Les contrôles décrits sont manuels ou proposés |
| Nouvelle documentation | Livraison préparée | Application, publication et relecture à confirmer |

## Continuité
[Travail en cours](TRAVAIL-EN-COURS.md) est la passation opérationnelle. [Planning](PLANNING.md) donne l’ordre des livrables. Ne pas recopier ces statuts dans tous les documents.

## Actualisation
Une ligne change après un fait nouveau vérifié. La preuve indique code lu, résultat utilisateur ou test exécuté. Une commande proposée n’est pas un résultat. Après publication, constater GitHub et noter le résultat lors de la mise à jour utile suivante ; éviter une boucle de commits qui ne feraient que vérifier le commit précédent.
