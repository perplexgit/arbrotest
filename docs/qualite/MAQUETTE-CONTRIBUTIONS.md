# Maquette isolée — contributions et examen administratif

Lot préparé le 8 novembre 2026 après les décisions ADR-0012, ADR-0013 et ADR-0014. Point de départ : commit a13c7ca constaté lors de la publication précédente ; req.md, REPRISE.md, TABLEAU-DE-BORD.md et public/ relus. Le dossier public/demo-contributions est nouveau dans la structure distante consultée. Le travail local non publié et les autres sessions ne sont pas visibles depuis GitHub.

## Périmètre
Page autonome : public/demo-contributions/index.html. Après récupération sur le serveur de test, chemin web prévu : /demo-contributions/. Ne pas publier cette démonstration en production. Aucun point d’entrée existant modifié, aucune dépendance externe, API, base, authentification, téléversement ou e-mail. Etat uniquement en mémoire, perdu au rechargement. Les rôles et documents sont fictifs ; la page ne constitue aucune barrière d’autorisation. Une page web isolée reste accessible aux visiteurs autorisés par la configuration du site.

## Parcours à tester sur PC et téléphone
1. Ouvrir la fiche : 1921, Lyon, Menuisier et aucun indicateur initial.
2. Passer à Claire : proposer 1922 avec certitude 100 % sans document ; vérifier le blocage et le message.
3. Cocher le document fictif, soumettre date et parent : vérifier deux propositions distinctes et les indicateurs proches des informations.
4. Ouvrir les versions, fermer le dialogue au clavier ou au bouton ; consulter le document fictif. Vérifier que l’historique n’est pas développé sur la fiche.
5. Dans l’examen administratif, valider uniquement la naissance : vérifier 1922 comme valeur principale, 1921 comme version initiale et le parent toujours en attente.
6. Demander un complément sur le parent : une question est obligatoire. Ajouter une réponse fictive de Claire ; le statut reste complément demandé, car la transition définitive n’est pas encore décidée.
7. Refuser le parent : vérifier le motif obligatoire, la conservation dans l’historique, la valeur principale inchangée et la notification simulée.
8. Réinitialiser ; essayer les niveaux 75, 50 et 25. Le niveau 75 est sans document. Les pourcentages ne valident rien automatiquement.
9. Recharger : l’état initial revient. Aucun fichier utilisateur ne doit être déposé et aucune requête métier ne doit être envoyée.

## Limites
Maquette de parcours, pas implémentation métier. La certitude et le document choisis sont repris sur les deux informations de l’exemple ; un formulaire par information reste à concevoir. Pas de pièce complémentaire réellement déposée. Les couleurs sont provisoires et accompagnées de texte ; le rouge du refus ne signifie pas fausseté d’une version alternative. Notifications et droits simulés. Ni réouverture après décision finale ni calcul généalogique. Aucun test navigateur, HTTP, mobile ou accessibilité exécuté par l’assistant à ce stade ; les étapes ci-dessus sont des tests à réaliser, pas des résultats acquis.

## Livraison et retour arrière
Publication GitHub soumise à confirmation. Après récupération sur le serveur, vérifier la page dans le navigateur ; la publication distante ne prouve pas son déploiement. Retour arrière : retirer les deux nouveaux fichiers ou annuler le commit de ce lot ; aucun retour arrière SQL nécessaire. Avant toute suppression locale, vérifier les modifications non publiées.

Références : [certitude](../decisions/ADR-0012-propositions-divergences-certitude.md), [fiche](../decisions/ADR-0013-fiche-valeur-principale-indicateurs.md), [examen](../decisions/ADR-0014-examen-administratif-propositions.md).
