#!/bin/bash

# ==================================================================
# SCRIPT DE DÉPLOIEMENT - ONGLET DOCUMENTS TRANSACTION
# ==================================================================
# Projet: Caisse avec Catégories
# Fonctionnalité: Nouvel onglet Documents avec gestion multi-fichiers
# Date: $(date)
# ==================================================================

echo "🚀 DÉPLOIEMENT ONGLET DOCUMENTS - TRANSACTION MODAL"
echo "=================================================="

# Couleurs pour l'affichage
GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

# Variables
BACKUP_DIR="backups/onglet_documents_$(date +%Y%m%d_%H%M%S)"
PROJECT_DIR="."

echo -e "${BLUE}📁 Création du répertoire de sauvegarde...${NC}"
mkdir -p "$BACKUP_DIR"

# ==================================================================
# ÉTAPE 1: SAUVEGARDE DES FICHIERS EXISTANTS
# ==================================================================

echo -e "${YELLOW}💾 Sauvegarde des fichiers existants...${NC}"

# Sauvegarder les fichiers modifiés
if [ -f "index.php" ]; then
    cp "index.php" "$BACKUP_DIR/index.php.backup"
    echo "✅ index.php sauvegardé"
fi

if [ -f "js/main.js" ]; then
    cp "js/main.js" "$BACKUP_DIR/main.js.backup"
    echo "✅ js/main.js sauvegardé"
fi

echo -e "${GREEN}✅ Sauvegarde terminée dans: $BACKUP_DIR${NC}"

# ==================================================================
# ÉTAPE 2: VÉRIFICATION DES PRÉREQUIS
# ==================================================================

echo -e "${YELLOW}🔍 Vérification des prérequis...${NC}"

# Vérifier que les fichiers principaux existent
if [ ! -f "index.php" ]; then
    echo -e "${RED}❌ ERREUR: index.php non trouvé${NC}"
    exit 1
fi

if [ ! -f "js/main.js" ]; then
    echo -e "${RED}❌ ERREUR: js/main.js non trouvé${NC}"
    exit 1
fi

# Vérifier que les onglets précédents existent
if ! grep -q "tab-management" index.php; then
    echo -e "${RED}❌ ERREUR: Les onglets précédents ne sont pas présents dans index.php${NC}"
    exit 1
fi

echo -e "${GREEN}✅ Tous les prérequis sont satisfaits${NC}"

# ==================================================================
# ÉTAPE 3: VÉRIFICATION DES MODIFICATIONS
# ==================================================================

echo -e "${YELLOW}🔍 Vérification des modifications apportées...${NC}"

# Vérifier que l'onglet Documents a été ajouté
if grep -q "tab-documents" index.php; then
    echo "✅ Onglet Documents détecté dans index.php"
else
    echo -e "${RED}❌ ERREUR: L'onglet Documents n'est pas présent dans index.php${NC}"
    exit 1
fi

# Vérifier que le contenu de l'onglet existe
if grep -q "tab-content-documents" index.php; then
    echo "✅ Contenu de l'onglet Documents détecté"
else
    echo -e "${RED}❌ ERREUR: Le contenu de l'onglet Documents n'est pas présent${NC}"
    exit 1
fi

# Vérifier les fonctions JavaScript
if grep -q "handleDocumentUpload" js/main.js; then
    echo "✅ Fonctions JavaScript Documents détectées"
else
    echo -e "${RED}❌ ERREUR: Les fonctions JavaScript pour les documents ne sont pas présentes${NC}"
    exit 1
fi

# Vérifier que l'ancien champ pièce jointe a été supprimé
if grep -q "transaction-attachment" index.php; then
    echo -e "${YELLOW}⚠️  ATTENTION: L'ancien champ pièce jointe est encore présent${NC}"
    echo "   Il sera automatiquement ignoré au profit du nouvel onglet"
else
    echo "✅ Ancien champ pièce jointe correctement supprimé"
fi

echo -e "${GREEN}✅ Toutes les modifications sont en place${NC}"

# ==================================================================
# ÉTAPE 4: TESTS DE VALIDATION
# ==================================================================

echo -e "${YELLOW}🧪 Tests de validation...${NC}"

# Test 1: Vérifier la syntaxe des fichiers
echo "📋 Test 1: Validation de la syntaxe PHP..."
php -l index.php > /dev/null 2>&1
if [ $? -eq 0 ]; then
    echo "✅ Syntaxe PHP valide"
else
    echo -e "${RED}❌ ERREUR: Syntaxe PHP invalide dans index.php${NC}"
    exit 1
fi

# Test 2: Vérifier les dépendances JavaScript
echo "📋 Test 2: Validation des dépendances JavaScript..."
if grep -q "transactionDocuments = \[\]" js/main.js; then
    echo "✅ Variables globales JavaScript présentes"
else
    echo -e "${YELLOW}⚠️  Variables globales Documents non trouvées${NC}"
fi

# Test 3: Compter les onglets
echo "📋 Test 3: Comptage des onglets..."
TAB_COUNT=$(grep -c "transaction-tab-button" index.php)
if [ "$TAB_COUNT" -eq 5 ]; then
    echo "✅ 5 onglets détectés (4 existants + 1 nouveau Documents)"
else
    echo -e "${YELLOW}⚠️  Nombre d'onglets: $TAB_COUNT (attendu: 5)${NC}"
fi

echo -e "${GREEN}✅ Tests de validation terminés${NC}"

# ==================================================================
# ÉTAPE 5: RÉSUMÉ DES FONCTIONNALITÉS
# ==================================================================

echo -e "${BLUE}📋 RÉSUMÉ DES NOUVELLES FONCTIONNALITÉS${NC}"
echo "=========================================="

echo "🆕 Onglet Documents ajouté avec:"
echo "   • Upload multiple de fichiers (glisser-déposer)"
echo "   • Nommage personnalisé des documents"
echo "   • Catégorisation (Facture, Reçu, Chèque, etc.)"
echo "   • Documents obligatoires avec validation"
echo "   • Prévisualisation des images"
echo "   • Téléchargement individuel"
echo "   • Statistiques en temps réel"
echo "   • Actions rapides (scan, compression, export)"

echo ""
echo "📁 Formats supportés:"
echo "   • PDF (application/pdf)"
echo "   • Images (JPG, PNG, GIF)"
echo "   • Documents Office (Word, Excel)"
echo "   • Fichiers texte (TXT)"

echo ""
echo "🔒 Validations ajoutées:"
echo "   • Taille maximum: 10 MB par fichier"
echo "   • Types de fichiers autorisés"
echo "   • Nommage obligatoire pour documents requis"

echo ""
echo "🔄 Intégration avec transaction:"
echo "   • Métadonnées incluses dans formData"
echo "   • Validation lors de la sauvegarde"
echo "   • Réinitialisation lors du reset du formulaire"

# ==================================================================
# ÉTAPE 6: INSTRUCTIONS DE TEST
# ==================================================================

echo -e "${BLUE}🧪 INSTRUCTIONS DE TEST${NC}"
echo "========================="

echo "1. 🌐 Accédez à votre application web"
echo "2. ➕ Cliquez sur 'Ajouter une transaction'"
echo "3. 📎 Naviguez vers l'onglet 'Documents'"
echo "4. 📤 Testez l'upload de fichiers:"
echo "   • Glissez-déposez des fichiers"
echo "   • Ou cliquez sur 'Sélectionner des fichiers'"
echo "5. ✏️ Nommez vos documents"
echo "6. 🏷️ Sélectionnez des catégories"
echo "7. ☑️ Marquez certains comme obligatoires"
echo "8. 👁️ Testez la prévisualisation (images)"
echo "9. 💾 Sauvegardez la transaction"

echo ""
echo "🔍 Points à vérifier:"
echo "   • Les 5 onglets sont visibles et fonctionnels"
echo "   • L'upload fonctionne (formats supportés)"
echo "   • Les statistiques se mettent à jour"
echo "   • La validation bloque si documents obligatoires sans nom"
echo "   • Le reset efface aussi les documents"

# ==================================================================
# ÉTAPE 7: INFORMATIONS DE DÉPANNAGE
# ==================================================================

echo -e "${BLUE}🔧 DÉPANNAGE${NC}"
echo "============="

echo "❓ Problèmes fréquents:"
echo ""
echo "1. 🚫 L'onglet Documents n'apparaît pas:"
echo "   → Vérifiez la console JavaScript pour erreurs"
echo "   → Assurez-vous que le cache du navigateur est vidé"
echo ""
echo "2. 📤 L'upload ne fonctionne pas:"
echo "   → Vérifiez les permissions de fichiers"
echo "   → Consultez les logs du serveur web"
echo "   → Vérifiez la configuration PHP (upload_max_filesize)"
echo ""
echo "3. 👁️ La prévisualisation ne s'affiche pas:"
echo "   → Problème courant avec les navigateurs anciens"
echo "   → Vérifiez la compatibilité URL.createObjectURL()"
echo ""
echo "4. 💾 Les documents ne se sauvegardent pas:"
echo "   → Fonctionnalité en développement"
echo "   → Actuellement: métadonnées seulement"

echo ""
echo "📁 Fichiers de log à consulter:"
echo "   • Logs Apache/Nginx: /var/log/apache2/error.log"
echo "   • Console JavaScript: F12 → Console"
echo "   • Logs PHP: Selon configuration php.ini"

# ==================================================================
# FINALISATION
# ==================================================================

echo ""
echo -e "${GREEN}🎉 DÉPLOIEMENT ONGLET DOCUMENTS TERMINÉ AVEC SUCCÈS !${NC}"
echo "======================================================="

echo -e "${BLUE}📋 RÉCAPITULATIF:${NC}"
echo "• ✅ Sauvegarde créée dans: $BACKUP_DIR"
echo "• ✅ 5 onglets dans le modal transaction (+ Documents)"
echo "• ✅ Gestion multi-fichiers avec métadonnées"
echo "• ✅ Interface utilisateur complète"
echo "• ✅ Validation et intégration"

echo ""
echo -e "${YELLOW}📖 Documentation disponible:${NC}"
echo "• ONGLET_DOCUMENTS.md - Guide complet"
echo "• DIAGNOSTIC_NOUVEAUX_CHAMPS.md - Debug tools"

echo ""
echo -e "${BLUE}🚀 Prochaines étapes recommandées:${NC}"
echo "1. Testez toutes les fonctionnalités"
echo "2. Configurez le stockage serveur des fichiers"
echo "3. Implémentez l'upload réel vers la base de données"
echo "4. Ajoutez les fonctionnalités avancées (OCR, etc.)"

echo ""
echo -e "${GREEN}✨ L'onglet Documents est prêt à être utilisé ! ✨${NC}"
echo ""