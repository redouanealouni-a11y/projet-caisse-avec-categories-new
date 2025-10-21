<?php

require_once __DIR__ . '/../config/database.php';

/**
 * Classe pour gérer les documents des transactions
 */
class TransactionDocument {
    private $db;
    private $uploadDir;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        
        // Créer le dossier d'upload s'il n'existe pas
        $this->uploadDir = __DIR__ . '/../uploads/transaction_documents/';
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
    }
    
    /**
     * Sauvegarder un document
     */
    public function create($data) {
        try {
            $query = "INSERT INTO transaction_documents 
                      (id, transaction_id, filename, original_name, display_name, 
                       file_path, file_size, mime_type, category, is_required, upload_date) 
                      VALUES (:id, :transaction_id, :filename, :original_name, :display_name, 
                              :file_path, :file_size, :mime_type, :category, :is_required, NOW()) 
                      RETURNING *";
            
            $stmt = $this->db->prepare($query);
            
            $id = $this->generateUUID();
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':transaction_id', $data['transaction_id']);
            $stmt->bindParam(':filename', $data['filename']);
            $stmt->bindParam(':original_name', $data['original_name']);
            $stmt->bindParam(':display_name', $data['display_name']);
            $stmt->bindParam(':file_path', $data['file_path']);
            $stmt->bindParam(':file_size', $data['file_size'], PDO::PARAM_INT);
            $stmt->bindParam(':mime_type', $data['mime_type']);
            $stmt->bindParam(':category', $data['category']);
            $stmt->bindParam(':is_required', $data['is_required'], PDO::PARAM_BOOL);
            
            $stmt->execute();
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Erreur création document: " . $e->getMessage());
            throw new Exception("Erreur lors de la sauvegarde du document: " . $e->getMessage());
        }
    }
    
    /**
     * Récupérer tous les documents d'une transaction
     */
    public function getByTransactionId($transactionId) {
        try {
            $query = "SELECT * FROM transaction_documents 
                      WHERE transaction_id = :transaction_id 
                      ORDER BY upload_date DESC";
            
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':transaction_id', $transactionId);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Erreur récupération documents: " . $e->getMessage());
            throw new Exception("Erreur lors de la récupération des documents: " . $e->getMessage());
        }
    }
    
    /**
     * Récupérer un document par son ID
     */
    public function getById($id) {
        try {
            $query = "SELECT * FROM transaction_documents WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Erreur récupération document: " . $e->getMessage());
            throw new Exception("Erreur lors de la récupération du document");
        }
    }
    
    /**
     * Supprimer un document
     */
    public function delete($id) {
        try {
            // Récupérer les infos du document avant de le supprimer
            $document = $this->getById($id);
            
            if (!$document) {
                throw new Exception("Document non trouvé");
            }
            
            // Supprimer le fichier physique
            if (file_exists($document['file_path'])) {
                unlink($document['file_path']);
            }
            
            // Supprimer l'enregistrement de la base de données
            $query = "DELETE FROM transaction_documents WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            
            return true;
            
        } catch (PDOException $e) {
            error_log("Erreur suppression document: " . $e->getMessage());
            throw new Exception("Erreur lors de la suppression du document");
        }
    }
    
    /**
     * Supprimer tous les documents d'une transaction
     */
    public function deleteByTransactionId($transactionId) {
        try {
            // Récupérer tous les documents
            $documents = $this->getByTransactionId($transactionId);
            
            // Supprimer chaque document
            foreach ($documents as $document) {
                $this->delete($document['id']);
            }
            
            return true;
            
        } catch (Exception $e) {
            error_log("Erreur suppression documents transaction: " . $e->getMessage());
            throw new Exception("Erreur lors de la suppression des documents");
        }
    }
    
    /**
     * Upload d'un fichier
     */
    public function uploadFile($file, $transactionId, $metadata) {
        try {
            // Valider le fichier
            if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
                throw new Exception("Fichier invalide");
            }
            
            // Valider la taille (max 10MB)
            $maxSize = 10 * 1024 * 1024; // 10 MB
            if ($file['size'] > $maxSize) {
                throw new Exception("Le fichier est trop volumineux (max 10MB)");
            }
            
            // Générer un nom de fichier unique
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = $this->generateUUID() . '.' . $extension;
            $filePath = $this->uploadDir . $filename;
            
            // Déplacer le fichier uploadé
            if (!move_uploaded_file($file['tmp_name'], $filePath)) {
                throw new Exception("Erreur lors de l'upload du fichier");
            }
            
            // Sauvegarder en base de données
            $documentData = [
                'transaction_id' => $transactionId,
                'filename' => $filename,
                'original_name' => $file['name'],
                'display_name' => $metadata['name'] ?? $file['name'],
                'file_path' => $filePath,
                'file_size' => $file['size'],
                'mime_type' => $file['type'],
                'category' => $metadata['category'] ?? '',
                'is_required' => isset($metadata['required']) ? (bool)$metadata['required'] : false
            ];
            
            return $this->create($documentData);
            
        } catch (Exception $e) {
            error_log("Erreur upload fichier: " . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Télécharger un document
     */
    public function download($id) {
        try {
            $document = $this->getById($id);
            
            if (!$document) {
                throw new Exception("Document non trouvé");
            }
            
            if (!file_exists($document['file_path'])) {
                throw new Exception("Fichier physique non trouvé");
            }
            
            // Envoyer les headers pour le téléchargement
            header('Content-Type: ' . $document['mime_type']);
            header('Content-Disposition: attachment; filename="' . $document['display_name'] . '"');
            header('Content-Length: ' . $document['file_size']);
            header('Cache-Control: no-cache, must-revalidate');
            header('Expires: 0');
            
            // Envoyer le fichier
            readfile($document['file_path']);
            exit;
            
        } catch (Exception $e) {
            error_log("Erreur téléchargement document: " . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Générer un UUID v4
     */
    private function generateUUID() {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
    
    /**
     * Obtenir le chemin du dossier d'upload
     */
    public function getUploadDir() {
        return $this->uploadDir;
    }
    
    /**
     * Obtenir la taille totale des documents d'une transaction
     */
    public function getTotalSize($transactionId) {
        try {
            $query = "SELECT COALESCE(SUM(file_size), 0) as total_size 
                      FROM transaction_documents 
                      WHERE transaction_id = :transaction_id";
            
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':transaction_id', $transactionId);
            $stmt->execute();
            
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['total_size'];
            
        } catch (PDOException $e) {
            error_log("Erreur calcul taille: " . $e->getMessage());
            return 0;
        }
    }
}
