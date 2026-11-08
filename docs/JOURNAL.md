# Journal du projet

Synthèse initiale établie le 2026-11-08 depuis la conversation. Horaires en CET lorsqu’ils sont explicitement présents ; aucun hash de commit inventé.

## 2026-11-07 — Besoin multi-arbres
L’utilisateur demande la création d’arbres autonomes avec administration locale et conservation des droits de visite. Il précise ensuite l’interdiction des arbres doublons durables et la fusion en présence d’une identité commune confirmée. Les versions d’une personne doivent rester attribuées aux auteurs sous forme de calques.

## 2026-11-07 — Environnement de refonte
Choix d’un environnement séparé, puis du domaine `arbrotest.cque.fr`. Correction du nom de base de production : `arbroscope`, et non `arbro`. Le nom de base de refonte devient ensuite `arbrotest`.

## 2026-11-08 — Architecture et installation
L’utilisateur confirme vouloir une refonte complète. Une structure public/src/storage est proposée, puis une application responsive unique, puis deux interfaces. Ces revirements ne constituent pas plusieurs décisions validées équivalentes. La direction de travail finale est deux interfaces avec cœur commun ; le découpage fin et la racine web restent à examiner.

L’utilisateur transmet : arborescence créée, lien sites-enabled, `apachectl configtest` avec Syntax OK ; première réponse 403 sur une racine sans index. Le diagnostic initial du 403 était plausible, pas prouvé uniquement par le code HTTP.

## 2026-11-08 — 08:23 environ : tests HTTP
Sorties transmises : racine 302 vers `/desktop/`, interfaces `/app/` et `/desktop/` en 200. Fail2ban déjà installé selon l’utilisateur. Ces preuves ne valident ni toutes les fonctions ni les règles Fail2ban effectives.

## 2026-11-08 — Base et identifiants
Chemin retenu : `/var/www/sub-domains/db_ident_arbrotest.php`. Grants transmis : USAGE global et ALL PRIVILEGES sur `arbrotest.*` pour le compte local. Existence effective de la base et connexion PHP à confirmer. Aucun secret ni empreinte n’est recopié.

## 2026-11-08 — Git
Connecteur : dépôt privé `perplexgit/arbrotest` identifié ; il était vide lors de cette lecture. L’utilisateur initialise ensuite un dépôt local à métadonnées séparées, branche renommée main et remote origin. Quatre fichiers annoncés par dry-run ; accès HTTP `.git` : 403. Premier commit/push non confirmé.

Correction : les crochets des liens dans la conversation peuvent provenir du rendu. Ne pas les traiter comme une preuve d’URL erronée dans le terminal.

## 2026-11-08 — 09:07 à 09:16 : mémoire de projet
Demande d’un historique formel, de décisions expliquées, d’un planning, de liens vers le code et de commentaires soignés. Accord pour des Markdown versionnés et un point d’entrée `req.md`. Livraison documentaire demandée ; installation et publication encore à confirmer.

## Erreurs techniques à ne pas reproduire
- Un GRANT peut viser une base inexistante ; il ne la crée pas.
- FLUSH PRIVILEGES n’est pas nécessaire après CREATE USER/GRANT normaux.
- Un compte ayant USAGE global peut avoir tous les droits sur une base précise.
- Protéger tout api/ puis proposer un test HTTP dedans est incohérent.
- Un Header HSTS ne prouve pas à lui seul la validité du certificat ; une requête curl HTTPS réussie sans contournement est une preuve plus pertinente, limitée au client testé.
- Pas d’affirmation « sans risque » sur la seule séparation de dossiers et bases.
- Les règles Apache et leur priorité doivent être testées, pas présumées sûres depuis un extrait.

## Format des prochaines entrées
Date, tâche/ADR, action, statut proposé/appliqué, fichiers, preuve ou commit, tests et résultat, problèmes, prochaine étape. Conserver les décisions remplacées et les échecs pertinents.
