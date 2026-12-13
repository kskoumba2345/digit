# DigiDocs — Plateforme de Digitalisation Administrative

Projet réalisé par : **Fatoumata Koumba Diallo (2300326)** & **Sow Mamadou Billo (2300020)**

---

## Prérequis

- PHP 7.4+
- MySQL 5.7+ / MariaDB
- Serveur web Apache ou Nginx (XAMPP / WAMP / Laragon)

---

## Installation

### 1. Copier les fichiers

Placez le dossier `digidocs/` dans votre répertoire web :
- **XAMPP** : `C:/xampp/htdocs/digidocs/`
- **WAMP**  : `C:/wamp64/www/digidocs/`

### 2. Créer la base de données

Dans phpMyAdmin ou via le terminal :

```sql
SOURCE /chemin/vers/digidocs/database.sql
```

Ou copiez-collez le contenu du fichier `database.sql` dans phpMyAdmin.

### 3. Configurer la connexion

Ouvrez `config.php` et modifiez si nécessaire :

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');          // Votre mot de passe MySQL
define('DB_NAME', 'digidocs');
define('SITE_URL', 'http://localhost/digidocs');
```

### 4. Créer le dossier d'upload

```bash
mkdir -p digidocs/uploads/documents
chmod 775 digidocs/uploads/documents
```

### 5. Accéder à l'application

Ouvrez votre navigateur : **http://localhost/digidocs**

---

## Comptes de démonstration

| Rôle  | Email                  | Mot de passe |
|-------|------------------------|--------------|
| Admin | admin@digidocs.gn      | password     |
| Agent | agent@digidocs.gn      | password     |

> Créez un compte citoyen depuis la page d'inscription.

---

## Structure des fichiers

```
digidocs/
├── config.php              # Configuration BDD & fonctions globales
├── index.php               # Page d'accueil
├── logout.php              # Déconnexion
├── database.sql            # Script SQL de création de la BDD
├── css/
│   └── style.css           # Feuille de style principale
├── js/
│   └── main.js             # JavaScript
├── includes/
│   ├── header.php          # En-tête commun
│   └── footer.php          # Pied de page commun
├── uploads/
│   └── documents/          # Pièces jointes téléversées
└── pages/
    ├── auth/
    │   ├── login.php       # Connexion
    │   └── register.php    # Inscription
    ├── citoyen/
    │   ├── dashboard.php   # Tableau de bord citoyen
    │   ├── nouvelle_demande.php
    │   ├── mes_demandes.php
    │   ├── detail_demande.php
    │   └── profil.php
    ├── agent/
    │   ├── dashboard.php   # Tableau de bord agent
    │   ├── demandes.php    # Liste toutes les demandes
    │   ├── traiter_demande.php
    │   └── utilisateurs.php
    └── notifications.php
```

---

## Fonctionnalités

### Citoyen
- Inscription / Connexion
- Soumettre une demande de document
- Téléverser des pièces justificatives
- Suivre ses demandes en temps réel (étapes visuelles)
- Recevoir des notifications
- Modifier son profil

### Agent / Admin
- Tableau de bord avec statistiques
- Voir et filtrer toutes les demandes
- Prendre en charge, approuver, rejeter, marquer comme livré
- Gérer les utilisateurs (admin uniquement)

---

## Sécurité

- Mots de passe hashés avec `password_hash()` (bcrypt)
- Protection CSRF basique (sessions)
- Échappement HTML avec `htmlspecialchars()`
- Requêtes préparées PDO (protection SQL injection)
- Vérification des rôles sur chaque page

---

## Technologies utilisées

- **PHP 7.4+** — Backend
- **MySQL** — Base de données
- **PDO** — Accès base de données sécurisé
- **HTML5 / CSS3** — Interface utilisateur
- **Google Fonts** (Sora, IBM Plex Mono) — Typographie
