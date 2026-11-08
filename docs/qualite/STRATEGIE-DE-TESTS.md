# Stratégie de tests

## Preuve attendue
Date, environnement, référence du code, scénario, attendu, observé, limite. Séparer test proposé, test utilisateur et test exécuté par l’intervenant.

## Prototype
Les commandes du guide développeur vérifient syntaxe et routage. Les réponses HTTP sur le domaine ont été transmises par l’utilisateur ; elles ne prouvent pas les futures autorisations.

## Avec les fonctionnalités
- Tests unitaires des règles métier sur données fictives.
- Intégration des contraintes DB et migrations.
- API : authentification, autorisation, validation, erreurs et confidentialité.
- Parcours smartphone, PC, tactile et clavier.
- Fusion : rapport, validation, cohérence, échec partiel et correction d’une erreur.
- Exploitation : sauvegarde restaurable et absence d’écritures de production.

## Cas à préparer
Visiteur sans administration ; homonymes non fusionnés automatiquement ; branches communes contradictoires ; versions préservées ; média privé demandé directement ; erreur de rapprochement après contributions ; relation contestée dans un calcul.

Les règles doivent être validées avant de figer les assertions. Un test ne doit pas devenir un moyen de faire adopter implicitement un choix métier.

## Documentation
Vérifier les liens, les statuts par rapport aux preuves et le chemin de lecture d’un nouvel arrivant. La qualité se juge à la reprise possible, pas au nombre de documents.
