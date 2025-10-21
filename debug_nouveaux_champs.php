<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/classes/Transaction.php';

header('Content-Type: text/html; charset=utf-8');

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debug - Nouveaux Champs Transaction</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .test { margin: 20px 0; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
        .success { background-color: #d4edda; border-color: #c3e6cb; }
        .error { background-color: #f8d7da; border-color: #f5c6cb; }
        .info { background-color: #d1ecf1; border-color: #bee5eb; }
        pre { background: #f8f9fa; padding: 10px; border-radius: 3px; overflow-x: auto; }
        table { border-collapse: collapse; width: 100%; margin: 10px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>🔍 Diagnostic - Nouveaux Champs Transaction</h1>

    <?php

    try {
        $db = Database::getInstance();
        $transaction = new Transaction();

        echo '<div class="test info">';
        echo '<h2>✅ 1. Connexion Base de Données</h2>';
        echo '<p>Connexion réussie à la base de données PostgreSQL</p>';
        echo '</div>';

        // Test 1: Vérifier l'existence des colonnes
        echo '<div class="test">';
        echo '<h2>📋 2. Vérification des Colonnes dans la Table</h2>';
        
        $columns_query = "
            SELECT column_name, data_type, is_nullable, column_default
            FROM information_schema.columns 
            WHERE table_name = 'transactions' 
            AND column_name IN (
                'payment_method', 'seller', 'due_date', 'commercial_notes',
                'bank_status', 'value_date', 'banking_notes', 'attachment_path'
            )
            ORDER BY column_name
        ";
        
        $columns = $db->fetchAll($columns_query);
        
        if (empty($columns)) {
            echo '<div class="error"><strong>❌ PROBLÈME DÉTECTÉ:</strong> Aucune des nouvelles colonnes n\'existe dans la table transactions!</div>';
            echo '<p><strong>Solution:</strong> Vous devez exécuter le script SQL <code>add_missing_columns.sql</code></p>';
        } else {
            echo '<div class="success"><strong>✅ Colonnes trouvées:</strong></div>';
            echo '<table>';
            echo '<tr><th>Nom de la colonne</th><th>Type</th><th>Nullable</th><th>Défaut</th></tr>';
            foreach ($columns as $col) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars($col['column_name']) . '</td>';
                echo '<td>' . htmlspecialchars($col['data_type']) . '</td>';
                echo '<td>' . htmlspecialchars($col['is_nullable']) . '</td>';
                echo '<td>' . htmlspecialchars($col['column_default'] ?? 'NULL') . '</td>';
                echo '</tr>';
            }
            echo '</table>';
        }
        echo '</div>';

        // Test 2: Tester une insertion directe
        echo '<div class="test">';
        echo '<h2>🧪 3. Test d\'Insertion Manuelle</h2>';
        
        // Données de test
        $testData = [
            'type' => 'depense',
            'description' => 'Test nouveaux champs - ' . date('Y-m-d H:i:s'),
            'amount' => 10.50,
            'date' => date('Y-m-d'),
            'account_id' => null, // À définir
            'payment_method' => 'carte',
            'seller' => 'Test Vendeur',
            'due_date' => date('Y-m-d', strtotime('+30 days')),
            'commercial_notes' => 'Test notes commerciales',
            'bank_status' => 'en_attente',
            'value_date' => date('Y-m-d'),
            'banking_notes' => 'Test notes bancaires'
        ];

        // Récupérer un compte pour le test
        $account = $db->fetchOne("SELECT id FROM comptes WHERE is_active = true LIMIT 1");
        
        if (!$account) {
            echo '<div class="error"><strong>❌ Impossible de tester:</strong> Aucun compte actif trouvé dans la base de données</div>';
        } else {
            $testData['account_id'] = $account['id'];
            
            try {
                echo '<div class="info"><strong>🔄 Tentative d\'insertion avec les données suivantes:</strong></div>';
                echo '<pre>' . print_r($testData, true) . '</pre>';
                
                $newTransaction = $transaction->create($testData);
                
                echo '<div class="success"><strong>✅ SUCCÈS:</strong> Transaction créée avec succès!</div>';
                echo '<pre>' . print_r($newTransaction, true) . '</pre>';
                
                // Vérifier que les champs sont bien sauvegardés
                $savedTransaction = $transaction->getById($newTransaction['id']);
                echo '<div class="info"><strong>🔍 Données sauvegardées (vérification):</strong></div>';
                echo '<table>';
                echo '<tr><th>Champ</th><th>Valeur envoyée</th><th>Valeur sauvegardée</th><th>Status</th></tr>';
                
                $fieldsToCheck = [
                    'payment_method' => 'Mode de paiement',
                    'seller' => 'Vendeur',
                    'due_date' => 'Date échéance',
                    'commercial_notes' => 'Notes commerciales',
                    'bank_status' => 'État bancaire',
                    'value_date' => 'Date de valeur',
                    'banking_notes' => 'Notes bancaires'
                ];
                
                foreach ($fieldsToCheck as $field => $label) {
                    $sent = $testData[$field] ?? 'NULL';
                    $saved = $savedTransaction[$field] ?? 'NULL';
                    $status = ($sent == $saved) ? '✅' : '❌';
                    
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($label) . '</td>';
                    echo '<td>' . htmlspecialchars($sent) . '</td>';
                    echo '<td>' . htmlspecialchars($saved) . '</td>';
                    echo '<td>' . $status . '</td>';
                    echo '</tr>';
                }
                echo '</table>';
                
            } catch (Exception $e) {
                echo '<div class="error"><strong>❌ ERREUR lors de l\'insertion:</strong><br>';
                echo htmlspecialchars($e->getMessage()) . '</div>';
                echo '<p><strong>Trace:</strong></p>';
                echo '<pre>' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
            }
        }
        echo '</div>';

        // Test 3: Vérifier la structure de la table
        echo '<div class="test">';
        echo '<h2>📊 4. Structure Complète de la Table</h2>';
        
        $all_columns = $db->fetchAll("
            SELECT column_name, data_type, is_nullable, column_default
            FROM information_schema.columns 
            WHERE table_name = 'transactions' 
            ORDER BY ordinal_position
        ");
        
        echo '<table>';
        echo '<tr><th>Colonne</th><th>Type</th><th>Nullable</th><th>Défaut</th></tr>';
        foreach ($all_columns as $col) {
            $isNew = in_array($col['column_name'], [
                'payment_method', 'seller', 'due_date', 'commercial_notes',
                'bank_status', 'value_date', 'banking_notes', 'attachment_path'
            ]);
            $rowClass = $isNew ? ' style="background-color: #e7f3ff;"' : '';
            
            echo '<tr' . $rowClass . '>';
            echo '<td>' . htmlspecialchars($col['column_name']) . ($isNew ? ' 🆕' : '') . '</td>';
            echo '<td>' . htmlspecialchars($col['data_type']) . '</td>';
            echo '<td>' . htmlspecialchars($col['is_nullable']) . '</td>';
            echo '<td>' . htmlspecialchars($col['column_default'] ?? 'NULL') . '</td>';
            echo '</tr>';
        }
        echo '</table>';
        echo '</div>';

    } catch (Exception $e) {
        echo '<div class="test error">';
        echo '<h2>❌ Erreur de Connexion</h2>';
        echo '<p><strong>Message:</strong> ' . htmlspecialchars($e->getMessage()) . '</p>';
        echo '<p><strong>Vérifiez:</strong></p>';
        echo '<ul>';
        echo '<li>La configuration de la base de données dans <code>config/database.php</code></li>';
        echo '<li>Que PostgreSQL est démarré</li>';
        echo '<li>Que la base de données existe</li>';
        echo '</ul>';
        echo '</div>';
    }

    ?>

    <div class="test info">
        <h2>🛠️ Actions Recommandées</h2>
        <ol>
            <li>Si les colonnes n'existent pas, exécutez : <code>psql -d votre_db -f add_missing_columns.sql</code></li>
            <li>Si les colonnes existent mais les données ne se sauvegardent pas, vérifiez les logs d'erreur</li>
            <li>Testez l'insertion via l'interface web avec la console développeur ouverte</li>
            <li>Vérifiez que l'API reçoit bien toutes les données en ajoutant des logs</li>
        </ol>
    </div>

</body>
</html>