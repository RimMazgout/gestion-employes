# 🕐 Nouveaux Horaires de Pointage

## 📋 Conditions Mises à Jour

### ⏰ Horaires de Travail
- **Entrée** : 9h00
- **Pause déjeuner** : 13h00 - 13h30 (30 minutes)
- **Reprise** : 13h30
- **Sortie** : 17h00
- **Tolérance retard** : 10 minutes

### 🎯 Règles de Pointage

#### 🌅 ENTRÉE (9h00)
- **Plage acceptée** : 8h30 → 11h00
- **À temps** : 8h30 → 9h10
- **Retard** : 9h11 → 11h00
- **Type d'événement** : `entrée`

#### 🍽️ PAUSE DÉJEUNER
**Début de pause (13h00)**
- **Plage acceptée** : 12h50 → 13h40
- **À temps** : 12h50 → 13h10
- **Retard** : 13h11 → 13h40
- **Type d'événement** : `pause_début`

**Fin de pause (13h30)**
- **Plage acceptée** : 13h20 → 14h00
- **À temps** : 13h20 → 13h40
- **Retard** : 13h41 → 14h00
- **Type d'événement** : `pause_fin`

#### 🌆 SORTIE (17h00)
- **Plage acceptée** : 16h50 → 18h00
- **À temps** : 16h50 → 17h10
- **Retard** : 17h11 → 18h00
- **Type d'événement** : `sortie`

### ⚠️ Règles Spéciales

1. **Hors plages horaires** : Tout scan en dehors des plages définies = **RETARD**

2. **Logique de détection automatique** :
   - 8h00-11h00 → Toujours `entrée`
   - 12h30-14h00 → `pause_début` ou `pause_fin` selon l'historique
   - 16h30-18h00 → Toujours `sortie`

3. **Séquence normale d'une journée** :
   ```
   09:00 → Entrée (à temps)
   13:00 → Pause début (à temps)
   13:30 → Pause fin (à temps)
   17:00 → Sortie (à temps)
   ```

## 🔧 Fichiers Modifiés

### 1. `app/Console/Commands/SyncChecksToPointages.php`
- ✅ Méthode `determineEventType()` mise à jour
- ✅ Méthode `determineStatus()` mise à jour
- ✅ Nouveaux horaires et tolérance appliqués

### 2. `app/Models/Check.php`
- ✅ Méthode `determinerTypeEvenementAuto()` mise à jour
- ✅ Méthode `determinerStatut()` mise à jour
- ✅ Logique selon les plages horaires

### 3. `force_sync.php`
- ✅ Script de synchronisation mis à jour
- ✅ Nouvelles conditions appliquées

## 🧪 Tests Effectués

### ✅ Tests d'Entrée
- 8h45 → À temps (entrée)
- 9h00 → À temps (entrée)
- 9h05 → À temps (entrée)
- 9h10 → À temps (entrée) - limite
- 9h15 → Retard (entrée)

### ✅ Tests Pause Déjeuner
- 13h00 → À temps (pause_début)
- 13h10 → À temps (pause_début) - limite
- 13h15 → Retard (pause_début)
- 13h30 → À temps (pause_fin)
- 13h40 → À temps (pause_fin) - limite

### ✅ Tests Sortie
- 17h00 → À temps (sortie)
- 17h10 → À temps (sortie) - limite
- 17h15 → Retard (sortie)

## 🚀 Comment Utiliser

### Pour les Employés
1. **Entrée** : Scanner entre 8h30 et 9h10 pour être à temps
2. **Pause** : Scanner à 13h00 (±10min) pour la pause déjeuner
3. **Reprise** : Scanner à 13h30 (±10min) pour reprendre le travail
4. **Sortie** : Scanner à 17h00 (±10min) pour la sortie

### Pour les Administrateurs
```bash
# Synchroniser les nouveaux scans
php artisan sync:checks-to-pointages

# Forcer la synchronisation
php force_sync.php

# Tester les nouveaux horaires
php test_nouveaux_horaires.php
```

## 📊 Interface Web

Les statistiques dans l'interface web reflètent automatiquement les nouvelles conditions :
- Compteurs de retards basés sur les nouvelles tolérances
- Types d'événements selon les nouvelles plages
- Statuts calculés avec la tolérance de 10 minutes

## 🔄 Migration des Données Existantes

Les pointages existants conservent leur statut d'origine. Pour recalculer avec les nouvelles conditions, utilisez :

```bash
php force_sync.php
```

## 📞 Support

En cas de questions sur les nouveaux horaires :
- Vérifiez les plages horaires dans ce document
- Testez avec `php test_nouveaux_horaires.php`
- Consultez les logs de synchronisation

---

**✅ Statut** : Nouvelles conditions implémentées et testées
**📅 Date** : 24 juillet 2025
**🔧 Version** : 2.0 - Horaires 9h-17h avec pause déjeuner
