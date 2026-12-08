TP Easy Admin page personnalisé, modifier le mot de passe d'un utilisateur

Prérequis et analyse de l'existant
Questions : pourquoi le champ password n'apparaît-il pas dans le formulaire d'édition ? 

Il n'apparait pas car dans le fichier UserCrudController.php dans la partie TextField::new('password') il y a ->onlyWhenCreating(), ce qui permet d'afficher le champ uniquement pour la création.

La contrainte Length appliquée à l'attribut qui contient un hash garantit-elle la longueur du mot de passe saisi ?

Le length vérifie uniquement la longueur du mot de passe qui est hashé et non pas la saisie de l'utilisateur 

Étape 1 — Ajouter une action personnalisée

Question : quelle est la différence entre linkToCrudAction() et linkToRoute() ?

linkToCrudAction permet de gérer des routes du CrudController alors que linkToRoute lui gère les routes symfony classique 

Le rôle de MapEntity permet de récupérer l'id de l'url. 

Le Get permet uniquement de lire les informations pas de les modifiés. 