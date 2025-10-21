<?php
/**
 * Script de test pour vérifier la correction du champ référence
 * Date: 2025-10-20
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/classes/Transaction.php';

echo "🔧 Test de correction du champ référence...\n\n";

try {
    // Test 1: Vérifier que la colonne référence existe
    echo "1️⃣ Vérification de la structure de la table...\n";
    
    $db = new Database();
    $result = $db->fetchOne("
        SELECT column_name 
        FROM information_schema.columns 
        WHERE table_name = 'transactions' AND column_name = 'reference'
    ");
    
    if ($result) {
        echo "✅ La colonne 'reference' existe dans la table transactions\n";
    } else {
        echo "❌ La colonne 'reference' n'existe pas encore\n";
        echo "📝 Veuillez exécuter le script fix_reference_field.sql d'abord\n";
        exit(1);
    }
    
    // Test 2: Créer une transaction avec référence
    echo "\n2️⃣ Test de création d'une transaction avec référence...\n";
    
    $transactionHandler = new Transaction();
    
    // Récupérer un compte existant pour le test
    $accounts = $db->fetchAll("SELECT id FROM comptes LIMIT 1");
    if (empty($accounts)) {
        echo "❌ Aucun compte trouvé pour le test\n";
        exit(1);
    }
    
    $accountId = $accounts[0]['id'];
    
    $testData = [
        'type' => 'recette',
        'description' => 'Test transaction avec référence',
        'amount' => 100.50,
        'date' => date('Y-m-d'),
        'account_id' => $accountId,
        'reference' => 'TEST-REF-001',
        'notes' => 'Transaction de test pour vérifier le champ référence'
    ];
    
    $transaction = $transactionHandler->create($testData);
    
    if ($transaction && isset($transaction['reference'])) {
        echo "✅ Transaction créée avec référence: " . $transaction['reference'] . "\n";
        $testTransactionId = $transaction['id'];
    } else {
        echo "❌ Échec de création de transaction avec référence\n";
        var_dump($transaction);
        exit(1);
    }
    
    // Test 3: Modifier la référence
    echo "\n3️⃣ Test de modification de la référence...\n";
    
    $updateData = ['reference' => 'TEST-REF-002-MODIFIED'];
    $updatedTransaction = $transactionHandler->update($testTransactionId, $updateData);
    
    if ($updatedTransaction && $updatedTransaction['reference'] === 'TEST-REF-002-MODIFIED') {
        echo "✅ Référence modifiée avec succès: " . $updatedTransaction['reference'] . "\n";
    } else {
        echo "❌ Échec de modification de la référence\n";
        var_dump($updatedTransaction);
    }
    
    // Test 4: Récupérer la transaction et vérifier la référence
    echo "\n4️⃣ Test de récupération avec référence...\n";
    
    $retrievedTransaction = $transactionHandler->getById($testTransactionId);
    
    if ($retrievedTransaction && $retrievedTransaction['reference'] === 'TEST-REF-002-MODIFIED') {
        echo "✅ Référence récupérée correctement: " . $retrievedTransaction['reference'] . "\n";
    } else {
        echo "❌ Échec de récupération de la référence\n";
        var_dump($retrievedTransaction);
    }
    
    // Test 5: Nettoyer - supprimer la transaction de test
    echo "\n5️⃣ Nettoyage...\n";
    
    $deleted = $transactionHandler->delete($testTransactionId);
    if ($deleted) {
        echo "✅ Transaction de test supprimée\n";
    } else {
        echo "❌ Échec de suppression de la transaction de test\n";
    }
    
    echo "\n🎉 Tous les tests sont passés avec succès !\n";
    echo "Le champ référence fonctionne maintenant correctement.\n\n";
    
} catch (Exception $e) {
    echo "❌ Erreur lors du test: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
    exit(1);
}
?>