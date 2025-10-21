<?php

require_once __DIR__ . '/config/database.php';

header('Content-Type: text/html; charset=utf-8');

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Test Insertion Directe</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .result { margin: 15px 0; padding: 15px; border-radius: 5px; }
        .success { background-color: #d4edda; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; border: 1px solid #f5c6cb; }
        pre { background: #f8f9fa; padding: 10px; border-radius: 3px; }
    </style>
</head>
<body>
    <h1>🧪 Test d'Insertion SQL Directe</h1>

    <?php

    try {
        $db = Database::getInstance();

        // Récupérer un compte pour le test
        $account = $db->fetchOne("SELECT id FROM comptes WHERE is_active = true LIMIT 1");
        
        if (!$account) {
            echo '<div class="result error">❌ Aucun compte actif trouvé</div>';
            exit;
        }

        echo '<div class="result success">✅ Compte trouvé: ' . $account['id'] . '</div>';

        // Test 1: Insertion SQL directe avec tous les nouveaux champs
        echo '<h2>Test 1: Insertion SQL complète</h2>';
        
        $sql = "
            INSERT INTO transactions (
                id, type, description, amount, date, account_id, 
                balance_after, payment_method, seller, due_date, 
                commercial_notes, bank_status, value_date, banking_notes
            )
            VALUES (
                uuid_generate_v4(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
            )
            RETURNING id, payment_method, seller, bank_status, value_date, commercial_notes, banking_notes
        ";

        $params = [
            'depense',                              // type
            'Test SQL direct - ' . date('H:i:s'),   // description
            25.75,                                  // amount
            date('Y-m-d'),                          // date
            $account['id'],                         // account_id
            1000.00,                               // balance_after (pour le test)
            'carte',                               // payment_method
            'Vendeur Test Direct',                 // seller
            date('Y-m-d', strtotime('+15 days')), // due_date
            'Notes commerciales test',             // commercial_notes
            'valide',                              // bank_status
            date('Y-m-d'),                         // value_date
            'Notes bancaires test'                 // banking_notes
        ];

        echo '<div class="result">🔄 Exécution de la requête SQL...</div>';
        echo '<pre>SQL: ' . $sql . '</pre>';
        echo '<pre>Paramètres: ' . print_r($params, true) . '</pre>';

        $result = $db->fetchOne($sql, $params);

        if ($result) {
            echo '<div class="result success">✅ SUCCÈS: Transaction insérée!</div>';
            echo '<pre>Résultat: ' . print_r($result, true) . '</pre>';

            // Vérification avec une requête SELECT
            $verification = $db->fetchOne("
                SELECT payment_method, seller, bank_status, value_date, 
                       commercial_notes, banking_notes, due_date
                FROM transactions 
                WHERE id = ?
            ", [$result['id']]);

            echo '<h3>🔍 Vérification des données sauvegardées:</h3>';
            echo '<pre>' . print_r($verification, true) . '</pre>';

        } else {
            echo '<div class="result error">❌ Aucun résultat retourné</div>';
        }

    } catch (Exception $e) {
        echo '<div class="result error">❌ ERREUR: ' . htmlspecialchars($e->getMessage()) . '</div>';
        echo '<pre>Trace: ' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
    }

    ?>

    <h2>📋 Instructions</h2>
    <p>Si ce test fonctionne mais pas l'interface web, le problème vient de :</p>
    <ul>
        <li>La collecte des données JavaScript</li>
        <li>La transmission via l'API</li>
        <li>Le traitement dans la classe Transaction</li>
    </ul>

    <p>Si ce test échoue :</p>
    <ul>
        <li>Les colonnes n'existent pas dans la base de données</li>
        <li>Exécutez le script <code>add_missing_columns.sql</code></li>
    </ul>

</body>
</html>