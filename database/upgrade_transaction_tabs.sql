-- Script de mise à jour pour ajouter les champs des onglets au modal transaction
-- Projet Caisse avec Catégories - Système d'onglets avancé
-- Date: 2025-10-20

-- Ajout des nouveaux champs pour les onglets d'informations
-- Onglet 1: Informations principales
ALTER TABLE transactions 
ADD COLUMN IF NOT EXISTS reference CHARACTER VARYING(100);

ALTER TABLE transactions 
ADD COLUMN IF NOT EXISTS payment_method CHARACTER VARYING(50) 
CHECK (payment_method IS NULL OR payment_method IN ('especes', 'cheque', 'virement', 'carte', 'paypal', 'autre'));

-- Onglet 2: Informations commerciales  
ALTER TABLE transactions 
ADD COLUMN IF NOT EXISTS seller CHARACTER VARYING(255);

ALTER TABLE transactions 
ADD COLUMN IF NOT EXISTS due_date DATE;

ALTER TABLE transactions 
ADD COLUMN IF NOT EXISTS commercial_notes TEXT;

-- Onglet 3: Informations bancaires
ALTER TABLE transactions 
ADD COLUMN IF NOT EXISTS bank_status CHARACTER VARYING(50) DEFAULT 'en_attente'
CHECK (bank_status IN ('en_attente', 'valide', 'rejete', 'annule', 'en_cours'));

ALTER TABLE transactions 
ADD COLUMN IF NOT EXISTS value_date DATE;

ALTER TABLE transactions 
ADD COLUMN IF NOT EXISTS banking_notes TEXT;

ALTER TABLE transactions 
ADD COLUMN IF NOT EXISTS attachment_path CHARACTER VARYING(500);

-- Ajout des index pour optimiser les requêtes
CREATE INDEX IF NOT EXISTS idx_transactions_reference ON transactions(reference);
CREATE INDEX IF NOT EXISTS idx_transactions_payment_method ON transactions(payment_method);
CREATE INDEX IF NOT EXISTS idx_transactions_bank_status ON transactions(bank_status);
CREATE INDEX IF NOT EXISTS idx_transactions_due_date ON transactions(due_date);
CREATE INDEX IF NOT EXISTS idx_transactions_value_date ON transactions(value_date);

-- Commentaires pour documentation
COMMENT ON COLUMN transactions.reference IS 'Référence du document (N° facture, N° chèque, etc.)';
COMMENT ON COLUMN transactions.payment_method IS 'Mode de paiement utilisé';
COMMENT ON COLUMN transactions.seller IS 'Vendeur ou responsable de la transaction';
COMMENT ON COLUMN transactions.due_date IS 'Date d''échéance si applicable';
COMMENT ON COLUMN transactions.commercial_notes IS 'Notes commerciales spécifiques';
COMMENT ON COLUMN transactions.bank_status IS 'État bancaire de la transaction';
COMMENT ON COLUMN transactions.value_date IS 'Date de valeur bancaire';
COMMENT ON COLUMN transactions.banking_notes IS 'Notes bancaires et de suivi';
COMMENT ON COLUMN transactions.attachment_path IS 'Chemin vers le fichier joint';

-- Message de confirmation
SELECT 'Mise à jour réussie: Tous les champs pour les onglets ont été ajoutés à la table transactions' as status;