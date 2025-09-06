-- Script SQL pour ajouter manuellement la colonne id_departement
-- ATTENTION: Executez ceci dans votre client MySQL (phpMyAdmin, MySQL Workbench, etc.)

-- 1. Ajouter la colonne id_departement
ALTER TABLE utilisateurs 
ADD COLUMN id_departement INT UNSIGNED NULL 
AFTER role;

-- 2. Ajouter la contrainte de cle etrangere
ALTER TABLE utilisateurs 
ADD CONSTRAINT utilisateurs_id_departement_foreign 
FOREIGN KEY (id_departement) 
REFERENCES departements(id_departement) 
ON DELETE SET NULL;

-- 3. Verifier que la colonne a ete ajoutee
DESCRIBE utilisateurs;
