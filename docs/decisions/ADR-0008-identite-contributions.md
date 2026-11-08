# ADR-0008 — Identité unique et traitement des contributions importées

Date : 8 novembre 2026. Statut : principes et choix 1B / 2A / 3A acceptés dans la conversation, jusqu’à 17:23 CET. Implémentation : absente à ce stade.

## Contexte
L’utilisateur écarte l’idée d’un découpage exclusif en arbres sanguins. Il veut une seule fiche par personne, avec des calques lorsque les informations proviennent de contributeurs différents. Le cas de référence est un GEDCOM contenant une personne déjà présente avec une date différente.

## Décisions acceptées
1. Une seule fiche pour la personne ; une divergence n’autorise ni doublon automatique ni écrasement silencieux.
2. Les contributions et leurs provenances sont conservées. Un désaccord peut rester visible sans être immédiatement arbitré.
3. Choix 1B : l’importateur propose le rapprochement ; une personne habilitée sur la fiche existante confirme le rattachement.
4. Choix 2A : sans responsable disponible, le dossier attend une décision d’un administrateur général. Aucune prise de contrôle automatique ni responsabilité provisoire automatique.
5. Choix 3A : après confirmation d’identité et intégration autorisée, la contribution contradictoire est immédiatement visible aux lecteurs déjà autorisés sur la fiche, avec attribution et indication de divergence. Elle n’attend pas un examen éditorial supplémentaire de sa valeur.
6. Ajouter une contribution ne donne ni accès supplémentaire, ni droit de modifier la contribution d’autrui, ni administration implicite.

## Deux validations distinctes
La confirmation d’identité et l’intégration autorisée précèdent la publication sur la fiche. L’absence de modération préalable de la valeur (3A) ne dispense jamais de ce contrôle d’identité ou des droits.

## Alternatives écartées par les choix
Confirmation libre par l’importateur sans habilitation ; validation centrale systématique de tous les rapprochements ; gestion provisoire automatique des fiches sans responsable ; attente d’examen éditorial avant visibilité de chaque divergence.

## Questions qui restent ouvertes
Qui est habilité exactement ? Si l’importateur possède aussi cette habilitation, peut-il confirmer sa propre proposition ? Quelle valeur affiche la carte compacte ? Qui peut corriger, retirer ou arbitrer une contribution ? Comment gérer les filiations contradictoires et la récupération après erreur ? Quelle granularité pour un calque ?

## Portée et historique
Complète ADR-0004 et ADR-0005 pour le cas d’identité et de contribution. Ne décide pas de la gouvernance complète des ensembles après fusion et ne remplace pas silencieusement leurs anciennes règles. La proposition d’arbres sanguins exclusifs et de propagation automatique des droits n’est pas adoptée.

## Critères de test à réaliser
- Une simple ressemblance ne modifie pas l’identité existante.
- Un importateur non habilité ne confirme pas seul le rapprochement.
- Sans responsable, le dossier reste en attente d’administration générale.
- Après confirmation, les deux dates et leurs provenances sont conservées sur une seule fiche.
- La nouvelle date est visible aux lecteurs autorisés, sans élargir leur périmètre.
- Aucune permission d’autrui n’est acquise par cette contribution.

[Cas d’import](../specifications/SPEC-001-regles-a-valider.md) · [Vision](../VISION-ET-REGLES.md).
