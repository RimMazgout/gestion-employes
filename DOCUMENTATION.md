# 📁 Documentation du Projet : Système de Pointage RH

## 🧾 Description
Application web de gestion des employés, pointages, absences et rapports.

## 🛠️ Technologies utilisées
- Laravel 12
- PHP 8.4
- MySQL
- Bootstrap / Tailwind CSS
- JavaScript
- XAMPP (environnement local)

## 📂 Structure du projet
monprojet/
├── app/ # Modèles, contrôleurs
├── resources/views/ # Vues Blade
├── routes/web.php # Routes
├── .env # Configuration
├── database/migrations/ # Migrations
└── public/ # Fichiers publics


## 🚀 Installation et déploiement

### 1. Prérequis
- PHP 8.4
- Composer
- MySQL
- Apache ou Nginx
- Git (optionnel)

### 2. Cloner le projet
```bash
git clone https://entreprise.local/monprojet.git
cd monprojet

#3. Installer les dépendances
composer install

4. Configurer l’environnement
cp .env.example .env

Édite .env :
APP_ENV=production
APP_DEBUG=false
APP_URL=http://pointage.entreprise.local

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pointage_rh
DB_USERNAME=pointage_user
DB_PASSWORD=secure_password

5. Générer la clé d’application
php artisan key:generate

6. Migrer la base de données
php artisan migrate --force

7. Synchroniser les pointages (optionnel)
php artisan sync:checks-to-rapports

8. Configurer le serveur web (Apache)
Crée un virtual host :
<VirtualHost *:80>
    ServerName pointage.entreprise.local
    DocumentRoot "C:/xampp/htdocs/monprojet/public"
    
    <Directory "C:/xampp/htdocs/monprojet/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>

9. Redémarrer Apache
# Sous XAMPP
C:\xampp\apache_start.bat