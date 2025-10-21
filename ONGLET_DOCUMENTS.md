# 📎 Onglet Gestion des Documents - Transaction Modal

## 🎯 Objectif

Le nouvel onglet **"Documents"** permet de gérer efficacement plusieurs pièces jointes pour chaque transaction, avec des fonctionnalités avancées de nommage, catégorisation et organisation.

## ✨ Fonctionnalités Principales

### 📤 Upload de Fichiers Multiples
- **Glisser-déposer** ou sélection manuelle
- **Formats supportés** : PDF, Images (JPG, PNG, GIF), Documents Office, TXT
- **Taille maximum** : 10 MB par fichier
- **Upload simultané** de plusieurs fichiers

### 🏷️ Gestion Personnalisée
- **Nommage personnalisé** pour chaque document
- **Catégorisation** : Facture, Reçu, Chèque, Contrat, Justificatif, Autre
- **Documents obligatoires** : Marquage avec validation lors de la sauvegarde
- **Métadonnées automatiques** : Nom original, taille, type

### 👁️ Prévisualisation et Actions
- **Prévisualisation** des images en modal plein écran
- **Téléchargement** individuel des documents
- **Suppression** avec confirmation
- **Statistiques** en temps réel (nombre, taille totale, obligatoires)

### ⚡ Actions Rapides (En développement)
- **Scanner** : Capture directe depuis une caméra
- **Import email** : Récupération depuis la messagerie
- **Compression** : Optimisation automatique des fichiers
- **Export ZIP** : Archive complète de tous les documents

## 🔧 Structure Technique

### Interface Utilisateur
```html
<!-- Navigation avec 5 onglets -->
<nav>
  <button onclick="switchTransactionTab('main')">Informations principales</button>
  <button onclick="switchTransactionTab('commercial')">Informations commerciales</button>
  <button onclick="switchTransactionTab('banking')">Informations bancaires</button>
  <button onclick="switchTransactionTab('management')">Gestion et actions</button>
  <button onclick="switchTransactionTab('documents')">Documents</button> <!-- NOUVEAU -->
</nav>

<!-- Contenu de l'onglet Documents -->
<div id="tab-content-documents" class="transaction-tab-content hidden">
  <!-- Zone d'upload -->
  <!-- Liste des documents -->
  <!-- Statistiques -->
  <!-- Actions rapides -->
</div>
```

### JavaScript
```javascript
// Variables globales
let transactionDocuments = []; // Stockage des documents

// Fonctions principales
handleDocumentUpload(input)     // Gestion de l'upload
addDocumentToList(document)     // Ajout à l'interface
removeDocument(documentId)      // Suppression
updateDocumentsStats()          // Mise à jour des stats
previewDocument(documentId)     // Prévisualisation
downloadDocument(documentId)    // Téléchargement
resetDocumentsList()           // Réinitialisation
```

### Structure de Données
```javascript
// Objet document
{
  id: 'doc_timestamp_random',    // ID unique
  file: File,                    // Objet File JavaScript
  name: 'Nom personnalisé',      // Nom donné par l'utilisateur
  filename: 'fichier.pdf',       // Nom original du fichier
  size: 1024000,                 // Taille en bytes
  type: 'application/pdf',       // Type MIME
  category: 'facture',           // Catégorie choisie
  required: false,               // Document obligatoire
  uploaded: false                // Statut d'upload (futur)
}
```

## 🚀 Intégration avec la Transaction

### Collecte des Données
```javascript
// Dans saveTransaction()
if (transactionDocuments.length > 0) {
    formData.documents_metadata = JSON.stringify(
        transactionDocuments.map(doc => ({
            id: doc.id,
            name: doc.name,
            filename: doc.filename,
            size: doc.size,
            type: doc.type,
            category: doc.category,
            required: doc.required
        }))
    );
    formData.has_documents = true;
}
```

### Validation
- **Documents obligatoires** : Vérification que tous les documents marqués obligatoires ont un nom
- **Redirection** : Basculement automatique vers l'onglet Documents en cas d'erreur

## 📋 Guide d'Utilisation

### 1. Ajout de Documents
1. Cliquer sur l'onglet **"Documents"**
2. **Glisser-déposer** les fichiers ou cliquer sur **"Sélectionner des fichiers"**
3. Les documents apparaissent automatiquement dans la liste

### 2. Configuration des Documents
1. **Nommer** chaque document (ex: "Facture fournisseur ABC")
2. **Sélectionner** le type de document dans la liste déroulante
3. **Cocher** "Document obligatoire" si nécessaire

### 3. Gestion
- **👁️ Prévisualiser** : Voir les images en grand format
- **📥 Télécharger** : Sauvegarder le fichier sur l'ordinateur
- **🗑️ Supprimer** : Retirer un document (avec confirmation)

### 4. Validation
- Les documents obligatoires **doivent avoir un nom**
- La validation se fait automatiquement lors de la sauvegarde
- Redirection vers l'onglet Documents si problème détecté

## 🔄 Améliorations Futures

### Phase 2 - Upload Serveur
- **Stockage** des fichiers sur le serveur
- **Base de données** pour les métadonnées
- **Liens** entre transactions et documents

### Phase 3 - Fonctionnalités Avancées
- **OCR** : Extraction automatique des données
- **Reconnaissance** : Auto-catégorisation intelligente
- **Templates** : Modèles de documents prédéfinis
- **Signature** : Validation numérique des documents

### Phase 4 - Intégrations
- **Cloud** : Synchronisation Dropbox, Google Drive
- **Email** : Import automatique des pièces jointes
- **Scanner** : Interface avec scanners physiques
- **Mobile** : Capture photo optimisée

## 🎨 Personnalisation

### Icônes par Type de Fichier
```javascript
function getFileIcon(mimeType) {
    if (mimeType.startsWith('image/')) return '🖼️';
    if (mimeType === 'application/pdf') return '📄';
    if (mimeType.includes('word')) return '📝';
    if (mimeType.includes('excel')) return '📊';
    return '📎';
}
```

### Formats Supportés
- **PDF** : application/pdf
- **Images** : image/jpeg, image/png, image/gif
- **Word** : application/msword, application/vnd.openxmlformats-officedocument.wordprocessingml.document
- **Excel** : application/vnd.ms-excel, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet
- **Texte** : text/plain

## 📊 Statistiques Disponibles

- **Nombre total** de documents attachés
- **Taille totale** de tous les fichiers (formatée automatiquement)
- **Nombre** de documents marqués obligatoires
- **Répartition** par type de fichier (visuel)

---

*Documentation générée le 2025-10-21 - Projet Caisse avec Catégories*