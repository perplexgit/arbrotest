# Le produit : scénarios, règles et limites

## 1. Le besoin
Permettre à chacun de commencer une généalogie sans administrer celles des autres. Lorsque des identités communes sont confirmées, faire converger les généalogies plutôt que conserver des copies indépendantes. Préserver les contributions et leurs auteurs.

La refonte doit servir smartphone et PC, tout en laissant la production fonctionner.

## 2. Exemple de bout en bout
### Claire commence
Claire crée un compte et commence sa généalogie. Elle peut gérer son espace initial ; cela ne lui donne aucun droit sur les informations de Paul. Le lien exact entre compte, personne et administration reste à définir.

### Claire visite chez Paul
Paul autorise Claire à consulter. Cette visite ne crée pas une appartenance généalogique, ne fusionne rien et ne donne pas un droit d’administration.

### Une personne paraît commune
Une fiche saisie par Claire ressemble à une fiche de Paul. Le système doit permettre une vérification. Un nom identique n’est pas une identité confirmée. La recherche ne doit pas devenir un moyen d’obtenir des données privées d’un autre ensemble.

### L’identité est confirmée
Les parties communes doivent être examinées et la réunion des arbres préparée. Les relations et contradictions comptent autant que les champs d’identité. Le résultat doit expliquer les éléments réunis et l’effet sur les droits avant une application contrôlée. Le rattachement d’identité est proposé par l’importateur et confirmé par une personne habilitée sur la fiche ; sans responsable disponible, le dossier attend l’administration générale. La validation de la fusion des ensembles et sa gouvernance restent à préciser.

### Deux versions existent
Claire indique 1921 comme année de naissance ; Paul indique 1922, avec une autre source. La réunion doit conserver les versions attribuées aux auteurs. Aucune règle « dernier auteur gagnant » ou fiche canonique imposée n’est validée.

### Une erreur a été commise
Si les deux fiches ne représentaient pas la même personne, la correction doit pouvoir être pensée même après de nouvelles contributions. Le mécanisme technique n’est pas encore choisi ; cette question doit précéder la conception de la fusion.

Ces scénarios décrivent le produit attendu, pas des fonctionnalités déjà codées.

## 3. Règles exprimées
| ID | Exigence |
|---|---|
| R-01 | Créer et administrer sa généalogie sans administration implicite d’autrui |
| R-02 | Conserver les visites autorisées des autres généalogies |
| R-03 | Un utilisateur ne doit pas appartenir généalogiquement à deux arbres indépendants ; préciser ce que signifie cette appartenance |
| R-04 | Une personne commune confirmée implique la fusion des arbres concernés |
| R-05 | Vérifier les tronçons et branches communes avant fusion |
| R-06 | Préserver les versions comme calques appartenant chacun à leur auteur |
| R-07 | Adapter smartphone et PC en gardant les règles métier communes |
| R-08 | Préserver l’existant et expliquer les choix et leur évolution |

Une simple correspondance candidate ne vaut pas identité confirmée. Le partage permanent d’une fiche entre deux arbres restant indépendants n’est pas la solution finale demandée.

## 4. Vocabulaire de travail
Compte : identité de connexion. Personne : être humain représenté. Fiche : représentation enregistrée ou affichée. Arbre : ensemble généalogique dont la définition formelle reste à préciser. Calque : version ou contribution attribuée à un auteur ; sa granularité reste ouverte. Visite : droit de lecture, pas appartenance. Fusion : réunion contrôlée, à distinguer du rapprochement d’identité et de la conservation des versions.

## 5. Questions structurantes
Droits après fusion, définition précise de l’habilitation de confirmation, unité et affichage des calques, relations contestées dans les calculs, correction d’une erreur, confidentialité des personnes vivantes et séparation d’un ensemble après suppression d’un lien.

[Les traiter dans le travail métier](TRAVAIL-EN-COURS.md#chantier-metier) et [SPEC-001](specifications/SPEC-001-regles-a-valider.md). Les anciens exemples SQL de la conversation ne sont pas un modèle accepté.

## 6. Ce qui n’est pas engagé
Ni framework imposé, ni fusion automatique, ni registre mondial d’identités, ni mode hors ligne, ni calendrier de production promis. Ces choix nécessiteraient une justification supplémentaire.

## Précisions acceptées le 8 novembre, après 17:08 CET
Une seule fiche par personne ; les informations concurrentes et leurs contributions sont conservées sans écrasement silencieux. Le découpage exclusif en arbres sanguins proposé puis abandonné n’est pas une règle du projet. La gouvernance des ensembles reste distincte de l’identité individuelle.

L’import et l’export GEDCOM sont requis. Les versions précises et la politique d’export restent à arbitrer.

Choix 1B/2A/3A validés à 17:23 : l’importateur propose l’identité, une personne habilitée sur la fiche confirme ; sans responsable, attente de l’administration générale ; après rattachement et intégration autorisés, une contribution contradictoire est immédiatement visible aux lecteurs déjà autorisés, avec attribution et divergence signalée. Aucun élargissement de droits.

## Précisions acceptées le 8 novembre, jusqu’à 18:09 CET
Un super-administrateur de plateforme peut débloquer les situations exceptionnelles, consulter exceptionnellement une fiche privée avec justification et trace, et déléguer certaines validations. Il n’est pas propriétaire par défaut des généalogies. Toute action significative est journalisée dans un journal append-only ; les corrections se font par annulation ou compensation, sans effacer l’historique. L’annulation d’un rapprochement est demandée par un administrateur d’ensemble et validée par le super-administrateur ou son délégué. En cas d’indisponibilité durable ou de décès, la succession nécessite la confirmation explicite d’une personne de confiance de la plateforme.

La récupération ordinaire du mot de passe passe par un lien ou code e-mail unique. Les personnes de confiance, obligatoirement titulaires d’un compte actif, aident à la récupération du compte ; la récupération standard exige deux confirmations, avec procédure dégradée après 72 heures si une seule confirme. Elles ne reçoivent pas de droits automatiques sur les généalogies.

## Précision acceptée le 8 novembre, 19:07 CET
Les notifications e-mail liées à l’auto-confirmation d’un rapprochement sont désactivables par chaque contributeur dans ses préférences. La désactivation prend effet immédiatement, sans délai de grâce. Les notifications dans l’interface restent obligatoires. Toutes les notifications, envoyées ou non, sont journalisées.

[Décision détaillée](decisions/ADR-0008-identite-contributions.md) · [GEDCOM](decisions/ADR-0009-gedcom.md) · [Gouvernance](decisions/ADR-0010-gouvernance-tracabilite.md) · [Comptes](decisions/ADR-0011-comptes-recuperation.md).
