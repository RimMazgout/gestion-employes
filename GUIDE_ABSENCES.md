# 📝 Guide du Système de Gestion des Absences

## 🎯 Vue d'ensemble

Le système de gestion des absences permet de :
- **Détecter automatiquement** les employés absents
- **Justifier les absences** avec des motifs
- **Suivre les statistiques** de présence
- **Générer des rapports** détaillés
- **Exporter les données** en CSV

## 🚀 Fonctionnalités Principales

### 1. 📊 **Dashboard des Absences**
- **Statistiques en temps réel** : Total employés, présents, absents
- **Sélecteur de date** : Consulter les absences d'une date spécifique
- **Détection automatique** : Identifier les employés qui n'ont pas pointé

### 2. 🔍 **Détection Automatique**
- Analyse les pointages du jour
- Identifie les employés sans pointage d'entrée
- Propose de marquer comme absents

### 3. 📝 **Gestion des Absences**
- **Marquer absent** : Ajouter un motif d'absence
- **Modifier** : Changer le motif d'une absence
- **Supprimer** : Retirer une absence erronée

### 4. 📈 **Rapports et Analyses**
- **Rapport mensuel** : Absences par employé et par jour
- **Historique employé** : Toutes les absences d'un employé
- **Statistiques** : Moyennes, totaux, tendances

### 5. 📥 **Export de Données**
- **Format CSV** : Compatible Excel
- **Filtrage par période** : Dates personnalisables
- **Données complètes** : Nom, email, date, motif

## 🖥️ Interface Utilisateur

### Page Principale (`/absences`)

#### **Statistiques (En-tête)**
```
┌─────────────┬─────────────┬─────────────┬─────────────┐
│ Total       │ Présents    │ Absents     │ Absents     │
│ Employés    │             │ Non Just.   │ Justifiés   │
│     5       │     0       │     5       │     0       │
└─────────────┴─────────────┴─────────────┴─────────────┘
```

#### **Contrôles**
- 📅 **Sélecteur de date** : Changer la date consultée
- 🔍 **Détecter Absences** : Scan automatique
- 📊 **Rapport** : Accès aux analyses
- 📥 **Exporter** : Télécharger CSV

#### **Deux Colonnes**

**Colonne Gauche : Absents Non Justifiés**
```
🚫 Absents Non Justifiés (5)
┌─────────────────────────────────────┐
│ [RM] Rimmm Mazgooo                 │
│      rimmaz@gmail.com               │
│                    [Marquer Absent] │
└─────────────────────────────────────┘
```

**Colonne Droite : Absences Justifiées**
```
📝 Absences Justifiées (1)
┌─────────────────────────────────────┐
│ [RH] Responsable RH            [✏️][🗑️]│
│      responsable.rh@gmail.com       │
│ Motif: Test automatique - Absence  │
└─────────────────────────────────────┘
```

## 🔧 Utilisation Pratique

### **Workflow Quotidien**

1. **Matin (9h30)** - Après l'heure d'entrée
   ```
   1. Aller sur /absences
   2. Cliquer "Détecter Absences"
   3. Confirmer la détection automatique
   ```

2. **Justification des Absences**
   ```
   1. Cliquer "Marquer Absent" sur un employé
   2. Saisir le motif (maladie, congé, etc.)
   3. Confirmer
   ```

3. **Modifications**
   ```
   1. Cliquer ✏️ sur une absence justifiée
   2. Modifier le motif
   3. Sauvegarder
   ```

### **Rapports Hebdomadaires**

1. **Accéder au rapport**
   ```
   /absences → Bouton "📊 Rapport"
   ```

2. **Filtrer par période**
   ```
   Du: 01/07/2025
   Au: 31/07/2025
   [Filtrer]
   ```

3. **Analyser les données**
   - Employés avec le plus d'absences
   - Jours avec le plus d'absences
   - Tendances mensuelles

### **Export de Données**

1. **Export quotidien**
   ```
   /absences → "📥 Exporter" → CSV du jour
   ```

2. **Export personnalisé**
   ```
   /absences/rapport → Filtrer période → "📥 Exporter CSV"
   ```

## 📋 Types de Motifs Suggérés

### **Absences Justifiées**
- 🤒 **Maladie** : "Arrêt maladie - Certificat médical"
- 🏖️ **Congé payé** : "Congé payé autorisé"
- 👶 **Congé maternité** : "Congé maternité"
- 🎓 **Formation** : "Formation professionnelle"
- ⚖️ **Congé légal** : "Congé pour événement familial"

### **Absences Non Justifiées**
- ❌ **Absence injustifiée** : "Absence sans autorisation"
- ⏰ **Retard excessif** : "Retard de plus de 2 heures"
- 📞 **Non-prévenu** : "Absence non signalée"

## 🔄 Intégration avec les Pointages

### **Logique de Détection**
```
Si (Employé N'A PAS de pointage "entrée" aujourd'hui)
   ET (Pas d'absence justifiée)
Alors → Absent Non Justifié
```

### **Synchronisation**
- Les pointages sont vérifiés en temps réel
- La détection se base sur les pointages d'entrée (9h00)
- Les absences justifiées excluent de la détection

## 📊 Statistiques Disponibles

### **Dashboard Principal**
- Total employés
- Présents (avec pointage d'entrée)
- Absents non justifiés
- Absents justifiés

### **Rapport Mensuel**
- Absences par employé
- Absences par jour
- Moyenne par jour
- Employés concernés

### **Historique Employé**
- Total absences
- Absences ce mois
- Absences cette année
- Moyenne mensuelle

## 🛠️ Administration

### **Commandes Utiles**

```bash
# Tester le système
php test_absences.php

# Détecter automatiquement (via API)
curl -X POST http://localhost:8000/absences/detecter \
  -H "Content-Type: application/json" \
  -d '{"date":"2025-07-29"}'
```

### **Base de Données**

**Table `absences`**
```sql
- id_absence (PK)
- id_user (FK → utilisateurs)
- date_absence (DATE)
- motif (TEXT)
- created_at, updated_at
```

### **Routes Principales**
```
GET  /absences              → Liste des absences
POST /absences              → Créer une absence
PUT  /absences/{id}         → Modifier une absence
DELETE /absences/{id}       → Supprimer une absence
GET  /absences/rapport      → Rapport détaillé
GET  /absences/export       → Export CSV
POST /absences/detecter     → Détection automatique
```

## 🎯 Bonnes Pratiques

### **Utilisation Quotidienne**
1. ✅ Vérifier les absences après 9h30
2. ✅ Justifier rapidement les absences connues
3. ✅ Contacter les absents non justifiés
4. ✅ Mettre à jour les motifs si nécessaire

### **Gestion des Données**
1. ✅ Exporter régulièrement pour sauvegarde
2. ✅ Vérifier la cohérence avec les pointages
3. ✅ Archiver les rapports mensuels
4. ✅ Nettoyer les absences erronées

### **Rapports**
1. ✅ Générer des rapports hebdomadaires
2. ✅ Analyser les tendances mensuelles
3. ✅ Identifier les employés problématiques
4. ✅ Suivre le taux de présence global

---

## 🆘 Support

**En cas de problème :**
1. Vérifier les logs Laravel
2. Tester avec `php test_absences.php`
3. Vérifier la synchronisation des pointages
4. Consulter la documentation technique

**Statut :** ✅ Système opérationnel et testé
**Version :** 1.0 - Gestion complète des absences
**Date :** 29 juillet 2025
