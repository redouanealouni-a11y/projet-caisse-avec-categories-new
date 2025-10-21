-- Script de correction : Ajout du champ référence à la table transactions
-- Date: 2025-10-20

-- Ajout de la colonne reference à la table transactions
ALTER TABLE transactions ADD COLUMN IF NOT EXISTS reference VARCHAR(100);

-- Ajouter un index pour optimiser les recherches par référence
CREATE INDEX IF NOT EXISTS idx_transactions_reference ON transactions(reference);

-- Optionnel : Ajouter une contrainte pour éviter les doublons si nécessaire
-- ALTER TABLE transactions ADD CONSTRAINT unique_reference UNIQUE (reference) WHERE reference IS NOT NULL;

-- Vérification de la structure
\d transactions;

COMMENT ON COLUMN transactions.reference IS 'Référence externe de la transaction (numéro de facture, reçu, etc.)';