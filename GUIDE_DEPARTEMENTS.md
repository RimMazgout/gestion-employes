# 🏢 Guide du Système de Gestion des Départements

## 🎯 Vue d'ensemble

Le système de gestion des départements permet de :
- **Organiser les employés** par départements
- **Assigner des managers** à chaque département
- **Suivre les statistiques** de présence par département
- **Gérer les affectations** d'employés
- **Analyser les performances** par équipe

## 🚀 Fonctionnalités Principales

### 1. 📊 **Dashboard des Départements**
- **Statistiques globales** : Total départements, employés, managers
- **Vue d'ensemble** : Cartes avec informations de chaque département
- **Création rapide** : Départements par défaut ou personnalisés

### 2. 🏗️ **Gestion des Départements**
- **Créer** : Nouveaux départements avec managers
- **Modifier** : Nom et manager d'un département
- **Supprimer** : Avec vérification des employés assignés
- **Visualiser** : Détails complets d'un département

### 3. 👥 **Gestion des Employés**
- **Assigner** : Employés à des départements
- **Retirer** : Employés d'un département
- **Visualiser** : Liste des employés par département
- **Statistiques** : Présence par département

### 4. 📈 **Rapports et Analyses**
- **Présence par département** : Qui est présent/absent
- **Statistiques temps réel** : Taux de présence
- **Historique** : Évolution des équipes

## 🖥️ Interface Utilisateur

### Page Principale (`/departments`)

#### **Statistiques (En-tête)**
```
┌─────────────┬─────────────┬─────────────┬─────────────┐
│ Total       │ Total       │ Avec        │ Moy.        │
│ Départements│ Employés    │ Manager     │ Emp/Dept    │
│     5       │     5       │     0       │    1.0      │
└─────────────┴─────────────┴─────────────┴─────────────┘
```

#### **Contrôles**
- ➕ **Nouveau Département** : Créer un département
- 🏢 **Départements par Défaut** : RH, IT, Commercial, etc.

#### **Cartes des Départements**
```
┌─────────────────────────────────────┐
│ [RH] Ressources Humaines       [👁️][✏️][🗑️]│
│ ID: 1                               │
│ 👤 Manager: Aucun manager assigné  │
│                                     │
│ ┌─────┬─────┬─────┐                │
│ │  1  │  0  │  1  │                │
│ │Emp. │Prés.│Abs. │                │
│ └─────┴─────┴─────┘                │
└─────────────────────────────────────┘
```

### Page Détails (`/departments/{id}`)

#### **En-tête du Département**
- Nom et ID du département
- Manager assigné (si applicable)
- Boutons : Retour, Modifier

#### **Statistiques du Département**
- Total employés
- Présents aujourd'hui
- Absences ce mois

#### **Liste des Employés**
- Cartes individuelles avec informations
- Statut présence (Présent/Absent)
- Actions : Voir, Retirer du département

## 🔧 Utilisation Pratique

### **Configuration Initiale**

1. **Créer les départements de base**
   ```
   1. Aller sur /departments
   2. Cliquer "🏢 Départements par Défaut"
   3. Confirmer la création
   ```

2. **Assigner des managers**
   ```
   1. Cliquer ✏️ sur un département
   2. Sélectionner un manager
   3. Sauvegarder
   ```

3. **Assigner des employés**
   ```
   1. Cliquer 👁️ sur un département
   2. Cliquer "➕ Assigner Employé"
   3. Choisir un employé sans département
   4. Confirmer
   ```

### **Gestion Quotidienne**

#### **Suivi de Présence par Département**
```
1. Consulter le dashboard départements
2. Voir les statistiques temps réel
3. Identifier les départements problématiques
4. Analyser les taux de présence
```

#### **Réorganisation des Équipes**
```
1. Retirer un employé d'un département
2. L'assigner à un nouveau département
3. Mettre à jour les managers si nécessaire
```

### **Rapports et Analyses**

#### **Analyse de Performance**
- Comparer les taux de présence entre départements
- Identifier les équipes les plus performantes
- Suivre l'évolution mensuelle

#### **Gestion des Ressources**
- Équilibrer les effectifs entre départements
- Optimiser l'organisation des équipes
- Planifier les recrutements

## 📋 Départements par Défaut Créés

Le système crée automatiquement ces départements :

1. **🏛️ Ressources Humaines**
   - Gestion du personnel
   - Recrutement et formation

2. **💻 Informatique**
   - Support technique
   - Développement

3. **📈 Commercial**
   - Ventes et marketing
   - Relation client

4. **🏭 Production**
   - Fabrication
   - Logistique

5. **💰 Comptabilité**
   - Finance
   - Gestion budgétaire

## 🔄 Intégration avec les Autres Modules

### **Avec les Pointages**
- Statistiques de présence par département
- Analyse des retards par équipe
- Suivi des horaires par département

### **Avec les Absences**
- Absences par département
- Taux d'absentéisme par équipe
- Identification des départements problématiques

### **Avec les Employés**
- Affectation automatique
- Historique des changements
- Profils complets avec département

## 🛠️ Administration

### **Structure de Base de Données**

**Table `departements`**
```sql
- id_departement (PK)
- nom (VARCHAR 50)
- id_user_manager (FK → utilisateurs)
- created_at, updated_at
```

**Table `utilisateurs` (modifiée)**
```sql
- id_user (PK)
- email, password, nom, prenom, tel, age, role
- id_departement (FK → departements) ← NOUVELLE COLONNE
- created_at, updated_at
```

### **Routes Principales**
```
GET    /departments              → Liste des départements
POST   /departments              → Créer un département
GET    /departments/{id}         → Détails d'un département
PUT    /departments/{id}         → Modifier un département
DELETE /departments/{id}         → Supprimer un département
GET    /api/employees-without-department → API employés sans département
```

### **Commandes Utiles**

```bash
# Tester le système
php test_departements.php

# Créer un département via API
curl -X POST http://localhost:8000/departments \
  -H "Content-Type: application/json" \
  -d '{"nom":"Nouveau Dept","id_user_manager":null}'

# Assigner un employé à un département
curl -X PUT http://localhost:8000/employees/{id} \
  -H "Content-Type: application/json" \
  -d '{"id_departement":1}'
```

## 📊 Statistiques Disponibles

### **Dashboard Principal**
- Total départements
- Total employés
- Départements avec manager
- Moyenne employés par département

### **Par Département**
- Nombre d'employés
- Présents aujourd'hui
- Absents aujourd'hui
- Taux de présence

### **Analyses Avancées**
- Comparaison entre départements
- Évolution des effectifs
- Performance par équipe

## 🎯 Bonnes Pratiques

### **Organisation**
1. ✅ Créer des départements logiques
2. ✅ Assigner des managers compétents
3. ✅ Équilibrer les effectifs
4. ✅ Réviser régulièrement l'organisation

### **Suivi**
1. ✅ Monitorer les taux de présence
2. ✅ Analyser les performances par équipe
3. ✅ Identifier les problèmes rapidement
4. ✅ Optimiser l'organisation

### **Maintenance**
1. ✅ Mettre à jour les affectations
2. ✅ Réviser les managers
3. ✅ Nettoyer les départements vides
4. ✅ Archiver les anciens départements

---

## 🆘 Support

**En cas de problème :**
1. Vérifier les logs Laravel
2. Tester avec `php test_departements.php`
3. Vérifier les contraintes de base de données
4. Consulter la documentation technique

**Statut :** ✅ Système opérationnel et testé
**Version :** 1.0 - Gestion complète des départements
**Date :** 29 juillet 2025

---

## 🎉 Résultats Actuels

✅ **5 départements** créés automatiquement
✅ **5 employés** assignés (100% d'assignation)
✅ **Interface web** fonctionnelle
✅ **API** opérationnelle
✅ **Statistiques** en temps réel
✅ **Migration** réussie sans perte de données
