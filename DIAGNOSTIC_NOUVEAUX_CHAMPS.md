# 🔧 DIAGNOSTIC - Nouveaux Champs Transaction Non Sauvegardés

## Problème Identifié
Les nouveaux champs (Vendeur, Mode de paiement, État bancaire, etc.) ne sont pas sauvegardés lors de la création de transactions.

## Scripts de Diagnostic Créés

### 1. `debug_nouveaux_champs.php`
**Objectif :** Diagnostic complet de la base de données et test d'insertion
**Utilisation :** Accédez à `http://votre-serveur/debug_nouveaux_champs.php`

Ce script vérifie :
- ✅ L'existence des nouvelles colonnes dans la table `transactions`
- 🧪 Test d'insertion manuelle via la classe Transaction
- 📊 Structure complète de la table
- 🔍 Comparaison des données envoyées vs sauvegardées

### 2. `test_direct_insert.php`
**Objectif :** Test d'insertion SQL directe (bypass de la classe Transaction)
**Utilisation :** Accédez à `http://votre-serveur/test_direct_insert.php`

Ce script teste :
- 🎯 Insertion SQL pure sans passer par les classes PHP
- 📋 Vérification que la base de données accepte les nouveaux champs

### 3. Logs API améliorés
**Objectif :** Voir exactement quelles données l'API reçoit
**Utilisation :** Consultez les logs du serveur web après avoir créé une transaction

## Étapes de Diagnostic

### ÉTAPE 1 : Vérification Base de Données
```bash
# Exécutez le script SQL si pas encore fait
psql -d votre_base_de_donnees -f add_missing_columns.sql

# Ou directement depuis psql
\c votre_base_de_donnees
\i add_missing_columns.sql
```

### ÉTAPE 2 : Test des Scripts
1. **Ouvrez `debug_nouveaux_champs.php`** dans votre navigateur
2. **Vérifiez** que toutes les 8 nouvelles colonnes sont présentes
3. **Regardez** si le test d'insertion fonctionne

### ÉTAPE 3 : Test Interface Web
1. **Ouvrez** l'interface de gestion des transactions
2. **Remplissez** tous les champs dans les 4 onglets
3. **Consultez** les logs du serveur pour voir les données reçues par l'API
4. **Vérifiez** la transaction créée dans l'interface

## Solutions Possibles

### Si les colonnes n'existent pas
```sql
-- Exécutez le script SQL
\i add_missing_columns.sql
```

### Si les colonnes existent mais les données ne se sauvegardent pas

#### Problème JavaScript (collecte des données)
```javascript
// Vérifiez dans la console développeur si les champs sont collectés
console.log('FormData:', formData);
```

#### Problème API (réception des données)
```bash
# Consultez les logs
tail -f /var/log/apache2/error.log
# ou
tail -f /var/log/nginx/error.log
```

#### Problème Base de Données (contraintes)
```sql
-- Vérifiez les contraintes
SELECT conname, pg_get_constraintdef(oid) 
FROM pg_constraint 
WHERE conrelid = 'transactions'::regclass;
```

## Commandes de Vérification Rapide

### 1. Vérifier les colonnes
```sql
SELECT column_name, data_type 
FROM information_schema.columns 
WHERE table_name = 'transactions' 
AND column_name IN ('payment_method', 'seller', 'bank_status', 'value_date', 'commercial_notes', 'banking_notes', 'due_date', 'attachment_path');
```

### 2. Vérifier une transaction récente
```sql
SELECT id, description, payment_method, seller, bank_status 
FROM transactions 
ORDER BY created_at DESC 
LIMIT 5;
```

### 3. Test d'insertion manuelle
```sql
INSERT INTO transactions (
    id, type, description, amount, date, account_id, balance_after,
    payment_method, seller, bank_status, commercial_notes
) VALUES (
    uuid_generate_v4(), 'depense', 'Test manuel', 10.00, CURRENT_DATE,
    (SELECT id FROM comptes LIMIT 1), 1000.00,
    'carte', 'Test Vendeur', 'valide', 'Test notes'
);
```

## Actions Immédiates

1. **PRIORITÉ 1** : Exécutez `debug_nouveaux_champs.php` pour identifier le problème exact
2. **PRIORITÉ 2** : Si colonnes manquantes → Exécutez `add_missing_columns.sql`
3. **PRIORITÉ 3** : Si colonnes présentes → Testez l'interface web avec logs activés
4. **PRIORITÉ 4** : Analysez les logs pour identifier où se situe le problème

## Fichiers Modifiés

- ✅ `/api/transactions.php` - Logs de débogage ajoutés
- 🆕 `/debug_nouveaux_champs.php` - Script de diagnostic complet
- 🆕 `/test_direct_insert.php` - Test d'insertion SQL directe

## Contact Debug
Si le problème persiste après ces tests, envoyez-moi :
1. Le résultat de `debug_nouveaux_champs.php`
2. Les logs du serveur lors d'une tentative d'insertion
3. Le résultat de `test_direct_insert.php`

---
*Généré le $(date) - Projet Caisse avec Catégories*