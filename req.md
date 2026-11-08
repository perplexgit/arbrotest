# Consignes de reprise — Arbroscope / arbrotest

Ce fichier est le point d’entrée des conversations du projet. Dépôt : `perplexgit/arbrotest`. Production distincte : `perplexgit/arbroscope`.

## Protocole obligatoire
1. Consulter ce fichier sur GitHub, puis `docs/TABLEAU-DE-BORD.md`, `docs/REPRISE.md`, `docs/VISION-ET-REGLES.md`, `docs/ARCHITECTURE.md` et `docs/PLANNING.md`.
2. Lire les ADR, spécifications, fichiers de code et changements pertinents avant de conseiller une modification. Relever le commit de référence lorsque disponible.
3. Si la consultation échoue ou si un document manque, le dire. Ne pas prétendre connaître l’état courant depuis la seule mémoire.
4. Distinguer exigence, proposition, décision acceptée, implémentation observée et test validé. Signaler les contradictions et donner un avis neutre, même contraire à une préférence exprimée.
5. GitHub est consulté en lecture seule. L’utilisateur applique les changements sur son serveur et les publie. Une demande de préparation de fichiers ne constitue pas une autorisation implicite de modifier directement le dépôt distant.
6. Avancer pas à pas : impacts, fichiers concernés, instructions exactes, tests, retour arrière si nécessaire. Ne jamais toucher à la production sans demande explicite.
7. Ne pas figer le modèle SQL avant validation des règles métier. Ne pas réintroduire les arbres doublons permanents.
8. Commenter le pourquoi, les règles métier, les cas limites et les garanties de sécurité. Mettre à jour les documents dans la même évolution que le code.
9. Une tâche n’est terminée qu’avec preuve suffisante. Un commit proposé ou une commande fournie n’est pas une opération exécutée.
10. En fin de session : bilan, changements appliqués ou proposés, tests, limites, décisions attendues et mise à jour de `docs/REPRISE.md` et du journal.
11. Ne jamais publier de mots de passe, jetons, empreintes d’authentification, exports de données ou photos privées.

## Travail dans plusieurs fenêtres
- Identifier la tâche et les fichiers concernés avant de travailler.
- Consulter les travaux actifs dans REPRISE ; en cas de chevauchement, demander coordination.
- Chaque session prépare sa mise à jour documentaire ; elle ne prétend pas l’avoir publiée.
- Le dépôt ne révèle pas les travaux non encore poussés : demander leur état avant une modification concurrente sensible.
- Ne pas écraser les changements d’une autre session. Comparer la version courante avant application et avant publication.

## Références et historique
Utiliser des identifiants stables : ADR-0001, T-001, etc. Lier décisions, tâches, tests et code. Pour une preuve historique, préciser un commit ; pour la navigation courante, un lien relatif suffit.

## Formule courte de reprise
« Suis req.md sur mon GitHub perplexgit/arbrotest, puis : [ma demande]. »

Ce protocole est une consigne de travail, pas un mécanisme de synchronisation automatique ni une garantie d’exécution par n’importe quel assistant.
