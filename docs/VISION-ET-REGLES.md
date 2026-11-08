# Vision et règles métier

## But
Refondre Arbroscope dans arbrotest sans perturber le site utilisé actuellement. Concevoir les usages smartphone et PC, avec une logique métier commune et des interfaces adaptées.

## Exigences exprimées par l’utilisateur
- Un nouvel utilisateur peut créer son arbre et l’administrer sans devenir administrateur des autres arbres.
- Conserver les possibilités de visite autorisée d’arbres ne lui appartenant pas.
- Un utilisateur ne peut appartenir généalogiquement à deux arbres indépendants : dans ce cas les arbres doivent être fusionnés.
- Si une même personne est identifiée dans deux arbres, fusionner les arbres après vérification des tronçons communs.
- Conserver les versions d’une même personne sous forme de calques appartenant chacun à leur auteur.
- Documenter les choix, les solutions techniques, leur évolution, le planning et les liens vers le code ; commenter utilement le code.
- Donner des avis neutres, non complaisants.

## Distinctions impératives
Un compte applicatif n’est pas une personne généalogique. Une visite autorisée n’est pas une appartenance généalogique. Un candidat doublon n’est pas une identité confirmée. Fusion d’identités, fusion de réseaux familiaux et rapprochement de contributions sont des opérations distinctes à spécifier.

## Hypothèses non validées
- Définition précise d’un arbre : composante connexe, espace de gestion ou autre objet.
- Unicité mondiale d’une identité et procédure de résolution d’une erreur de rapprochement.
- Droits d’administration après fusion ; ils ne doivent pas être supposés transférés automatiquement.
- Unité du calque : fiche entière, groupe de faits ou assertions individuelles.
- Mode de synthèse à l’affichage : choix personnel, accord partagé ou valeur de référence.
- Personnes vivantes, confidentialité, consentement, invitations, révocation et suppression.
- Traitement d’une suppression de relation qui sépare un arbre en plusieurs ensembles.

Aucune règle « dernier auteur gagnant » ni fiche canonique imposée n’a été validée.
