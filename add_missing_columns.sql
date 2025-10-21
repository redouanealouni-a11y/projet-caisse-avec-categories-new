-- Script SQL final pour ajouter les colonnes manquantes à la table transactions
-- Version optimisée avec vérifications d'existence et gestion d'erreurs
-- Projet Caisse avec Catégories - Modal Transaction avec Onglets
-- Date: 2025-10-20

-- =============================================
-- SCRIPT D'AJOUT DES NOUVELLES COLONNES
-- =============================================

BEGIN;

-- Fonction temporaire pour vérifier l'existence d'une colonne
CREATE OR REPLACE FUNCTION column_exists(table_name TEXT, column_name TEXT) 
RETURNS BOOLEAN AS $$
BEGIN
    RETURN EXISTS (
        SELECT 1 
        FROM information_schema.columns 
        WHERE table_name = $1 AND column_name = $2
    );
END;
$$ LANGUAGE plpgsql;

-- =============================================
-- ONGLET 1: INFORMATIONS PRINCIPALES
-- =============================================

-- Mode de paiement
DO $$
BEGIN
    IF NOT column_exists('transactions', 'payment_method') THEN
        ALTER TABLE transactions 
        ADD COLUMN payment_method CHARACTER VARYING(50)
        CHECK (payment_method IS NULL OR payment_method IN ('especes', 'cheque', 'virement', 'carte', 'paypal', 'autre'));
        
        RAISE NOTICE '✅ Colonne payment_method ajoutée';
    ELSE
        RAISE NOTICE 'ℹ️  Colonne payment_method existe déjà';
    END IF;
END$$;

-- =============================================
-- ONGLET 2: INFORMATIONS COMMERCIALES
-- =============================================

-- Vendeur/Responsable
DO $$
BEGIN
    IF NOT column_exists('transactions', 'seller') THEN
        ALTER TABLE transactions 
        ADD COLUMN seller CHARACTER VARYING(255);
        
        RAISE NOTICE '✅ Colonne seller ajoutée';
    ELSE
        RAISE NOTICE 'ℹ️  Colonne seller existe déjà';
    END IF;
END$$;

-- Date d'échéance
DO $$
BEGIN
    IF NOT column_exists('transactions', 'due_date') THEN
        ALTER TABLE transactions 
        ADD COLUMN due_date DATE;
        
        RAISE NOTICE '✅ Colonne due_date ajoutée';
    ELSE
        RAISE NOTICE 'ℹ️  Colonne due_date existe déjà';
    END IF;
END$$;

-- Notes commerciales
DO $$
BEGIN
    IF NOT column_exists('transactions', 'commercial_notes') THEN
        ALTER TABLE transactions 
        ADD COLUMN commercial_notes TEXT;
        
        RAISE NOTICE '✅ Colonne commercial_notes ajoutée';
    ELSE
        RAISE NOTICE 'ℹ️  Colonne commercial_notes existe déjà';
    END IF;
END$$;

-- =============================================
-- ONGLET 3: INFORMATIONS BANCAIRES
-- =============================================

-- État bancaire
DO $$
BEGIN
    IF NOT column_exists('transactions', 'bank_status') THEN
        ALTER TABLE transactions 
        ADD COLUMN bank_status CHARACTER VARYING(50) DEFAULT 'en_attente'
        CHECK (bank_status IN ('en_attente', 'valide', 'rejete', 'annule', 'en_cours'));
        
        RAISE NOTICE '✅ Colonne bank_status ajoutée';
    ELSE
        RAISE NOTICE 'ℹ️  Colonne bank_status existe déjà';
    END IF;
END$$;

-- Date de valeur
DO $$
BEGIN
    IF NOT column_exists('transactions', 'value_date') THEN
        ALTER TABLE transactions 
        ADD COLUMN value_date DATE;
        
        RAISE NOTICE '✅ Colonne value_date ajoutée';
    ELSE
        RAISE NOTICE 'ℹ️  Colonne value_date existe déjà';
    END IF;
END$$;

-- Notes bancaires
DO $$
BEGIN
    IF NOT column_exists('transactions', 'banking_notes') THEN
        ALTER TABLE transactions 
        ADD COLUMN banking_notes TEXT;
        
        RAISE NOTICE '✅ Colonne banking_notes ajoutée';
    ELSE
        RAISE NOTICE 'ℹ️  Colonne banking_notes existe déjà';
    END IF;
END$$;

-- Chemin des pièces jointes
DO $$
BEGIN
    IF NOT column_exists('transactions', 'attachment_path') THEN
        ALTER TABLE transactions 
        ADD COLUMN attachment_path CHARACTER VARYING(500);
        
        RAISE NOTICE '✅ Colonne attachment_path ajoutée';
    ELSE
        RAISE NOTICE 'ℹ️  Colonne attachment_path existe déjà';
    END IF;
END$$;

-- =============================================
-- OPTIMISATION DES PERFORMANCES
-- =============================================

-- Index pour les champs recherchables
CREATE INDEX IF NOT EXISTS idx_transactions_reference ON transactions(reference);
CREATE INDEX IF NOT EXISTS idx_transactions_payment_method ON transactions(payment_method);
CREATE INDEX IF NOT EXISTS idx_transactions_bank_status ON transactions(bank_status);
CREATE INDEX IF NOT EXISTS idx_transactions_due_date ON transactions(due_date);
CREATE INDEX IF NOT EXISTS idx_transactions_value_date ON transactions(value_date);
CREATE INDEX IF NOT EXISTS idx_transactions_seller ON transactions(seller);

-- =============================================
-- DOCUMENTATION DES COLONNES
-- =============================================

-- Commentaires pour la documentation
COMMENT ON COLUMN transactions.payment_method IS 'Mode de paiement utilisé (especes, cheque, virement, carte, paypal, autre)';
COMMENT ON COLUMN transactions.seller IS 'Vendeur ou responsable de la transaction';
COMMENT ON COLUMN transactions.due_date IS 'Date d''échéance si applicable';
COMMENT ON COLUMN transactions.commercial_notes IS 'Notes commerciales spécifiques';
COMMENT ON COLUMN transactions.bank_status IS 'État bancaire de la transaction (en_attente, valide, rejete, annule, en_cours)';
COMMENT ON COLUMN transactions.value_date IS 'Date de valeur bancaire (comptabilisation effective)';
COMMENT ON COLUMN transactions.banking_notes IS 'Notes bancaires et de suivi';
COMMENT ON COLUMN transactions.attachment_path IS 'Chemin vers le fichier joint (PDF, images, documents)';

-- Nettoyage de la fonction temporaire
DROP FUNCTION column_exists(TEXT, TEXT);

-- Message de confirmation finale
SELECT '🎉 MISE À JOUR TERMINÉE: Toutes les colonnes pour les onglets ont été ajoutées avec succès à la table transactions !' as status;

COMMIT;

-- =============================================
-- VÉRIFICATION FINALE
-- =============================================

-- Afficher les nouvelles colonnes créées
SELECT column_name, data_type, is_nullable, column_default
FROM information_schema.columns 
WHERE table_name = 'transactions' 
AND column_name IN (
    'payment_method', 'seller', 'due_date', 'commercial_notes',
    'bank_status', 'value_date', 'banking_notes', 'attachment_path'
)
ORDER BY column_name;