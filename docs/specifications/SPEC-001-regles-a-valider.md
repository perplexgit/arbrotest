# SPEC-001 — Règles structurantes à valider

Statut : questions ouvertes ; lié à T-004, ADR-0004 et ADR-0005.

1. Que signifie « un utilisateur dans un arbre » : appartenance de sa fiche généalogique, affiliation de gestion, ou les deux ? Comment distinguer les visiteurs et contributeurs invités ?
2. Comment confirmer que deux fiches représentent la même personne ? Qui décide en cas de désaccord ? Aucun score de similitude ne vaut preuve automatique.
3. Pendant la vérification, comment représenter les candidats doublons sans les traiter comme un état final acceptable ?
4. Après fusion d’arbres, qui administre quoi ? Comment conserver les droits existants et empêcher une élévation implicite ?
5. Que contient un calque : fiche entière, champs, relations, sources, médias ? Qui peut modifier, retirer ou corriger une contribution ?
6. Que voit-on si deux calques contredisent une date, un parent ou une union ? Comment les calculs de parenté utilisent-ils des relations contestées ?
7. Comment revenir sur un rapprochement erroné après de nouvelles contributions ? Quelles garanties de journal et de conservation ?
8. Comment protéger les personnes vivantes, restreindre les visites et éviter les fuites par la recherche de doublons ?
9. Comment gérer une relation ajoutée entre deux arbres sans fiche commune préexistante, ou une suppression qui déconnecte un arbre ?
10. Quelles données existantes, dont les enregistrements historiques `#mariage`, doivent être interprétées lors de l’import ? Leur structure doit être vérifiée dans la source avant migration.

Livrable attendu : règles approuvées, exemples contradictoires résolus et critères de test, avant T-005.
