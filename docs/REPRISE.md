# État réel — point de référence unique

Contrôle GitHub du 8 novembre 2026 : référence observée `0a14c94fbce2ffbc37212b1dd858a3160d2ef42a`. La reconstruction documentaire fbe567f et l’ajout de la règle obligatoire dans req.md sont publiés et relus. Cette preuve concerne le dépôt distant, pas la configuration effective du serveur.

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
| Sessions | Initialisation commune preparee dans ce lot | Nouveau cookie et dossier prive ; tests FPM et persistance encore a effectuer |
| Tests automatisés | Non présents dans l’état examiné | Les contrôles décrits sont manuels ou proposés |
| Nouvelle documentation | Publiée et relue | Reconstruction fbe567f ; lecture ciblée au commit 0a14c94 ; utilité à confirmer en situation de reprise |
| Documentation obligatoire | Publiée | Ajout à req.md dans 0a14c94, contenu relu |

## Décision et intervention en cours
L’utilisateur a accepté public/ comme seule racine web le 8 novembre 2026 à 15:48 CET. Git fonctionne sous jkl22 et le VirtualHost de test est identifié sur 80/443 selon les sorties fournies. Bascule Apache et tests reçus de l’utilisateur vers 15:59 CET ; la finalisation retire les originaux et corrige les liens vers public/. Les preuves sont dans exploitation/VALIDATION-PUBLIC-2026-11-08.md. La publication de la migration public/ est constatee dans 3ca55db sur GitHub.

## Continuité
[Travail en cours](TRAVAIL-EN-COURS.md) est la passation opérationnelle. [Planning](PLANNING.md) donne l’ordre des livrables. Ne pas recopier ces statuts dans tous les documents.

## Actualisation
Une ligne change après un fait nouveau vérifié. La preuve indique code lu, résultat utilisateur ou test exécuté. Une commande proposée n’est pas un résultat. Après publication, constater GitHub et noter le résultat lors de la mise à jour utile suivante ; éviter une boucle de commits qui ne feraient que vérifier le commit précédent.

## Avancement public/
La nouvelle racine est servie : sonde exacte, redirections et HTML attendus ; chemins internes testés en 403/404. Le nettoyage local retire uniquement les anciennes copies identiques et la sonde. Pas de validation des sessions, de la connexion DB ou de l’authentification à cette étape. [Preuves](exploitation/VALIDATION-PUBLIC-2026-11-08.md).

## Lot initialisation commune — etat de livraison
Reference distante relue : 3ca55db. Code bootstrap/config/Database et test CLI prepares ; installation, tests et publication de ce lot a constater. Les permissions Unix ont ete fournies ; le contexte de sessions necessite une regle SELinux d'ecriture ciblee. Aucune connexion reelle, correction de permission ou verification FPM n'est declaree reussie avant ses sorties. [Procedure](exploitation/SOCLE-PHP.md).
