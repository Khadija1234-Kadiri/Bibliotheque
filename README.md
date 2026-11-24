# 📚 BiblioTech — Application Web de Gestion de Bibliothèque

**BiblioTech** est une application web moderne de gestion de bibliothèque numérique développée sous **Laravel 11**. Elle permet aux visiteurs de consulter librement le catalogue d'ouvrages en ligne, tout en offrant aux membres inscrits la possibilité de télécharger les livres et d'échanger directement avec l'administration.

---

## ✨ Fonctionnalités Principales

### 🌐 Espace Public (Visiteur)
* **Catalogue en ligne :** Visualisation de la page d'accueil et parcours de l'ensemble des livres disponibles.
* **Consultation détaillée :** Accès à la fiche complète d'un ouvrage (titre, auteur, description, disponibilité).
* **Recherche :** Filtrage rapide des ouvrages du catalogue.
* **Authentification :** Inscription et connexion sécurisées via **Laravel Breeze**.

### 👤 Espace Membre (Authentifié)
* **Téléchargement de livres :** Accès au téléchargement direct des fichiers numériques des ouvrages (`file_path`).
* **Formulaire de contact :** Envoi de demandes ou de questions à l'administration avec les coordonnées du compte.
* **Messagerie / Chat :** Dialogue direct entre le membre et les administrateurs.
* **Gestion du profil :** Mise à jour des informations personnelles, modification du mot de passe et suppression du compte.

### 🛡️ Espace Administration (`AdminMiddleware`)
* **Tableau de bord :** Vue d'ensemble et statistiques clés (nombre de membres, livres et messages).
* **Gestion des ouvrages (CRUD) :** Ajout, modification, suppression et mise en ligne des fichiers de livres.
* **Gestion des échanges :** Réception et réponse aux messages des membres via l'interface de chat/contact.
* **Modération :** Gestion des accès, des rôles et des comptes utilisateurs.

---

## 🛠️ Stack Technique

* **Back-end :** PHP 8.2+, Laravel 11
* **Authentification :** Laravel Breeze (Blade)
* **Front-end :** Tailwind CSS, Blade, Vite
* **Base de données :** MySQL / SQLite (Eloquent ORM)
* **Stockage :** Laravel Storage (gestion des fichiers PDF/numériques des livres)
* **Outils de développement :** Composer, Node.js & NPM, Git / GitHub

---

## 🗄️ Architecture des Données

Le modèle de données repose sur trois entités principales :
1. **`User`** : Représente les utilisateurs de la plateforme avec gestion des rôles (`admin` / `member`).
2. **`Book`** : Représente les ouvrages du catalogue (`title`, `author`, `description`, `file_path`, `user_id` pour la traçabilité de l'administrateur).
3. **`Message`** : Gère les échanges entre un expéditeur (`sender_id`) et un destinataire (`receiver_id`).

---

## 🚀 Installation et Configuration Locale

### 1. Prérequis
* PHP >= 8.2
* Composer
* Node.js & NPM
* Serveur MySQL (XAMPP, Laragon, Herd ou MySQL Server)

### 2. Cloner le dépôt
```bash
git clone [https://github.com/Khadija1234-kadiri/Bibliotheque.git](https://github.com/Khadija1234-Kadiri/Bibliotheque.git)
cd Bibliotheque
