-- Script de mise à jour de la base de données
-- Date: 2025-10-21
-- Objectif: Ajouter le support des documents aux transactions

-- ========================================
-- ÉTAPE 1: Création de la table des documents
-- ========================================

-- Créer la table pour stocker les documents
CREATE TABLE IF NOT EXISTS transaction_documents (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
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
    
    -- Clé étrangère vers la table transactions
    CONSTRAINT fk_transaction 
        FOREIGN KEY (transaction_id) 
        REFERENCES transactions(id) 
        ON DELETE CASCADE,
    
    -- Index pour améliorer les performances de recherche
    CONSTRAINT unique_transaction_filename 
        UNIQUE(transaction_id, filename)
);

-- Créer un index sur transaction_id pour améliorer les jointures
CREATE INDEX IF NOT EXISTS idx_transaction_documents_transaction_id 
    ON transaction_documents(transaction_id);

-- Créer un index sur upload_date pour les requêtes chronologiques
CREATE INDEX IF NOT EXISTS idx_transaction_documents_upload_date 
    ON transaction_documents(upload_date DESC);

-- Créer un index sur category pour filtrer par catégorie
CREATE INDEX IF NOT EXISTS idx_transaction_documents_category 
    ON transaction_documents(category);

-- ========================================
-- ÉTAPE 2: Fonction et trigger de mise à jour
-- ========================================

-- Fonction de mise à jour automatique du timestamp
CREATE OR REPLACE FUNCTION update_transaction_documents_updated_at()
RETURNS TRIGGER AS $$
BEGIN
    NEW.updated_at = CURRENT_TIMESTAMP;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

-- Créer le trigger pour mettre à jour automatiquement updated_at
DROP TRIGGER IF EXISTS trigger_update_transaction_documents_updated_at ON transaction_documents;
CREATE TRIGGER trigger_update_transaction_documents_updated_at
    BEFORE UPDATE ON transaction_documents
    FOR EACH ROW
    EXECUTE FUNCTION update_transaction_documents_updated_at();

-- ========================================
-- ÉTAPE 3: Ajout de commentaires
-- ========================================

-- Commentaires pour la documentation
COMMENT ON TABLE transaction_documents IS 'Table pour stocker les documents attachés aux transactions';
COMMENT ON COLUMN transaction_documents.id IS 'Identifiant unique du document';
COMMENT ON COLUMN transaction_documents.transaction_id IS 'Référence vers la transaction';
COMMENT ON COLUMN transaction_documents.filename IS 'Nom du fichier stocké sur le serveur';
COMMENT ON COLUMN transaction_documents.original_name IS 'Nom original du fichier uploadé';
COMMENT ON COLUMN transaction_documents.display_name IS 'Nom personnalisé pour affichage';
COMMENT ON COLUMN transaction_documents.file_path IS 'Chemin complet vers le fichier sur le serveur';
COMMENT ON COLUMN transaction_documents.file_size IS 'Taille du fichier en octets';
COMMENT ON COLUMN transaction_documents.mime_type IS 'Type MIME du fichier';
COMMENT ON COLUMN transaction_documents.category IS 'Catégorie du document (facture, reçu, etc.)';
COMMENT ON COLUMN transaction_documents.is_required IS 'Indique si le document est obligatoire';
COMMENT ON COLUMN transaction_documents.upload_date IS 'Date d\'upload du document';

-- ========================================
-- ÉTAPE 4: Vérifications
-- ========================================

-- Vérifier que la table a été créée
DO $$
BEGIN
    IF EXISTS (SELECT 1 FROM information_schema.tables WHERE table_name = 'transaction_documents') THEN
        RAISE NOTICE '✅ Table transaction_documents créée avec succès !';
    ELSE
        RAISE EXCEPTION '❌ Échec de la création de la table transaction_documents';
    END IF;
END $$;

-- Vérifier les index
DO $$
BEGIN
    IF EXISTS (SELECT 1 FROM pg_indexes WHERE indexname = 'idx_transaction_documents_transaction_id') THEN
        RAISE NOTICE '✅ Index transaction_id créé avec succès !';
    END IF;
    
    IF EXISTS (SELECT 1 FROM pg_indexes WHERE indexname = 'idx_transaction_documents_upload_date') THEN
        RAISE NOTICE '✅ Index upload_date créé avec succès !';
    END IF;
    
    IF EXISTS (SELECT 1 FROM pg_indexes WHERE indexname = 'idx_transaction_documents_category') THEN
        RAISE NOTICE '✅ Index category créé avec succès !';
    END IF;
END $$;

-- Afficher un résumé
SELECT '✅ Base de données mise à jour avec succès !' AS status;
SELECT 'Vous pouvez maintenant attacher des documents aux transactions.' AS message;
