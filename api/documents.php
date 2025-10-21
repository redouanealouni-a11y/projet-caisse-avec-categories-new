<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/TransactionDocument.php';

if (php_sapi_name() !== 'cli') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: ' . ALLOWED_ORIGIN);
    header('Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
}

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

try {
    $documentHandler = new TransactionDocument();
    $method = $_SERVER['REQUEST_METHOD'];
    
    // GET /api/documents.php?transaction_id={id} - Récupérer les documents d'une transaction
    if ($method === 'GET' && !empty($_GET['transaction_id'])) {
        $transactionId = $_GET['transaction_id'];
        $documents = $documentHandler->getByTransactionId($transactionId);
        jsonResponse(['success' => true, 'data' => $documents]);
    }
    
    // GET /api/documents.php?download={id} - Télécharger un document
    elseif ($method === 'GET' && !empty($_GET['download'])) {
        $documentId = $_GET['download'];
        $documentHandler->download($documentId);
        // La méthode download() gère la sortie et fait exit
    }
    
    // POST /api/documents.php - Upload d'un ou plusieurs documents
    elseif ($method === 'POST') {
        $transactionId = $_POST['transaction_id'] ?? null;
        
        if (!$transactionId) {
            handleError('ID de transaction requis', 400);
        }
        
        if (empty($_FILES['files'])) {
            handleError('Aucun fichier fourni', 400);
        }
        
        $uploadedDocuments = [];
        $errors = [];
        
        // Gérer les uploads multiples
        $files = $_FILES['files'];
        $metadata = json_decode($_POST['metadata'] ?? '[]', true);
        
        // Normaliser la structure des fichiers pour gérer upload simple ou multiple
        if (is_array($files['name'])) {
            // Upload multiple
            $fileCount = count($files['name']);
            for ($i = 0; $i < $fileCount; $i++) {
                $file = [
                    'name' => $files['name'][$i],
                    'type' => $files['type'][$i],
                    'tmp_name' => $files['tmp_name'][$i],
                    'error' => $files['error'][$i],
                    'size' => $files['size'][$i]
                ];
                
                if ($file['error'] === UPLOAD_ERR_OK) {
                    try {
                        $fileMeta = $metadata[$i] ?? [];
                        $document = $documentHandler->uploadFile($file, $transactionId, $fileMeta);
                        $uploadedDocuments[] = $document;
                    } catch (Exception $e) {
                        $errors[] = "Erreur pour {$file['name']}: " . $e->getMessage();
                    }
                } else {
                    $errors[] = "Erreur d'upload pour {$file['name']}";
                }
            }
        } else {
            // Upload simple
            if ($files['error'] === UPLOAD_ERR_OK) {
                try {
                    $fileMeta = $metadata[0] ?? [];
                    $document = $documentHandler->uploadFile($files, $transactionId, $fileMeta);
                    $uploadedDocuments[] = $document;
                } catch (Exception $e) {
                    $errors[] = "Erreur: " . $e->getMessage();
                }
            } else {
                $errors[] = "Erreur d'upload";
            }
        }
        
        if (!empty($uploadedDocuments)) {
            jsonResponse([
                'success' => true,
                'message' => count($uploadedDocuments) . " document(s) uploadé(s) avec succès",
                'data' => $uploadedDocuments,
                'errors' => $errors
            ], 201);
        } else {
            handleError('Aucun document n\'a pu être uploadé: ' . implode(', ', $errors), 500);
        }
    }
    
    // DELETE /api/documents.php?id={id} - Supprimer un document
    elseif ($method === 'DELETE' && !empty($_GET['id'])) {
        $documentId = $_GET['id'];
        $documentHandler->delete($documentId);
        jsonResponse(['success' => true, 'message' => 'Document supprimé avec succès']);
    }
    
    // DELETE /api/documents.php?transaction_id={id} - Supprimer tous les documents d'une transaction
    elseif ($method === 'DELETE' && !empty($_GET['transaction_id'])) {
        $transactionId = $_GET['transaction_id'];
        $documentHandler->deleteByTransactionId($transactionId);
        jsonResponse(['success' => true, 'message' => 'Tous les documents ont été supprimés']);
    }
    
    else {
        handleError('Endpoint non trouvé', 404);
    }
    
} catch (Exception $e) {
    error_log("Erreur API documents: " . $e->getMessage());
    handleError($e->getMessage(), 500);
}
