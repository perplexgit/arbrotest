# Histoire utile du projet

Le journal explique l’évolution ; Git conserve les anciennes éditions. Il n’est pas une copie des conversations.

## 7 novembre 2026 — De plusieurs arbres à une généalogie qui converge
Demande de création autonome et d’administration locale. Précision déterminante : pas d’arbres doublons permanents ; une identité commune confirmée implique une fusion après vérification des branches. Les versions restent des calques attribués aux auteurs. Voir ADR-0004 et ADR-0005.

## 7–8 novembre — Une refonte séparée
Choix d’arbrotest.cque.fr pour tout refondre sans modifier la production. Le nom de base de production est arbroscope, et non arbro. La base de refonte est ensuite nommée arbrotest. Les noms précédemment proposés ne sont pas des prescriptions.

## 8 novembre — Construction du socle
Arborescence créée ; lien Apache et Syntax OK rapportés. Puis sorties HTTP : racine 302, pages app et desktop 200. Compte DB local et droits sur arbrotest.* rapportés. Chemin convenu des credentials hors projet. Cela ne prouve pas encore une connexion PHP ni un cloisonnement complet.

## 8 novembre — Publication constatée
- 2aece4e : routeur et pages mobile/PC, commit horodaté 08:02 UTC soit 09:02 CET.
- bd3be37 : première documentation, commit horodaté 08:28 UTC soit 09:28 CET.
Ces publications ont été vérifiées sur GitHub. Les premiers documents affirmaient encore « publication non confirmée » ; cette nouvelle édition corrige ce statut depuis la preuve disponible.

## 8 novembre — Changer la qualité de la documentation
L’utilisateur veut un support qui permette aux assistants et à un développeur de poursuivre le projet. La première édition était trop centrée sur les procédures et pas assez sur l’explication. Reprise demandée de A à Z : entrée lisible, état réel, architecture compréhensible, travail concret et passation.

L’édition actuelle est une livraison préparée sur bd3be37, pas encore constatée sur GitHub. Elle ne modifie pas le programme.

## Corrections de raisonnement à conserver
- Les crochets d’une URL dans la conversation peuvent être un rendu et non une erreur du terminal.
- Deux interfaces sont compatibles avec une racine public/ ; la précédente affirmation contraire était fausse.
- Une proposition d’API ne peut pas être testée par HTTP si api/ est refusé par Apache.
- USAGE global est compatible avec ALL sur une base ; un GRANT ne crée pas cette base. FLUSH PRIVILEGES n’est pas requis après les commandes normales de gestion des comptes.
- Séparer les dossiers n’assure pas une isolation système totale.
- Des scans bloqués ne prouvent ni intrusion réussie ni sécurité complète.

## Format des prochaines entrées
Date, changement significatif, raison, tâche/décision, résultat et preuve, effet sur la suite. Pas de secrets, pas d’empreinte d’authentification, pas de transcription exhaustive.
