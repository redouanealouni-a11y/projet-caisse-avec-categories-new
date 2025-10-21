<?php
/**
 * Script de test pour vérifier la correction du champ référence
 * Date: 2025-10-20
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/classes/Transaction.php';

echo "🔧 Test de la correction du champ référence...\n\n";

try {
    $transactionHandler = new Transaction();
    
    // Test 1: Récupérer une transaction existante avec getById
    echo "1️⃣ Test de récupération avec getById()...\n";
    
    $db = new Database();
    $existingTransaction = $db->fetchOne("SELECT id FROM transactions LIMIT 1");
    
    if ($existingTransaction) {
        $transaction = $transactionHandler->getById($existingTransaction['id']);
        
        if (array_key_exists('reference', $transaction)) {
            echo "✅ Le champ 'reference' est présent dans getById()\n";
            echo "   Valeur actuelle: " . ($transaction['reference'] ?: 'NULL') . "\n";
        } else {
            echo "❌ Le champ 'reference' est absent de getById()\n";
            echo "   Champs disponibles: " . implode(', ', array_keys($transaction)) . "\n";
        }
    } else {
        echo "⚠️ Aucune transaction trouvée pour le test\n";
    }
    
    // Test 2: Récupérer la liste des transactions avec getAll
    echo "\n2️⃣ Test de récupération avec getAll()...\n";
    
    $transactions = $transactionHandler->getAll(['limit' => 1]);
    
    if (!empty($transactions)) {
        $transaction = $transactions[0];
        
        if (array_key_exists('reference', $transaction)) {
            echo "✅ Le champ 'reference' est présent dans getAll()\n";
            echo "   Valeur actuelle: " . ($transaction['reference'] ?: 'NULL') . "\n";
        } else {
            echo "❌ Le champ 'reference' est absent de getAll()\n";
            echo "   Champs disponibles: " . implode(', ', array_keys($transaction)) . "\n";
        }
    } else {
        echo "⚠️ Aucune transaction trouvée pour le test\n";
    }
    
    // Test 3: Créer une transaction avec référence pour vérifier le stockage
    echo "\n3️⃣ Test de création avec référence...\n";
    
    // Récupérer un compte existant
    $accounts = $db->fetchAll("SELECT id FROM comptes LIMIT 1");
    if (empty($accounts)) {
        echo "❌ Aucun compte trouvé pour le test\n";
    } else {
        $accountId = $accounts[0]['id'];
        
        $testData = [
            'type' => 'recette',
            'description' => 'Test correction référence',
            'amount' => 50.25,
            'date' => date('Y-m-d'),
            'account_id' => $accountId,
            'reference' => 'TEST-CORR-' . date('YmdHis'),
            'notes' => 'Test pour vérifier le champ référence'
        ];
        
        $newTransaction = $transactionHandler->create($testData);
        
        if ($newTransaction && isset($newTransaction['reference'])) {
            echo "✅ Transaction créée avec référence: " . $newTransaction['reference'] . "\n";
            
            // Test 4: Récupérer la transaction créée pour vérifier
            echo "\n4️⃣ Test de récupération de la nouvelle transaction...\n";
            
            $retrievedTransaction = $transactionHandler->getById($newTransaction['id']);
            
            if ($retrievedTransaction && $retrievedTransaction['reference'] === $testData['reference']) {
                echo "✅ Référence récupérée correctement: " . $retrievedTransaction['reference'] . "\n";
            } else {
                echo "❌ Problème de récupération de la référence\n";
                echo "   Attendu: " . $testData['reference'] . "\n";
                echo "   Reçu: " . ($retrievedTransaction['reference'] ?? 'NULL') . "\n";
            }
            
            // Test 5: Modifier la référence
            echo "\n5️⃣ Test de modification de référence...\n";
            
            $newReference = 'TEST-MODIF-' . date('YmdHis');
            $updatedTransaction = $transactionHandler->update($newTransaction['id'], ['reference' => $newReference]);
            
            if ($updatedTransaction && $updatedTransaction['reference'] === $newReference) {
                echo "✅ Référence modifiée avec succès: " . $updatedTransaction['reference'] . "\n";
            } else {
                echo "❌ Échec de modification de la référence\n";
            }
            
            // Nettoyer
            echo "\n🧹 Nettoyage...\n";
            $transactionHandler->delete($newTransaction['id']);
            echo "✅ Transaction de test supprimée\n";
            
        } else {
            echo "❌ Échec de création de transaction avec référence\n";
        }
    }
    
    // Test 6: Recherche par référence
    echo "\n6️⃣ Test de recherche par référence...\n";
    
    $searchResults = $transactionHandler->getAll(['search' => 'TEST', 'limit' => 5]);
    echo "✅ Recherche par référence effectuée (" . count($searchResults) . " résultats)\n";
    
    echo "\n🎉 Tous les tests sont terminés !\n";
    echo "Le champ référence devrait maintenant fonctionner correctement dans l'interface.\n\n";
    
} catch (Exception $e) {
    echo "❌ Erreur lors du test: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}
?>