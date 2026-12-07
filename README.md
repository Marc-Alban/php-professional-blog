# ✍️ PHP Professional Blog

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white)

> Un blog professionnel complet développé en **PHP pur** (sans framework) utilisant l'architecture **MVC**.

Ce projet a été réalisé dans le but de démontrer mes compétences en développement backend PHP. Il comprend une partie publique pour les visiteurs et un espace d'administration sécurisé pour la gestion des articles et des commentaires.

## 🚀 Fonctionnalités

*   **Visiteurs :**
    *   Consultation des articles (blog posts).
    *   Formulaire de contact fonctionnel.
    *   Ajout de commentaires (soumis à validation).
*   **Administration (Sécurisée) :**
    *   Création, modification et suppression d'articles.
    *   Modération des commentaires (validation/rejet).
    *   Système d'authentification robuste (prévention XSS, CSRF, Injection SQL).

## 🛠️ Technologies

*   **Backend :** PHP 8.1 (architecture MVC maison : `Controller`, `Model`, `Service`, `View`)
*   **Templating :** Twig 3
*   **Base de données :** MySQL 8.0
*   **Frontend :** HTML5, CSS3, Bootstrap
*   **Outils :** Composer, PHPStan, PHP-CS-Fixer

## 📁 Structure du projet

```
.
├── Code/               # Application PHP
│   ├── public/         # Point d'entrée (index.php), assets CSS/JS/images
│   ├── src/
│   │   ├── Controller/ # Contrôleurs frontoffice et backoffice
│   │   ├── Model/      # Entités, managers et repositories
│   │   ├── Service/    # Services (routeur, base de données, sécurité, mail, config)
│   │   └── View/       # Moteur de rendu Twig
│   └── templates/      # Templates Twig (frontoffice, backoffice, exception)
├── Sql/                # Dump de la base (structure + données de démo)
├── diagrammeUml/       # Diagrammes UML (cas d'utilisation, séquence, classe, MPD)
├── Dockerfile
└── docker-compose.yml
```

## ⚙️ Installation (Avec Docker)

C'est la méthode recommandée. Elle configure PHP 8.1, Apache et MySQL 8.0, installe les dépendances au démarrage du conteneur et importe la base de données.

1. Cloner le dépôt :

   ```bash
   git clone https://github.com/Marc-Alban/php-professional-blog.git
   cd php-professional-blog
   ```

2. Créer le fichier de configuration : copier `Code/config.ini.info` en `Code/config.ini` et renseigner les identifiants correspondant au conteneur MySQL :

   ```ini
   [Database]
   DbHost='db'
   DbName='blog'
   DbUser='root'
   DbPass='root'
   ```

3. Lancer l'environnement Docker :

   ```bash
   docker-compose up -d --build
   ```

4. Accéder au site sur `http://localhost:8080/` (le premier démarrage peut prendre quelques minutes le temps de l'import de la base).

La base de données est automatiquement importée depuis `Sql/blog.sql` au premier démarrage du conteneur MySQL.

## ⚙️ Installation (Manuelle - WAMP/XAMPP)

1. Cloner le dépôt et placer les fichiers dans votre dossier `www` ou `htdocs`.
2. Installer les dépendances : `cd Code && composer install`.
3. Renommer `Code/config.ini.info` en `Code/config.ini` et configurer vos identifiants de base de données (ainsi que l'adresse email de contact dans la section `[Contact]`).
4. Importer le fichier `Sql/blog.sql` dans votre base MySQL.
5. Pointer votre serveur web (ou `php -S localhost:8000`) sur `Code/public`.

## 🖼️ Captures d'écran

À ajouter : page d'accueil, liste des articles, article et commentaires, backoffice (dashboard, gestion des articles, modération des commentaires).

## 📐 Conception

Les diagrammes UML du projet (cas d'utilisation, séquences, diagramme de classes, modèle physique de données) sont disponibles dans le dossier `diagrammeUml/`.
