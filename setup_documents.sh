#!/bin/bash

# Script de configuration pour le système de gestion des documents
# Auteur: MiniMax Agent
# Date: 2025-10-21

echo "📦 ====================================="
echo "📦 Configuration du système de documents"
echo "📦 ====================================="
echo ""

# Couleurs pour l'affichage
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Fonction pour afficher des messages
function info() {
    echo -e "${GREEN}✅ $1${NC}"
}

function warn() {
    echo -e "${YELLOW}⚠️  $1${NC}"
}

function error() {
    echo -e "${RED}❌ $1${NC}"
}

# Vérifier si nous sommes dans le bon répertoire
if [ ! -f "index.php" ]; then
    error "Ce script doit être exécuté depuis le répertoire racine du projet"
    exit 1
fi

info "Vérification de l'environnement..."

# Créer le dossier d'upload s'il n'existe pas
echo ""
echo "📁 Création du dossier d'upload..."

if [ ! -d "uploads" ]; then
    mkdir uploads
    info "Dossier 'uploads' créé"
else
    info "Dossier 'uploads' existe déjà"
fi

if [ ! -d "uploads/transaction_documents" ]; then
    mkdir uploads/transaction_documents
    info "Dossier 'uploads/transaction_documents' créé"
else
    info "Dossier 'uploads/transaction_documents' existe déjà"
fi

# Définir les permissions
echo ""
echo "🔐 Configuration des permissions..."

chmod 755 uploads
chmod 755 uploads/transaction_documents

info "Permissions définies (755)"

# Vérifier si PostgreSQL est installé
echo ""
echo "📡 Vérification de PostgreSQL..."

if command -v psql &> /dev/null; then
    info "PostgreSQL est installé"
    
    # Demander les informations de connexion
    echo ""
    echo "Pour créer la table des documents, nous avons besoin de vos informations de connexion PostgreSQL."
    echo ""
    read -p "Nom d'utilisateur PostgreSQL [postgres]: " PG_USER
    PG_USER=${PG_USER:-postgres}
    
    read -p "Nom de la base de données: " PG_DB
    
    if [ -z "$PG_DB" ]; then
        error "Le nom de la base de données est requis"
        exit 1
    fi
    
    echo ""
    echo "📢 Exécution du script SQL..."
    
    if [ -f "sql/update_database_documents.sql" ]; then
        if psql -U "$PG_USER" -d "$PG_DB" -f sql/update_database_documents.sql; then
            info "Table 'transaction_documents' créée avec succès !"
        else
            error "Erreur lors de la création de la table"
            warn "Vous pouvez exécuter manuellement le script: psql -U $PG_USER -d $PG_DB -f sql/update_database_documents.sql"
        fi
    else
        error "Fichier sql/update_database_documents.sql introuvable"
    fi
else
    warn "PostgreSQL n'est pas installé ou n'est pas dans le PATH"
    warn "Vous devrez exécuter manuellement le script SQL: sql/update_database_documents.sql"
fi

# Vérifier les fichiers requis
echo ""
echo "📄 Vérification des fichiers requis..."

FILES_OK=true

if [ -f "classes/TransactionDocument.php" ]; then
    info "classes/TransactionDocument.php - OK"
else
    error "classes/TransactionDocument.php - MANQUANT"
    FILES_OK=false
fi

if [ -f "api/documents.php" ]; then
    info "api/documents.php - OK"
else
    error "api/documents.php - MANQUANT"
    FILES_OK=false
fi

if [ -f "js/documents.js" ]; then
    info "js/documents.js - OK"
else
    error "js/documents.js - MANQUANT"
    FILES_OK=false
fi

if [ -f "sql/update_database_documents.sql" ]; then
    info "sql/update_database_documents.sql - OK"
else
    error "sql/update_database_documents.sql - MANQUANT"
    FILES_OK=false
fi

# Vérifier que documents.js est inclus dans index.php
echo ""
echo "🔍 Vérification de l'inclusion de documents.js..."

if grep -q "documents.js" index.php; then
    info "documents.js est inclus dans index.php"
else
    warn "documents.js n'est PAS inclus dans index.php"
    warn "Ajoutez cette ligne dans index.php (AVANT main.js):"
    echo "    <script src=\"js/documents.js\"></script>"
fi

# Résumé final
echo ""
echo "🎯 ====================================="
echo "🎯 Résumé de la configuration"
echo "🎯 ====================================="
echo ""

if [ "$FILES_OK" = true ]; then
    info "Tous les fichiers requis sont présents"
else
    error "Certains fichiers sont manquants"
fi

info "Dossiers d'upload créés et configurés"

echo ""
echo "📝 Prochaines étapes:"
echo "1. Vérifiez que la table a bien été créée dans PostgreSQL"
echo "2. Assurez-vous que documents.js est inclus dans index.php"
echo "3. Vérifiez les permissions du dossier uploads/"
echo "4. Testez l'upload d'un document sur une transaction"
echo ""
info "Configuration terminée !"
echo ""
info "Pour plus d'informations, consultez DOCUMENTATION_DOCUMENTS.md"
echo ""
