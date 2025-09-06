# Intégration Application QR - Système de Pointage

## 📋 Vue d'ensemble

Cette documentation explique comment l'application QR externe (`https://employee_portal.youmrabti.com`) s'intègre avec le système de pointage Laravel.

## 🔄 Flux de fonctionnement

### 1. Scan QR par l'employé
- L'employé clique sur "Scanner QR" dans l'interface Laravel
- Il est redirigé vers `https://employee_portal.youmrabti.com/#/login`
- Il se connecte avec ses identifiants (role: `user`)
- Il scanne le QR code généré par le responsable RH (role: `gate`)

### 2. Enregistrement du scan
- Le scan est enregistré dans la table `checks` de la base de données partagée
- Les données incluent : `user_id`, `scan_time`, `checkType`, etc.

### 3. Synchronisation automatique
- Le système Laravel détecte les nouveaux scans
- Il synchronise automatiquement vers la table `pointages`
- Il crée/met à jour l'utilisateur dans la table `utilisateurs` si nécessaire

## 🗄️ Structure des données

### Table `users` (App QR)
```sql
- id (primary key)
- name
- email
- password
- role ('user' pour employés, 'gate' pour RH)
```

### Table `checks` (Scans QR)
```sql
- id (primary key)
- user_id (foreign key vers users.id)
- qr_id
- user_scan_id
- checkType ('in', 'out', etc.)
- scan_time (datetime)
```

### Table `utilisateurs` (Système Laravel)
```sql
- id_user (primary key)
- email
- nom, prenom
- role ('employe', 'responsable_rh')
```

### Table `pointages` (Système Laravel)
```sql
- id_pointage (primary key)
- id_user (foreign key vers utilisateurs.id_user)
- type_evenement ('entrée', 'sortie', 'pause_début', 'pause_fin')
- horaire (datetime)
- statut ('à temps', 'retard')
```

## 🚀 Commandes de synchronisation

### Synchronisation manuelle
```bash
# Synchroniser depuis aujourd'hui
php artisan sync:checks-to-pointages

# Synchroniser depuis une date spécifique
php artisan sync:checks-to-pointages --from-date=2025-07-20

# Forcer la synchronisation (écrase les doublons)
php artisan sync:checks-to-pointages --force
```

### Synchronisation via interface web
- Bouton "Synchroniser" sur la page des pointages
- Route: `POST /pointages/sync`

## 🔧 Configuration

### Variables d'environnement
```env
# URL de l'application QR
QR_APP_URL=https://employee_portal.youmrabti.com/#/login

# Paramètres de pointage
WORK_START_TIME=08:00
LATE_TOLERANCE_MINUTES=15
```

### Horaires de travail
- Début: 08:00
- Tolérance retard: 15 minutes
- Après 08:15 = statut "retard"

## 📡 API Webhook (Optionnel)

Pour une synchronisation en temps réel, l'app QR peut envoyer des notifications :

### Endpoint
```
POST /api/qr-scan-notification
```

### Payload
```json
{
    "user_id": 123,
    "scan_time": "2025-07-24 08:30:00",
    "check_type": "in"
}
```

### Réponse
```json
{
    "success": true,
    "message": "Scan enregistré avec succès",
    "check_id": 456
}
```

## 🔄 Logique des types d'événements

Le système détermine automatiquement le type d'événement :

1. **Premier scan du jour** → `entrée`
2. **Après entrée** → `pause_début`
3. **Après pause_début** → `pause_fin`
4. **Après pause_fin** → `sortie`
5. **Après sortie** → `entrée` (retour)

## 🎯 Points d'intégration

### 1. Redirection vers l'app QR
- **Route**: `/pointages/scanner`
- **Action**: Redirige vers l'app QR externe
- **Target**: `_blank` (nouvel onglet)

### 2. Synchronisation des utilisateurs
- Mapping automatique via email
- Création auto des utilisateurs manquants
- Conversion des rôles : `user` → `employe`

### 3. Interface utilisateur
- Statistiques en temps réel
- Liste des pointages avec pagination
- Boutons d'action (Scanner, Synchroniser, Instructions)

## 🛠️ Maintenance

### Vérification des données
```bash
# Tester la synchronisation
php test_sync.php

# Vérifier les tables
php artisan tinker
>>> DB::table('checks')->count()
>>> DB::table('pointages')->count()
```

### Logs et debugging
- Logs Laravel : `storage/logs/laravel.log`
- Erreurs de synchronisation dans les logs
- Utiliser `php artisan pail` pour monitoring en temps réel

## 🔒 Sécurité

### Authentification
- L'app QR gère l'authentification des utilisateurs
- Le système Laravel fait confiance aux données de l'app QR
- Validation des données lors de la synchronisation

### Validation des rôles
- Seuls les utilisateurs avec role `user` peuvent scanner
- Les responsables RH (role `gate`) génèrent les QR codes
- Vérification des permissions côté app QR

## 📞 Support

En cas de problème :

1. **Vérifier la connectivité** entre les systèmes
2. **Contrôler les logs** de synchronisation
3. **Tester manuellement** avec la commande artisan
4. **Vérifier les données** dans les tables

### Contacts
- **Technique** : Développeur système
- **Fonctionnel** : Service RH
- **Urgence** : Administrateur système
