TP — Construire un tableau de bord statistique avec EasyAdmin

Un livre réservé par trois utilisateurs représente combien de livres réservés ? 1 seul
 Combien de réservations ? 3 réservation

La somme des livres par catégorie doit-elle être égale au total des livres ? Pourquoi ?

Non car il peux y avoir un livre avec plusieurs catégories.

Que doit afficher le taux de réservation si aucun livre n'existe ?

0 ou Aucun livre est enregistré. 

getSingleScalarResult() permet de récupérer un nombre calculer par la bdd au lieu de récupérer les enregistrements ce qui fait que la fonction return un int. 

Pourquoi COUNT(DISTINCT u.id) ne serait-il pas le bon calcul du nombre de réservations ?
par ce qu'il ne prendrais pas en compte les réservations sur un même livre.
Pourquoi un INNER JOIN exclut-il les livres sans utilisateur associé ?
Par ce que Inner Join ne récupère pas les enregistrements vide il faudrais utiliser Left Join