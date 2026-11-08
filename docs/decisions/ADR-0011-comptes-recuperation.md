# ADR-0011 — Comptes, récupération et personnes de confiance

Date : 8 novembre 2026. Statut : principes acceptés dans la conversation jusqu’à 18:09 CET ; désactivation immédiate des e-mails ajoutée à 19:07 CET. Implémentation : absente à ce stade.

## Décisions acceptées
1. La récupération ordinaire du mot de passe s’effectue par un lien ou code e-mail à usage unique, limité dans le temps. L’utilisateur définit ensuite un nouveau mot de passe ; les sessions existantes sont invalidées. Le mot de passe n’est jamais envoyé par e-mail.
2. Chaque utilisateur peut désigner plusieurs personnes de confiance pour son compte. Toutes doivent obligatoirement être titulaires d’un compte Arbroscope actif.
3. Les personnes de confiance aident à la récupération du compte. Elles ne reçoivent pas automatiquement les droits sur les généalogies, les fiches privées ou l’administration des ensembles.
4. La récupération standard exige la confirmation de deux personnes de confiance. Si une seule confirme, une procédure dégradée est possible après un délai de sécurité de 72 heures, avec contrôles renforcés et journalisation complète.
5. La personne de confiance de la plateforme est un rôle distinct, désigné par le super-administrateur. Elle peut autoriser la succession du super-administrateur, sans devenir automatiquement successeur ni recevoir un accès général aux données.
6. La demande de succession explique concrètement les conséquences, puis demande un accord explicite. Toutes les étapes sont journalisées.
7. Les notifications e-mail liées à l’auto-confirmation d’un rapprochement sont désactivables par chaque contributeur dans ses préférences. La désactivation prend effet immédiatement, sans délai de grâce. Les notifications dans l’interface restent obligatoires. Toutes les notifications, envoyées ou non, sont journalisées.

## Alternatives écartées
Personne de confiance sans compte Arbroscope ; récupération exclusivement par personne de confiance pour un mot de passe oublié ; notification automatique des responsables lors d’une consultation d’urgence ; délai de grâce pour la désactivation des e-mails.

## Questions restantes
Nombre maximal de personnes de confiance, contrôles exacts de la procédure dégradée, durée de conservation des journaux, interaction avec les personnes vivantes et la confidentialité.

## Critères de test à réaliser
- Un lien de réinitialisation est unique, temporaire et à usage unique.
- Après réinitialisation, les sessions existantes sont invalidées.
- Une personne de confiance doit avoir un compte actif.
- La récupération standard exige deux confirmations.
- Une seule confirmation déclenche un délai de 72 heures et des contrôles renforcés.
- Aucune personne de confiance ne reçoit de droits généalogiques automatiques.
- La désactivation des e-mails prend effet immédiatement.
- Les notifications interface restent obligatoires.
- Toutes les notifications sont journalisées.

[Récupération et succession](ADR-0010-gouvernance-tracabilite.md).
