# 📋 Système de Gestion des Documents pour Transactions

## 🎯 Vue d'ensemble

Ce système permet d'attacher plusieurs documents à chaque transaction dans l'application de gestion de caisse. Les documents sont stockés de manière sécurisée sur le serveur et référencés dans la base de données.

## ✨ Fonctionnalités

### 📄 Gestion des Documents
- **Upload multiple** : Glissez-déposez ou sélectionnez plusieurs fichiers à la fois
- **Nom personnalisé** : Donnez un nom descriptif à chaque document
- **Catégorisation** : Classez vos documents (facture, reçu, bon de commande, etc.)
- **Documents obligatoires** : Marquez certains documents comme obligatoires
- **Formats supportés** : PDF, Images (JPG, PNG, GIF), Documents Office, TXT
- **Taille maximale** : 10 MB par fichier

### 🔒 Sécurité
- Validation côté client et serveur
- Stockage sécurisé avec noms de fichiers uniques
- Suppression en cascade lors de la suppression d'une transaction

## 🚀 Installation

### Étape 1 : Mise à jour de la base de données

Exécutez le script SQL pour créer la table des documents :

```bash
psql -U votre_utilisateur -d votre_base_de_donnees -f sql/update_database_documents.sql
```

Ou connectez-vous à PostgreSQL et exécutez :

```bash
psql -U votre_utilisateur -d votre_base_de_donnees
```

Puis copiez-collez le contenu de `sql/update_database_documents.sql`.

### Étape 2 : Créer le dossier d'upload

Le dossier sera créé automatiquement au premier upload, mais vous pouvez le créer manuellement :

```bash
mkdir -p uploads/transaction_documents
chmod 755 uploads/transaction_documents
```

### Étape 3 : Inclure le fichier JavaScript

Assurez-vous que le fichier `js/documents.js` est inclus dans votre page HTML :

```html
<script src="js/documents.js"></script>
```

**Important** : Ce script doit être chargé AVANT `js/main.js`.

### Étape 4 : Vérifier les permissions

Assurez-vous que le serveur web a les permissions d'écriture sur le dossier uploads :

```bash
sudo chown -R www-data:www-data uploads/
# Ou pour Apache
sudo chown -R apache:apache uploads/
```

## 📖 Structure de la base de données

### Table `transaction_documents`

```sql
CREATE TABLE transaction_documents (
    id UUID PRIMARY KEY,
    transaction_id UUID NOT NULL,
    filename VARCHAR(255) NOT NULL,
    original_name VARCHAR(255) NOT NULL,
    display_name VARCHAR(255) NOT NULL,
    file_path TEXT NOT NULL,
    file_size INTEGER NOT NULL,
    mime_type VARCHAR(100) NOT NULL,
    category VARCHAR(100),
    is_required BOOLEAN DEFAULT FALSE,
    upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    CONSTRAINT fk_transaction 
        FOREIGN KEY (transaction_id) 
        REFERENCES transactions(id) 
        ON DELETE CASCADE
);
```

## 📡 API Endpoints

### Upload de documents

```http
POST /api/documents.php
Content-Type: multipart/form-data

FormData:
  - transaction_id: UUID de la transaction
  - files[]: Fichiers à uploader (multiple)
  - metadata: JSON des métadonnées
```

**Exemple de metadata** :
```json
[
  {
    "name": "Facture Client ABC",
    "category": "facture",
    "required": true
  },
  {
    "name": "Reçu de paiement",
    "category": "recu",
    "required": false
  }
]
```

### Récupérer les documents d'une transaction

```http
GET /api/documents.php?transaction_id={uuid}
```

**Réponse** :
```json
{
  "success": true,
  "data": [
    {
      "id": "doc-uuid",
      "transaction_id": "trans-uuid",
      "filename": "abc123.pdf",
      "original_name": "facture.pdf",
      "display_name": "Facture Client ABC",
      "file_path": "/path/to/file",
      "file_size": 125000,
      "mime_type": "application/pdf",
      "category": "facture",
      "is_required": true,
      "upload_date": "2025-10-21T14:30:00Z"
    }
  ]
}
```

### Télécharger un document

```http
GET /api/documents.php?download={document_id}
```

Réponse : Le fichier est téléchargé directement.

### Supprimer un document

```http
DELETE /api/documents.php?id={document_id}
```

## 👨‍💻 Utilisation

### 1. Ajouter une transaction avec documents

1. Cliquez sur "Nouvelle Transaction"
2. Remplissez les informations de la transaction
3. Cliquez sur l'onglet "📎 Documents"
4. Glissez-déposez vos fichiers ou cliquez sur "Choisir des fichiers"
5. Donnez un nom à chaque document
6. Sélectionnez une catégorie
7. Cochez "Obligatoire" si nécessaire
8. Cliquez sur "Valider et fermer"

### 2. Modifier une transaction existante

1. Cliquez sur l'icône de modification d'une transaction
2. Les documents existants sont affichés dans l'onglet Documents
3. Vous pouvez :
   - Télécharger les documents existants
   - Supprimer des documents existants
   - Ajouter de nouveaux documents
4. Cliquez sur "Enregistrer les modifications"

### 3. Catégories de documents

- **Facture** : Factures clients/fournisseurs
- **Reçu** : Reçus de paiement
- **Bon de commande** : Bons de commande
- **Devis** : Devis et estimations
- **Contrat** : Contrats et accords
- **Autre** : Autres documents

## 🛠️ Dépannage

### Problème : Les fichiers ne s'uploadent pas

**Solutions** :
1. Vérifiez les permissions du dossier `uploads/transaction_documents/`
2. Vérifiez la configuration PHP `upload_max_filesize` et `post_max_size`
3. Consultez les logs du serveur pour plus de détails

### Problème : "Erreur lors de l'upload"

**Solutions** :
1. Vérifiez que le fichier ne dépasse pas 10 MB
2. Vérifiez que le type de fichier est autorisé
3. Vérifiez les logs PHP : `tail -f /var/log/apache2/error.log`

### Problème : La table n'existe pas

**Solution** :
Exécutez le script de mise à jour de la base de données :
```bash
psql -U votre_utilisateur -d votre_base_de_donnees -f sql/update_database_documents.sql
```

## 📊 Limites

- **Taille maximale par fichier** : 10 MB
- **Formats autorisés** : PDF, Images (JPG, PNG, GIF), Documents Office (Word, Excel), TXT
- **Nombre de fichiers** : Illimité (mais limité par la configuration PHP)

## 🔐 Sécurité

### Bonnes pratiques implémentées

1. **Validation du type MIME** : Les fichiers sont validés côté client et serveur
2. **Noms de fichiers uniques** : Les fichiers sont renommés avec des UUIDs pour éviter les conflits
3. **Suppression en cascade** : Les fichiers sont automatiquement supprimés lorsque la transaction est supprimée
4. **Stockage hors du web root** : Les fichiers sont stockés dans un dossier protégé
5. **Authentification** : (À implémenter selon vos besoins)

### Recommandations supplémentaires

1. Implémentez un système d'authentification robuste
2. Ajoutez des quotas de stockage par utilisateur
3. Scannez les fichiers avec un antivirus
4. Sauvegardez régulièrement le dossier `uploads/`

## 📝 Exemple de configuration PHP

Dans `php.ini` :

```ini
; Taille maximale d'upload
upload_max_filesize = 10M
post_max_size = 12M

; Temps d'exécution maximum
max_execution_time = 300

; Mémoire maximale
memory_limit = 256M
```

Redémarrez le serveur après modification :
```bash
sudo systemctl restart apache2
# Ou
sudo systemctl restart nginx
sudo systemctl restart php-fpm
```

## 🔄 Mise à jour depuis une version antérieure

Si vous avez déjà l'application installée :

1. **Sauvegardez votre base de données** :
   ```bash
   pg_dump -U votre_utilisateur votre_base_de_donnees > backup.sql
   ```

2. **Exécutez le script de mise à jour** :
   ```bash
   psql -U votre_utilisateur -d votre_base_de_donnees -f sql/update_database_documents.sql
   ```

3. **Ajoutez le fichier JavaScript** dans votre `index.php` :
   ```html
   <script src="js/documents.js"></script>
   <script src="js/main.js"></script>
   ```

4. **Testez l'upload** d'un document sur une nouvelle transaction

## 📞 Support

Pour toute question ou problème :
- Consultez les logs du serveur
- Vérifiez la console JavaScript du navigateur
- Assurez-vous que tous les fichiers sont en place

## 📦 Fichiers du système

```
projet-caisse-avec-categories/
├── api/
│   └── documents.php          # API pour gérer les documents
├── classes/
│   └── TransactionDocument.php # Classe métier pour les documents
├── js/
│   ├── documents.js            # Logique frontend pour les documents
│   └── main.js                 # Script principal (intègre les documents)
├── sql/
│   ├── create_transaction_documents_table.sql
│   └── update_database_documents.sql  # Script de mise à jour
└── uploads/
    └── transaction_documents/  # Dossier de stockage des fichiers
```

---

**Version** : 1.0.0  
**Date** : 2025-10-21  
**Auteur** : MiniMax Agent
