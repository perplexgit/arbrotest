# Stratégie de tests

## Principe
Distinguer tests proposés et résultats réellement exécutés. Enregistrer date, environnement, commande ou scénario, résultat attendu, résultat observé et commit quand connu.

## Niveaux prévus
- Tests unitaires des règles métier.
- Tests d’intégration DB et migrations sur base dédiée.
- Tests HTTP de l’API, des permissions, des sessions et de la confidentialité.
- Tests de parcours smartphone et PC, clavier, tactile et écrans intermédiaires.
- Tests de migration, sauvegarde et restauration avant toute bascule.

## Cas critiques à préparer
- Visiteur d’un autre arbre sans pouvoir d’administration.
- Identité semblable mais distincte ; identité confirmée avec branches communes.
- Fusion avec contradictions parentales, unions multiples, cycles ou références invalides.
- Contributeur conservant ses calques sans administration implicite des contributions d’autrui.
- Reprise d’une fusion échouée et correction d’un rapprochement erroné.
- Accès direct à médias privés, secrets, docs, .git et dossiers internes.
- Session et données de production non affectées par les tests.

## Preuves initiales rapportées
2026-11-08 : Syntax OK ; racine 302 vers desktop ; app et desktop 200 ; .git 403. Ces tests ne valident pas le modèle métier, les droits applicatifs ou l’isolation complète.
