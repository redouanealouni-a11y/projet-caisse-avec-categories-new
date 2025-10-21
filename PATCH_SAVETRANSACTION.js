/**
 * Patch pour intégrer l'upload de documents dans la fonction saveTransaction
 * 
 * INSTRUCTIONS:
 * 1. Ouvrez le fichier js/main.js
 * 2. Trouvez la fonction saveTransaction
 * 3. Remplacez-la par la version ci-dessous
 */

async function saveTransaction(continueAdding = false) {
    try {
        // Collecte des données du formulaire principal
        const formData = {
            type: document.getElementById('transaction-type').value,
            description: document.getElementById('transaction-description').value,
            amount: parseFloat(document.getElementById('transaction-amount').value),
            date: document.getElementById('transaction-date').value,
            account_id: document.getElementById('transaction-account').value,
            category_id: document.getElementById('transaction-category').value || null,
            reference: document.getElementById('transaction-reference').value || null,
            notes: document.getElementById('transaction-notes').value || null
        };
        
        // Collecte des nouveaux champs avec vérification d'existence
        const paymentMethodField = document.getElementById('transaction-payment-method');
        if (paymentMethodField) {
            formData.payment_method = paymentMethodField.value || null;
        }
        
        const sellerField = document.getElementById('transaction-seller');
        if (sellerField) {
            formData.seller = sellerField.value || null;
        }
        
        const bankStatusField = document.getElementById('transaction-bank-status');
        if (bankStatusField) {
            formData.bank_status = bankStatusField.value || 'en_attente';
        }
        
        const valueDateField = document.getElementById('transaction-value-date');
        if (valueDateField) {
            formData.value_date = valueDateField.value || null;
        }
        
        const commercialNotesField = document.getElementById('transaction-commercial-notes');
        if (commercialNotesField) {
            formData.commercial_notes = commercialNotesField.value || null;
        }
        
        const bankingNotesField = document.getElementById('transaction-banking-notes');
        if (bankingNotesField) {
            formData.banking_notes = bankingNotesField.value || null;
        }
        
        // Gestion des champs conditionnels
        const tiersCheckbox = document.getElementById('transaction-tiers-enabled');
        const tiersSelect = document.getElementById('transaction-tiers');
        if (tiersCheckbox && tiersSelect) {
            formData.tiers_id = tiersCheckbox.checked ? (tiersSelect.value || null) : null;
        } else {
            // Fallback pour l'ancien système
            formData.tiers_id = document.getElementById('transaction-tiers')?.value || null;
        }
        
        const dueDateCheckbox = document.getElementById('transaction-due-date-enabled');
        const dueDateInput = document.getElementById('transaction-due-date');
        if (dueDateCheckbox && dueDateInput) {
            formData.due_date = dueDateCheckbox.checked ? (dueDateInput.value || null) : null;
        }

        // Validation des champs obligatoires
        if (!formData.type || !formData.description || !formData.amount || !formData.account_id) {
            showNotification('Veuillez remplir tous les champs obligatoires dans l\'onglet "Informations principales"', 'error');
            // Basculer vers l'onglet principal si on n'y est pas
            switchTransactionTab('main');
            return;
        }

        if (formData.amount <= 0) {
            showNotification('Le montant doit être positif', 'error');
            switchTransactionTab('main');
            return;
        }

        // Validation des documents obligatoires (si la fonction existe)
        if (typeof transactionDocuments !== 'undefined' && transactionDocuments.length > 0) {
            const requiredDocuments = transactionDocuments.filter(doc => doc.required && (!doc.name || doc.name.trim() === ''));
            if (requiredDocuments.length > 0) {
                showNotification('Veuillez nommer tous les documents marqués comme obligatoires', 'error');
                switchTransactionTab('documents');
                return;
            }
        }

        // Sauvegarder la transaction
        const method = editingId ? 'PUT' : 'POST';
        const url = editingId ? `/transactions.php?id=${editingId}` : '/transactions.php';

        const response = await apiCall(url, {
            method: method,
            body: formData
        });

        // Récupérer l'ID de la transaction créée ou modifiée
        const transactionId = editingId || (response.data && response.data.id);

        // Upload des documents (si la fonction existe)
        if (typeof uploadDocumentsToServer === 'function' && typeof transactionDocuments !== 'undefined' && transactionDocuments.length > 0) {
            try {
                console.log(`📤 Upload des documents pour la transaction ${transactionId}`);
                const uploadResult = await uploadDocumentsToServer(transactionId);
                
                if (uploadResult.success && uploadResult.count > 0) {
                    showNotification(`Transaction sauvegardée avec ${uploadResult.count} document(s)`, 'success');
                } else {
                    showNotification('Transaction sauvegardée (documents non uploadés)', 'warning');
                }
            } catch (uploadError) {
                console.error('❌ Erreur lors de l\'upload des documents:', uploadError);
                showNotification('Transaction sauvegardée mais erreur lors de l\'upload des documents: ' + uploadError.message, 'warning');
            }
        } else {
            const message = editingId ? 'Transaction mise à jour avec succès' : 'Transaction enregistrée avec succès';
            showNotification(message, 'success');
        }

        // Recharger les données
        await loadAllData();
        await updateTransactionsDisplay();
        updateAllDisplays();

        if (currentSection === 'dashboard') {
            updateDashboard();
        }

        if (continueAdding && !editingId) {
            openTransactionModal(); // Réinitialiser pour une nouvelle saisie
        } else {
            closeTransactionModal();
        }

    } catch (error) {
        console.error('Erreur lors de l\'enregistrement:', error);
        showNotification(error.message, 'error');
    }
}

/**
 * Mettre à jour resetTransactionForm pour inclure les documents
 */
function resetTransactionForm() {
    document.getElementById('transactionForm').reset();
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('transaction-date').value = today;
    
    // Réinitialiser l'onglet documents si la fonction existe
    if (typeof resetDocumentsTab === 'function') {
        resetDocumentsTab();
    }
}

/**
 * Mettre à jour editTransaction pour charger les documents
 */
async function editTransaction(id) {
    try {
        const response = await apiCall(`/transactions.php?id=${id}`);
        const transaction = response.data;

        if (!transaction) {
            showNotification('Transaction non trouvée.', 'error');
            return;
        }

        editingId = id;

        // Remplir le formulaire (code existant)
        document.getElementById('transaction-type').value = transaction.type;
        document.getElementById('transaction-account').value = transaction.account_id;
        document.getElementById('transaction-description').value = transaction.description;
        document.getElementById('transaction-amount').value = transaction.amount;
        document.getElementById('transaction-date').value = transaction.date;
        document.getElementById('transaction-category').value = transaction.category_id || '';
        document.getElementById('transaction-reference').value = transaction.reference || '';
        document.getElementById('transaction-notes').value = transaction.notes || '';
        
        // Remplir les nouveaux champs
        // ...

        // Charger les documents si la fonction existe
        if (typeof loadTransactionDocuments === 'function') {
            try {
                await loadTransactionDocuments(id);
            } catch (error) {
                console.error('Erreur lors du chargement des documents:', error);
            }
        }

        // Changer le titre et afficher la modal
        document.querySelector('#transaction-modal-title').textContent = 'Modifier la Transaction';
        switchTransactionTab('main');
        document.getElementById('transactionModal').style.display = 'block';

    } catch (error) {
        console.error('Erreur lors du chargement de la transaction:', error);
        showNotification(error.message, 'error');
    }
}
