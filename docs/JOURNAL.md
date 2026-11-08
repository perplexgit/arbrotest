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

La reconstruction a ensuite été publiée dans fbe567f le 8 novembre à 11:34 CET. La règle de documentation obligatoire a été ajoutée à req.md dans 0a14c94 à 11:40 CET. Les deux changements ont été constatés sur GitHub lors de la revue suivante ; aucun changement PHP n’est inclus dans la reconstruction documentaire.

## 8 novembre — Revue du dépôt au commit 0a14c94
La revue confirme req.md et la reconstruction ; elle relève quatre statuts de publication à actualiser. Le prototype reste un routeur et deux pages de démonstration. Configuration Apache effective, connexion DB et sécurité des sessions restent à établir dans T-002. Le [compte rendu](revues/2026-11-08.md) distingue constats, limites et priorités. Les corrections documentaires de cette revue sont préparées pour application locale, sans écriture distante.

## Corrections de raisonnement à conserver
- Les crochets d’une URL dans la conversation peuvent être un rendu et non une erreur du terminal.
- Deux interfaces sont compatibles avec une racine public/ ; la précédente affirmation contraire était fausse.
- Une proposition d’API ne peut pas être testée par HTTP si api/ est refusé par Apache.
- USAGE global est compatible avec ALL sur une base ; un GRANT ne crée pas cette base. FLUSH PRIVILEGES n’est pas requis après les commandes normales de gestion des comptes.
- Séparer les dossiers n’assure pas une isolation système totale.
- Des scans bloqués ne prouvent ni intrusion réussie ni sécurité complète.

## 8 novembre, 15:48 CET — Cible public/ validée
Après lecture des sorties serveur, Git est confirmé opérationnel sous jkl22 et le VirtualHost arbrotest est identifié sur 80 et 443. L’utilisateur accepte public/ comme racine web. ADR-0006 passe de proposition à décision acceptée. Préparation des copies, du VirtualHost et des tests ; bascule non encore constatée. Aucun changement de production ou de DB demandé.

## Format des prochaines entrées
Date, changement significatif, raison, tâche/décision, résultat et preuve, effet sur la suite. Pas de secrets, pas d’empreinte d’authentification, pas de transcription exhaustive.

## 8 novembre, vers 15:59 CET — public/ servi et testé
L’utilisateur fournit Syntax OK, rechargement réussi, sonde public exacte, redirection HTTP 301, racine 302 vers desktop et vers app pour iPhone, HTML des deux vues, refus/absence sur les chemins internes. La finalisation locale vérifie encore sonde et pages avant de retirer les anciennes copies, puis corrige les liens et conserve la configuration de référence. Pas de changement DB ou de session. Publication du nettoyage à constater ; voir exploitation/VALIDATION-PUBLIC-2026-11-08.md.

## 8 novembre, apres 16:15 CET — Preparation du socle PHP commun
L'utilisateur transmet un depot propre sur 3ca55db, credentials lisibles par apache et dossier sessions inscriptible au sens Unix. Le pool www fonctionne sous apache. SELinux affiche httpd_sys_content_t pour sessions ; credentials en 644. Preparation de corrections ciblees, de l'initialisation commune et du diagnostic DB CLI sans ecriture. Code commente et documents livres ensemble ; execution serveur et connexion reelle non encore validees.

## 8 novembre — socle publié et règles d’import précisées
Socle PHP publié dans 1b8ffeb, constaté sur GitHub. Les tests CLI DB et les réponses web sont fournis par l’utilisateur ; relecture des quatre fichiers centraux, sans audit dynamique.

Après abandon de la proposition d’arbres sanguins exclusifs, l’utilisateur confirme une fiche unique et des contributions superposables. Il exige import/export GEDCOM et accepte de garder les désaccords sans écrasement. À 17:23 CET : choix 1B (proposition par importateur, confirmation par habilité), 2A (administration générale faute de responsable) et 3A (visibilité immédiate aux lecteurs autorisés après intégration). GEDCOM 7/5.5.1, GEDZIP, synthèse et mécanismes de reprise restent des propositions ou questions ouvertes.

Mise à jour documentaire préparée ; pas de modification PHP/SQL ni d’écriture GitHub directe. Les décisions ne prouvent pas une fonctionnalité existante.

## 8 novembre, jusqu’à 18:09 CET — gouvernance, traçabilité et récupération
L’utilisateur précise la gouvernance : un super-administrateur de plateforme peut débloquer les situations exceptionnelles et consulter exceptionnellement une fiche privée, avec justification et trace ; la consultation du journal est elle-même tracée ; tout est journalisé dans un journal append-only ; les corrections se font par annulation ou compensation. L’annulation d’un rapprochement est demandée par un administrateur d’ensemble et validée par le super-administrateur ou délégué. La succession en cas d’indisponibilité durable ou de décès nécessite la confirmation explicite d’une personne de confiance de la plateforme via lien sécurisé et formulaire explicite.

La récupération ordinaire du mot de passe passe par un lien e-mail unique. Les personnes de confiance, obligatoirement titulaires d’un compte actif, sont multiples ; la récupération standard exige deux confirmations, avec procédure dégradée après 72 heures si une seule confirme. Elles ne reçoivent pas de droits automatiques sur les généalogies. Voir ADR-0010 et ADR-0011. Mise à jour documentaire préparée pour publication ; aucun changement PHP/SQL.
