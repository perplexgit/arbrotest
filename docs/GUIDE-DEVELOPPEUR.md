# Reprendre le projet comme développeur

## Lire dans le bon ordre
1. Tableau de bord : direction et prochain travail.
2. Vision : scénarios et invariants.
3. Reprise : vrai niveau de réalisation.
4. Architecture, puis décisions utiles.
5. Travail en cours, code et tests du périmètre.

Le projet n’est pas une simple application multi-arbres avec personnes copiées. Lire les règles de convergence et de contributions avant de concevoir les tables.

## Reconnaître sa version
```bash
git status --short
git log -3 --oneline
git remote -v
```
Ne pas lancer un reset, un nettoyage ou un pull avant d’avoir compris l’état local. Les chemins serveur sont décrits dans [Environnements](exploitation/ENVIRONNEMENTS.md).

## Explorer le prototype
Commencer par [index.php](../public/index.php), puis [app/index.php](../public/app/index.php) et [desktop/index.php](../public/desktop/index.php). Pas de service métier derrière les deux pages actuelles.

Points observés dans le routeur : ?desktop mémorise le choix PC ; ?mobile efface ce choix et redirige vers app mais ne mémorise pas un choix mobile persistant sur PC ; si les deux paramètres sont présents, desktop est traité en premier. La détection User-Agent sélectionne une vue, jamais une permission.

## Tester localement le code présent
Sur une copie de développement avec PHP 8.3 :
```bash
php -l public/index.php
php -l public/app/index.php
php -l public/desktop/index.php
php -S 127.0.0.1:8080 -t public
```
Dans un autre terminal :
```bash
curl -I http://127.0.0.1:8080/
curl -I -A 'Mozilla/5.0 (iPhone)' http://127.0.0.1:8080/
curl -I http://127.0.0.1:8080/app/
curl -I http://127.0.0.1:8080/desktop/
```
Attendu selon le code : desktop pour curl, app pour l’User-Agent iPhone, pages 200. Tests proposés, non exécutés par le rédacteur sur votre installation. Le serveur intégré ne reproduit pas les règles Apache ; ne pas l’exposer à Internet. Arrêt : Ctrl-C.

## Prendre un travail
Lire son périmètre dans [Travail en cours](TRAVAIL-EN-COURS.md), identifier les fichiers et dépendances, annoncer l’intervention aux autres sessions. Décider les critères avant de modifier. Ne pas créer le modèle métier pour débloquer artificiellement l’interface.

## Livrer
Petits changements relisibles ; commentaires sur les raisons et cas limites ; tests du succès ET du refus ; documents touchés mis à jour ; passation avec prochaine action. L’utilisateur applique et publie les changements ; l’assistant ne les pousse pas directement sans autorisation explicite.

## Où ranger une connaissance
Besoin : Vision ; structure : Architecture ; justification : ADR ; installation : Exploitation ; avancement et preuves : Reprise ; action et passation : Travail en cours ; événement durable : Journal.

## Initialisation et diagnostic prive
Charger core/bootstrap.php avec require_once avant affichage. Les entrees publiees dans ce lot le font deja. Configuration non secrete et secrets sont separes ; consulter [SOCLE-PHP](exploitation/SOCLE-PHP.md). Test DB : sudo -u apache php /var/www/sub-domains/arbrotest/bin/check-db.php. Ne pas copier ce diagnostic dans public/. Le cookie etant Secure, les tests locaux HTTP ne verifient pas sa persistance ; utiliser HTTPS pour ces tests. Ne pas partager de valeur de cookie.
