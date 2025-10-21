#!/bin/bash

# Script d'automatisation pour la correction du champ référence
# Date: 2025-10-20

echo "🔧 Correction automatique du champ référence"
echo "============================================"
echo ""

# Vérifier que les fichiers existent
if [ ! -f "fix_reference_field.sql" ]; then
    echo "❌ Fichier fix_reference_field.sql introuvable"
    exit 1
fi

if [ ! -f "test_reference_fix.php" ]; then
    echo "❌ Fichier test_reference_fix.php introuvable"
    exit 1
fi

# Demander les informations de connexion PostgreSQL
read -p "🔑 Nom d'utilisateur PostgreSQL (défaut: caisse_user): " PG_USER
PG_USER=${PG_USER:-caisse_user}

read -p "🏗️ Nom de la base de données (défaut: caisse_regie): " PG_DB
PG_DB=${PG_DB:-caisse_regie}

read -p "🖥️ Hôte PostgreSQL (défaut: localhost): " PG_HOST
PG_HOST=${PG_HOST:-localhost}

echo ""
echo "📊 Configuration:"
echo "  - Utilisateur: $PG_USER"
echo "  - Base: $PG_DB"  
echo "  - Hôte: $PG_HOST"
echo ""

# Étape 1: Mise à jour de la base de données
echo "1️⃣ Mise à jour de la base de données..."
if psql -h "$PG_HOST" -U "$PG_USER" -d "$PG_DB" -f fix_reference_field.sql; then
    echo "✅ Base de données mise à jour avec succès"
else
    echo "❌ Échec de la mise à jour de la base de données"
    exit 1
fi

echo ""

# Étape 2: Test de fonctionnement
echo "2️⃣ Test de fonctionnement..."
if php test_reference_fix.php; then
    echo "✅ Tests passés avec succès"
else
    echo "❌ Échec des tests"
    echo "ℹ️ Vérifiez la configuration de la base de données dans config/database.php"
    exit 1
fi

echo ""
echo "🎉 Correction terminée avec succès !"
echo ""
echo "📋 Étapes suivantes:"
echo "  1. Redémarrer votre serveur web si nécessaire"
echo "  2. Tester le chargement du champ référence dans l'interface"
echo "  3. Créer une transaction avec référence pour valider"
echo ""
echo "📖 Consultez CORRECTION_REFERENCE_FIELD.md pour plus de détails"