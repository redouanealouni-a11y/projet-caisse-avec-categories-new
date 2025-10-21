// ====================================
// GESTION DES DOCUMENTS POUR TRANSACTIONS
// ====================================

// Tableau pour stocker les documents avant l'upload
let transactionDocuments = [];
let documentIdCounter = 0;

// Catégories de documents prédéfinies
const documentCategories = [
    { value: 'facture', label: 'Facture' },
    { value: 'recu', label: 'Reçu' },
    { value: 'bon_commande', label: 'Bon de commande' },
    { value: 'devis', label: 'Devis' },
    { value: 'contrat', label: 'Contrat' },
    { value: 'autre', label: 'Autre' }
];

/**
 * Initialiser l'onglet documents
 */
function initializeDocumentsTab() {
    console.log('📄 Initialisation de l\'onglet documents');
    
    // Réinitialiser le tableau de documents
    transactionDocuments = [];
    documentIdCounter = 0;
    
    // Réinitialiser l'affichage
    updateDocumentsDisplay();
    updateDocumentsStats();
}

/**
 * Gérer le drag & drop
 */
function setupDocumentDropzone() {
    const dropzone = document.getElementById('document-dropzone');
    
    if (!dropzone) {
        console.error('❌ Zone de dépôt introuvable');
        return;
    }
    
    // Empêcher le comportement par défaut
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, preventDefaults, false);
        document.body.addEventListener(eventName, preventDefaults, false);
    });
    
    // Mettre en surbrillance la zone de dépôt
    ['dragenter', 'dragover'].forEach(eventName => {
        dropzone.addEventListener(eventName, () => {
            dropzone.classList.add('border-blue-500', 'bg-blue-50');
        }, false);
    });
    
    ['dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, () => {
            dropzone.classList.remove('border-blue-500', 'bg-blue-50');
        }, false);
    });
    
    // Gérer le drop
    dropzone.addEventListener('drop', handleDrop, false);
}

function preventDefaults(e) {
    e.preventDefault();
    e.stopPropagation();
}

function handleDrop(e) {
    const dt = e.dataTransfer;
    const files = dt.files;
    
    handleDocumentFiles(files);
}

/**
 * Ouvrir le sélecteur de fichiers
 */
function openDocumentPicker() {
    const input = document.getElementById('document-file-input');
    if (input) {
        input.click();
    }
}

/**
 * Gérer la sélection de fichiers via input
 */
function handleDocumentSelection(event) {
    const files = event.target.files;
    handleDocumentFiles(files);
    // Réinitialiser l'input pour permettre de sélectionner le même fichier
    event.target.value = '';
}

/**
 * Traiter les fichiers sélectionnés
 */
function handleDocumentFiles(files) {
    console.log(`📁 ${files.length} fichier(s) sélectionné(s)`);
    
    // Valider et ajouter chaque fichier
    Array.from(files).forEach(file => {
        // Validation de la taille (10 MB max)
        const maxSize = 10 * 1024 * 1024; // 10 MB
        if (file.size > maxSize) {
            showNotification(`Le fichier "${file.name}" est trop volumineux (max 10 MB)`, 'error');
            return;
        }
        
        // Validation du type de fichier
        const allowedTypes = [
            'application/pdf',
            'image/jpeg',
            'image/jpg',
            'image/png',
            'image/gif',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'text/plain'
        ];
        
        if (!allowedTypes.includes(file.type)) {
            showNotification(`Type de fichier non autorisé pour "${file.name}"`, 'error');
            return;
        }
        
        // Ajouter le document au tableau
        addDocumentToList(file);
    });
    
    // Mettre à jour l'affichage
    updateDocumentsDisplay();
    updateDocumentsStats();
}

/**
 * Ajouter un document au tableau
 */
function addDocumentToList(file) {
    const doc = {
        id: `doc-${documentIdCounter++}`,
        file: file,
        name: '',
        filename: file.name,
        size: file.size,
        type: file.type,
        category: 'autre',
        required: false
    };
    
    transactionDocuments.push(doc);
    console.log(`✅ Document ajouté:`, doc);
}

/**
 * Mettre à jour l'affichage de la liste des documents
 */
function updateDocumentsDisplay() {
    const tbody = document.getElementById('documents-list-tbody');
    
    if (!tbody) {
        console.error('❌ Tableau des documents introuvable');
        return;
    }
    
    // Afficher un message si aucun document
    if (transactionDocuments.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                    <i class="fas fa-inbox text-4xl mb-2"></i>
                    <p>Aucun document attaché</p>
                    <p class="text-sm">Glissez-déposez des fichiers ou cliquez sur le bouton ci-dessus</p>
                </td>
            </tr>
        `;
        return;
    }
    
    // Afficher la liste des documents
    tbody.innerHTML = transactionDocuments.map((doc, index) => `
        <tr class="hover:bg-gray-50">
            <td class="px-4 py-2">
                <i class="${getFileIcon(doc.type)} text-blue-600 mr-2"></i>
                ${sanitizeHTML(doc.filename)}
            </td>
            <td class="px-4 py-2">
                <input type="text" 
                       id="doc-name-${doc.id}"
                       value="${sanitizeHTML(doc.name)}"
                       placeholder="Nom du document"
                       class="w-full px-2 py-1 border rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                       onchange="updateDocumentName('${doc.id}', this.value)">
            </td>
            <td class="px-4 py-2">
                <select id="doc-category-${doc.id}"
                        class="w-full px-2 py-1 border rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                        onchange="updateDocumentCategory('${doc.id}', this.value)">
                    ${documentCategories.map(cat => `
                        <option value="${cat.value}" ${doc.category === cat.value ? 'selected' : ''}>
                            ${cat.label}
                        </option>
                    `).join('')}
                </select>
            </td>
            <td class="px-4 py-2 text-center">
                <label class="inline-flex items-center cursor-pointer">
                    <input type="checkbox" 
                           id="doc-required-${doc.id}"
                           ${doc.required ? 'checked' : ''}
                           onchange="updateDocumentRequired('${doc.id}', this.checked)"
                           class="form-checkbox h-5 w-5 text-blue-600">
                </label>
            </td>
            <td class="px-4 py-2 text-sm text-gray-600">
                ${formatFileSize(doc.size)}
            </td>
            <td class="px-4 py-2 text-center">
                <button type="button" 
                        onclick="removeDocument('${doc.id}')"
                        class="text-red-600 hover:text-red-800"
                        title="Supprimer">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        </tr>
    `).join('');
}

/**
 * Mettre à jour les statistiques des documents
 */
function updateDocumentsStats() {
    const countElement = document.getElementById('documents-count');
    const sizeElement = document.getElementById('documents-total-size');
    
    if (countElement) {
        countElement.textContent = transactionDocuments.length;
    }
    
    if (sizeElement) {
        const totalSize = transactionDocuments.reduce((sum, doc) => sum + doc.size, 0);
        sizeElement.textContent = formatFileSize(totalSize);
    }
}

/**
 * Mettre à jour le nom d'un document
 */
function updateDocumentName(docId, name) {
    const doc = transactionDocuments.find(d => d.id === docId);
    if (doc) {
        doc.name = name;
        console.log(`✅ Nom du document mis à jour:`, docId, name);
    }
}

/**
 * Mettre à jour la catégorie d'un document
 */
function updateDocumentCategory(docId, category) {
    const doc = transactionDocuments.find(d => d.id === docId);
    if (doc) {
        doc.category = category;
        console.log(`✅ Catégorie du document mise à jour:`, docId, category);
    }
}

/**
 * Mettre à jour le caractère obligatoire d'un document
 */
function updateDocumentRequired(docId, required) {
    const doc = transactionDocuments.find(d => d.id === docId);
    if (doc) {
        doc.required = required;
        console.log(`✅ Caractère obligatoire mis à jour:`, docId, required);
    }
}

/**
 * Supprimer un document de la liste
 */
function removeDocument(docId) {
    const index = transactionDocuments.findIndex(d => d.id === docId);
    if (index > -1) {
        const doc = transactionDocuments[index];
        transactionDocuments.splice(index, 1);
        console.log(`🗑️ Document supprimé:`, doc.filename);
        
        // Mettre à jour l'affichage
        updateDocumentsDisplay();
        updateDocumentsStats();
        
        showNotification(`Document "${doc.filename}" supprimé`, 'success');
    }
}

/**
 * Vider tous les documents
 */
function clearAllDocuments() {
    if (transactionDocuments.length === 0) {
        return;
    }
    
    if (confirm('Voulez-vous vraiment supprimer tous les documents ?')) {
        transactionDocuments = [];
        updateDocumentsDisplay();
        updateDocumentsStats();
        showNotification('Tous les documents ont été supprimés', 'success');
    }
}

/**
 * Uploader les documents vers le serveur
 */
async function uploadDocumentsToServer(transactionId) {
    if (transactionDocuments.length === 0) {
        console.log('👍 Aucun document à uploader');
        return { success: true, count: 0 };
    }
    
    console.log(`📤 Upload de ${transactionDocuments.length} document(s) pour la transaction ${transactionId}`);
    
    try {
        // Préparer FormData pour l'upload multiple
        const formData = new FormData();
        formData.append('transaction_id', transactionId);
        
        // Ajouter chaque fichier
        transactionDocuments.forEach((doc, index) => {
            formData.append('files[]', doc.file);
        });
        
        // Ajouter les métadonnées
        const metadata = transactionDocuments.map(doc => ({
            name: doc.name || doc.filename,
            category: doc.category,
            required: doc.required
        }));
        formData.append('metadata', JSON.stringify(metadata));
        
        // Envoyer la requête
        const response = await fetch(`${API_BASE}/documents.php`, {
            method: 'POST',
            body: formData
            // Ne pas définir Content-Type, le navigateur le fait automatiquement avec boundary
        });
        
        if (!response.ok) {
            const errorData = await response.json().catch(() => ({}));
            throw new Error(errorData.message || `Erreur HTTP: ${response.status}`);
        }
        
        const result = await response.json();
        
        if (result.success) {
            console.log(`✅ ${result.data.length} document(s) uploadé(s) avec succès`);
            
            // Réinitialiser la liste locale après un upload réussi
            transactionDocuments = [];
            updateDocumentsDisplay();
            updateDocumentsStats();
            
            return { success: true, count: result.data.length, data: result.data };
        } else {
            throw new Error(result.message || 'Erreur lors de l\'upload');
        }
        
    } catch (error) {
        console.error('❌ Erreur lors de l\'upload des documents:', error);
        throw error;
    }
}

/**
 * Charger les documents d'une transaction existante
 */
async function loadTransactionDocuments(transactionId) {
    try {
        console.log(`📂 Chargement des documents de la transaction ${transactionId}`);
        
        const response = await apiCall(`/documents.php?transaction_id=${transactionId}`);
        
        if (response.success && response.data) {
            console.log(`✅ ${response.data.length} document(s) chargé(s)`);
            displayExistingDocuments(response.data);
            return response.data;
        }
        
        return [];
        
    } catch (error) {
        console.error('❌ Erreur lors du chargement des documents:', error);
        return [];
    }
}

/**
 * Afficher les documents existants (pour modification)
 */
function displayExistingDocuments(documents) {
    const container = document.getElementById('existing-documents-list');
    
    if (!container) {
        console.error('❌ Conteneur des documents existants introuvable');
        return;
    }
    
    if (documents.length === 0) {
        container.innerHTML = '<p class="text-gray-500 text-sm">Aucun document existant</p>';
        return;
    }
    
    container.innerHTML = `
        <div class="space-y-2">
            ${documents.map(doc => `
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100">
                    <div class="flex items-center space-x-3">
                        <i class="${getFileIcon(doc.mime_type)} text-blue-600 text-xl"></i>
                        <div>
                            <p class="font-medium">${sanitizeHTML(doc.display_name)}</p>
                            <p class="text-xs text-gray-500">
                                ${sanitizeHTML(doc.category)} • ${formatFileSize(doc.file_size)}
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <button type="button" 
                                onclick="downloadDocument('${doc.id}')"
                                class="text-blue-600 hover:text-blue-800"
                                title="Télécharger">
                            <i class="fas fa-download"></i>
                        </button>
                        <button type="button" 
                                onclick="deleteExistingDocument('${doc.id}')"
                                class="text-red-600 hover:text-red-800"
                                title="Supprimer">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            `).join('')}
        </div>
    `;
}

/**
 * Télécharger un document existant
 */
function downloadDocument(documentId) {
    window.open(`${API_BASE}/documents.php?download=${documentId}`, '_blank');
}

/**
 * Supprimer un document existant
 */
async function deleteExistingDocument(documentId) {
    if (!confirm('Voulez-vous vraiment supprimer ce document ?')) {
        return;
    }
    
    try {
        await apiCall(`/documents.php?id=${documentId}`, {
            method: 'DELETE'
        });
        
        showNotification('Document supprimé avec succès', 'success');
        
        // Recharger les documents si on est en mode édition
        if (editingId) {
            await loadTransactionDocuments(editingId);
        }
        
    } catch (error) {
        console.error('❌ Erreur lors de la suppression du document:', error);
        showNotification('Erreur lors de la suppression: ' + error.message, 'error');
    }
}

/**
 * Réinitialiser l'onglet documents
 */
function resetDocumentsTab() {
    transactionDocuments = [];
    documentIdCounter = 0;
    updateDocumentsDisplay();
    updateDocumentsStats();
    
    // Vider la liste des documents existants
    const existingContainer = document.getElementById('existing-documents-list');
    if (existingContainer) {
        existingContainer.innerHTML = '<p class="text-gray-500 text-sm">Aucun document existant</p>';
    }
}

// === FONCTIONS UTILITAIRES ===

/**
 * Obtenir l'icône appropriée selon le type MIME
 */
function getFileIcon(mimeType) {
    if (mimeType.startsWith('image/')) {
        return 'fas fa-file-image';
    } else if (mimeType.includes('pdf')) {
        return 'fas fa-file-pdf';
    } else if (mimeType.includes('word')) {
        return 'fas fa-file-word';
    } else if (mimeType.includes('excel') || mimeType.includes('spreadsheet')) {
        return 'fas fa-file-excel';
    } else if (mimeType.includes('text')) {
        return 'fas fa-file-alt';
    } else {
        return 'fas fa-file';
    }
}

/**
 * Formater la taille d'un fichier
 */
function formatFileSize(bytes) {
    if (bytes === 0) return '0 B';
    
    const k = 1024;
    const sizes = ['B', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    
    return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
}

/**
 * Fonctions supplémentaires (optionnelles)
 */
function compressDocuments() {
    showNotification('Fonctionnalité de compression en développement', 'info');
}

function exportDocuments() {
    showNotification('Fonctionnalité d\'exportation en développement', 'info');
}

// Initialiser les écouteurs au chargement de la page
document.addEventListener('DOMContentLoaded', function() {
    setupDocumentDropzone();
    console.log('✅ Module de gestion des documents initialisé');
});
