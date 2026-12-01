# Employee Management – PHP

Application web de gestion des employés, des départements et des salaires, réalisée en PHP natif avec MySQL dans le cadre d'un projet de fin de module (EFM PHP). Elle propose un espace administrateur avec authentification, un tableau de bord et des écrans CRUD.

![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?logo=javascript&logoColor=black)

## Fonctionnalités

- **Connexion administrateur** : vérification des identifiants dans la table `admins` (requête préparée) et ouverture de session
- **Tableau de bord** : nombre total d'employés, nombre de départements et somme des salaires
- **Employés** : ajout, modification et suppression (prénom, nom, email, poste, département)
- **Départements** : ajout, modification et suppression ; à la suppression, les employés rattachés sont détachés du département
- **Salaires** : enregistrement d'un salaire pour un employé (recherche par nom complet), avec date d'effet ; modification et suppression
- Menu latéral repliable et icônes Font Awesome

## Stack technique

- PHP (extension `mysqli`)
- MySQL
- HTML / CSS (feuilles de style dans `styles/`)
- JavaScript (pré-remplissage des formulaires de modification)
- Font Awesome 6 (CDN)

## Architecture

```
phpemployemanagement/
├── Loginpage.php           # Formulaire de connexion
├── Login.php               # Traitement de l'authentification
├── Connexion.php           # Connexion à la base MySQL
├── main.php                # Tableau de bord
├── dashboard_functions.php # Statistiques (totaux)
├── Employemanagement.php   # Écran employés
├── process.php             # Ajout / modification / suppression d'employés
├── departement.php         # Écran départements
├── departementprocess.php  # Traitements départements
├── affichagedepart.php     # Liste déroulante des départements
├── salaries.php            # Écran salaires
├── salarieprocess.php      # Traitements salaires
├── tabledata.php           # Génération des tableaux HTML
├── scripts.js              # Remplissage des formulaires en mode édition
└── styles/                 # Feuilles de style CSS
```

## Base de données

Aucun script SQL n'est fourni dans le dépôt. D'après les requêtes du code, la base `Employemanage` doit contenir les tables suivantes :

| Table | Colonnes utilisées |
|---|---|
| `admins` | `username`, `password` |
| `departments` | `department_id`, `department_name` |
| `employees` | `employee_id`, `first_name`, `last_name`, `email`, `department_id`, `position` |
| `salaries` | `salary_id`, `employee_id`, `salary_amount`, `effective_date` |

## Prérequis

- PHP avec l'extension `mysqli`
- Un serveur MySQL
- Un serveur web (Apache via XAMPP/WAMP, ou le serveur intégré de PHP)

## Installation et lancement

1. Cloner le dépôt :
   ```bash
   git clone https://github.com/SaadEssfali/phpemployemanagement.git
   cd phpemployemanagement
   ```
2. Créer la base `Employemanage` et les tables listées ci-dessus, puis ajouter au moins un compte dans `admins`.
3. Adapter les paramètres de `Connexion.php` (`$serveur`, `$utilisateur`, `$motDePasse`, `$port`). Par défaut, l'hôte est `host.docker.internal` (MySQL sur la machine hôte depuis un conteneur) ; en local, remplacer par `localhost`.
4. Démarrer un serveur web, par exemple :
   ```bash
   php -S localhost:8000
   ```
5. Ouvrir `http://localhost:8000/Loginpage.php`.

## Pistes d'amélioration

- Utiliser des requêtes préparées pour toutes les opérations (les écrans CRUD concatènent actuellement les paramètres dans le SQL)
- Passer les formulaires de modification en `POST` et protéger les pages par une vérification de session
- Stocker les mots de passe administrateur hachés (`password_hash` / `password_verify`)
- Fournir un script SQL de création de la base et externaliser la configuration de connexion

## Auteur

**Saad Essfali** – [github.com/SaadEssfali](https://github.com/SaadEssfali)
