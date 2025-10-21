# 🚀 GUIDE COMPLET DE MISE EN ŒUVRE
## Système de Gestion des Documents pour Transactions

---

## 📝 Table des matières

1. [Vue d'ensemble](#vue-densemble)
2. [Fichiers créés](#fichiers-créés)
3. [Installation étape par étape](#installation-étape-par-étape)
4. [Modifications manuelles requises](#modifications-manuelles-requises)
5. [Tests](#tests)
6. [Dépannage](#dépannage)

---

## 🎯 Vue d'ensemble

Ce système permet d'attacher plusieurs documents à chaque transaction. Les fonctionnalités incluent :

- **Upload multiple** via glisser-déposer ou sélecteur de fichiers
- **Gestion des métadonnées** : nom personnalisé, catégorie, caractère obligatoire
- **Stockage sécurisé** avec noms uniques et validation
- **Téléchargement et suppression** des documents
- **Intégration complète** avec le système de transactions existant

---

## 📁 Fichiers créés

### Backend

1. **`classes/TransactionDocument.php`**
   - Classe métier pour gérer les documents
   - Gère l'upload, la sauvegarde, la suppression

2. **`api/documents.php`**
   - API REST pour les documents
   - Endpoints: upload, récupération, téléchargement, suppression

### Frontend

3. **`js/documents.js`**
   - Logique client pour la gestion des documents
   - Drag & drop, validation, affichage

### Base de données

4. **`sql/create_transaction_documents_table.sql`**
   - Script de création de la table seule

5. **`sql/update_database_documents.sql`**
   - Script complet avec vérifications et commentaires
   - **C'est celui à utiliser**

### Documentation

6. **`DOCUMENTATION_DOCUMENTS.md`**
   - Documentation complète du système
   - Guide d'utilisation, API, dépannage

7. **`setup_documents.sh`**
   - Script bash pour automatiser la configuration

8. **`PATCH_SAVETRANSACTION.js`**
   - Nouvelle version de saveTransaction() avec support documents

9. **`PATCH_MODAL_CSS.css`**
   - Corrections CSS pour la mise en page du modal

10. **`GUIDE_MISE_EN_OEUVRE.md`** (ce fichier)
    - Guide pas à pas pour l'installation

---

## 🛠️ Installation étape par étape

### 🔹 Étape 1 : Mise à jour de la base de données

#### Option A : Script automatique (recommandé)

```bash
cd /chemin/vers/projet-caisse-avec-categories
bash setup_documents.sh
```

Le script va :
- Créer les dossiers d'upload
- Configurer les permissions
- Exécuter le script SQL
- Vérifier l'installation

#### Option B : Manuelle

1. **Créer les dossiers** :
   ```bash
   mkdir -p uploads/transaction_documents
   chmod 755 uploads
   chmod 755 uploads/transaction_documents
   ```

2. **Exécuter le script SQL** :
   ```bash
   psql -U votre_utilisateur -d votre_base_de_donnees -f sql/update_database_documents.sql
   ```

   Ou via psql interactif :
   ```bash
   psql -U votre_utilisateur -d votre_base_de_donnees
   ```
   Puis copiez-collez le contenu de `sql/update_database_documents.sql`.

3. **Vérifier** :
   ```sql
   \dt transaction_documents
   \d transaction_documents
   SELECT COUNT(*) FROM transaction_documents;
   ```

---

### 🔹 Étape 2 : Inclure le fichier JavaScript

**IMPORTANT** : Le fichier `documents.js` doit être inclus AVANT `main.js`.

1. **Ouvrez** `index.php`

2. **Trouvez** la section des scripts (vers la fin du fichier, juste avant `</body>`) :
   ```html
   <script src="js/main.js"></script>
   ```

3. **Ajoutez** juste AVANT cette ligne :
   ```html
   <script src="js/documents.js"></script>
   <script src="js/main.js"></script>
   ```

**Résultat attendu** :
```html
<!-- Autres scripts... -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

<!-- Nos scripts -->
<script src="js/documents.js"></script>
<script src="js/main.js"></script>
</body>
</html>
```

---

### 🔹 Étape 3 : Mettre à jour saveTransaction()

1. **Ouvrez** `js/main.js`

2. **Trouvez** la fonction `saveTransaction` (utilisez Ctrl+F)

3. **Remplacez** la fonction entière par le contenu de `PATCH_SAVETRANSACTION.js`

**Astuce** : La nouvelle version inclut :
- Upload automatique des documents après sauvegarde de la transaction
- Gestion des erreurs d'upload
- Notifications appropriées

---

### 🔹 Étape 4 : Ajouter les corrections CSS

1. **Ouvrez** `index.php`

2. **Trouvez** la section `<style>` dans le `<head>`

3. **Ajoutez** le contenu de `PATCH_MODAL_CSS.css` à la fin de cette section (juste avant `</style>`)

**Astuce** : Ces styles corrigent :
- La largeur du modal pour les onglets
- L'affichage responsive
- L'apparence du drag & drop
- Les animations

---

### 🔹 Étape 5 : Vérifier les permissions du serveur

#### Pour Apache :
```bash
sudo chown -R www-data:www-data uploads/
sudo chmod -R 755 uploads/
```

#### Pour Nginx :
```bash
sudo chown -R nginx:nginx uploads/
sudo chmod -R 755 uploads/
```

#### Vérifier :
```bash
ls -la uploads/
# Devrait afficher quelque chose comme :
# drwxr-xr-x 3 www-data www-data 4096 Oct 21 14:30 transaction_documents
```

---

### 🔹 Étape 6 : Configuration PHP (optionnel)

Pour supporter des fichiers plus volumineux :

1. **Ouvrez** `/etc/php/8.x/apache2/php.ini` (ajustez la version)

2. **Modifiez** :
   ```ini
   upload_max_filesize = 10M
   post_max_size = 12M
   max_execution_time = 300
   memory_limit = 256M
   ```

3. **Redémarrez** le serveur :
   ```bash
   sudo systemctl restart apache2
   # ou
   sudo systemctl restart nginx && sudo systemctl restart php-fpm
   ```

---

## ✅ Tests

### Test 1 : Vérification de l'installation

1. Ouvrez la console du navigateur (F12)
2. Vérifiez qu'il n'y a pas d'erreurs JavaScript
3. Tapez : `typeof uploadDocumentsToServer`
4. Résultat attendu : `"function"`

### Test 2 : Création d'une transaction avec document

1. Cliquez sur **"Nouvelle Transaction"**
2. Remplissez les champs obligatoires
3. Cliquez sur l'onglet **"📎 Documents"**
4. Glissez-déposez un fichier PDF
5. Donnez-lui un nom (ex: "Facture test")
6. Sélectionnez la catégorie **"Facture"**
7. Cliquez sur **"Valider et fermer"**
8. Vérifiez le message de succès

### Test 3 : Vérification backend

```bash
# Vérifier que le fichier a été uploadé
ls -la uploads/transaction_documents/

# Vérifier dans la base de données
psql -U votre_utilisateur -d votre_base_de_donnees
SELECT id, display_name, file_size FROM transaction_documents;
```

### Test 4 : Modification avec documents existants

1. Modifiez la transaction créée précédemment
2. Allez dans l'onglet **"Documents"**
3. Vérifiez que le document existant est affiché
4. Ajoutez un autre document
5. Sauvegardez

### Test 5 : Téléchargement

1. Modifiez une transaction avec documents
2. Cliquez sur l'icône de téléchargement
3. Vérifiez que le fichier se télécharge correctement

### Test 6 : Suppression

1. Supprimez un document d'une transaction
2. Vérifiez qu'il disparaît de la liste
3. Vérifiez que le fichier physique est supprimé :
   ```bash
   ls uploads/transaction_documents/
   ```

---

## 🔧 Dépannage

### Problème 1 : "Erreur lors de l'upload"

**Causes possibles** :
- Permissions insuffisantes sur le dossier uploads
- Taille du fichier trop grande
- Type MIME non autorisé

**Solutions** :
```bash
# Vérifier les permissions
ls -la uploads/transaction_documents/
sudo chmod 755 uploads/transaction_documents/
sudo chown www-data:www-data uploads/transaction_documents/

# Vérifier les logs PHP
tail -f /var/log/apache2/error.log
# ou
tail -f /var/log/php-fpm/error.log
```

### Problème 2 : "Table transaction_documents n'existe pas"

**Solution** :
```bash
# Re-exécuter le script SQL
psql -U votre_utilisateur -d votre_base_de_donnees -f sql/update_database_documents.sql

# Vérifier
psql -U votre_utilisateur -d votre_base_de_donnees -c "\dt transaction_documents"
```

### Problème 3 : "uploadDocumentsToServer is not defined"

**Causes** :
- `documents.js` n'est pas inclus
- `documents.js` est inclus APRES `main.js`

**Solution** :
1. Vérifiez que `documents.js` est inclus dans `index.php`
2. Assurez-vous qu'il est AVANT `main.js`
3. Videz le cache du navigateur (Ctrl+Shift+R)

### Problème 4 : Onglet "Documents" ne s'affiche pas

**Solution** :
1. Vérifiez que le HTML de l'onglet Documents existe dans `index.php`
2. Cherchez : `id="tab-content-documents"`
3. Vérifiez la console pour des erreurs JavaScript

### Problème 5 : Modal déformé

**Solution** :
1. Assurez-vous que les styles de `PATCH_MODAL_CSS.css` sont ajoutés
2. Videz le cache CSS (Ctrl+Shift+R)
3. Vérifiez qu'il n'y a pas de conflit avec d'autres styles

### Problème 6 : "Erreur 413 Request Entity Too Large"

**Solution Nginx** :
```nginx
# Dans /etc/nginx/nginx.conf ou votre fichier de site
http {
    client_max_body_size 10M;
}
```

**Solution Apache** :
```apache
# Dans .htaccess ou httpd.conf
LimitRequestBody 10485760
```

Redémarrez le serveur après modification.

---

## 📊 Checklist finale

Avant de considérer l'installation terminée, vérifiez :

- [ ] Table `transaction_documents` créée dans PostgreSQL
- [ ] Dossier `uploads/transaction_documents/` existe et est accessible en écriture
- [ ] `documents.js` est inclus dans `index.php` AVANT `main.js`
- [ ] Fonction `saveTransaction()` mise à jour avec support documents
- [ ] CSS corrigé pour la mise en page du modal
- [ ] Test d'upload réussi
- [ ] Test de téléchargement réussi
- [ ] Test de suppression réussi
- [ ] Aucune erreur dans la console JavaScript
- [ ] Aucune erreur dans les logs PHP

---

## 📞 Support

Si vous rencontrez des problèmes :

1. **Consultez les logs** :
   ```bash
   # Logs Apache
   tail -f /var/log/apache2/error.log
   
   # Logs PostgreSQL
   tail -f /var/log/postgresql/postgresql-*.log
   
   # Logs PHP-FPM
   tail -f /var/log/php-fpm/error.log
   ```

2. **Console JavaScript** : Ouvrez F12 et vérifiez l'onglet Console

3. **Network** : Vérifiez les requêtes HTTP dans l'onglet Network de F12

4. **Documentation** : Consultez `DOCUMENTATION_DOCUMENTS.md` pour plus de détails

---

## 🎉 Félicitations !

Si tous les tests passent, votre système de gestion des documents est opérationnel !

Vous pouvez maintenant :
- Attacher plusieurs documents à chaque transaction
- Les organiser par catégorie
- Les télécharger et les supprimer
- Profiter d'une interface moderne et intuitive

---

**Version** : 1.0.0  
**Date** : 2025-10-21  
**Auteur** : MiniMax Agent
