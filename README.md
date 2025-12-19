

                <!-- Qodex--Quiz Platform : -->

une application web dédiée à la gestion de quiz éducatifs en ligne.  
L’objectif du projet est de proposer une solution simple et sécurisée permettant aux enseignants de créer des évaluations et aux étudiants de tester leurs connaissances dans un environnement interactif.

Ce projet a été réalisé dans un cadre pédagogique afin de mettre en pratique le développement web avec PHP et MySQL, tout en respectant les bonnes pratiques de sécurité.



 <!-- Fonctionnalités principales -->

### Côté Enseignant :
- Création et gestion des catégories de quiz
- Création de quiz avec questions et réponses
- Modification et suppression de ses propres quiz
- Consultation des résultats des étudiants
- Accès sécurisé basé sur les rôles

### Côté Étudiant :
- Consultation des quiz disponibles
- Participation aux quiz actifs
- Accès à l’historique de ses résultats
- Protection des données (accès uniquement à ses propres scores)

<!-- --- -->

## Sécurité & bonnes pratiques :

Une attention particulière a été portée à la sécurité de l’application :
- Gestion des sessions utilisateurs
- Vérification des rôles (enseignant / étudiant)
- Protection CSRF sur les formulaires
- Validation et nettoyage des données utilisateur
- Utilisation de requêtes préparées (PDO)
- Restrictions d’accès aux données sensibles
- Résultats enregistrés de manière non modifiable

<!-- --- -->

## Technologies utilisées :

- **HTML5** : structure et contenu
- **PHP** : logique serveur
- **MySQL** : gestion de la base de données
- **Git** : contrôle de version
- **JSON** : échanges de données
- **UML** : conception et modélisation