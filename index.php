<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de Caisse Régie - Version PHP/PostgreSQL</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <style>
        /* ========== VARIABLES CSS MODERNE ========== */
        :root {
            /* Palette de couleurs raffinée */
            --color-primary: #2563eb;
            --color-primary-dark: #1d4ed8;
            --color-primary-light: #dbeafe;
            --color-secondary: #10b981;
            --color-secondary-dark: #059669;
            --color-secondary-light: #d1fae5;
            --color-accent: #f59e0b;
            --color-accent-light: #fef3c7;
            --color-danger: #ef4444;
            --color-danger-light: #fecaca;
            --color-success: #22c55e;
            --color-warning: #f59e0b;
            --color-info: #3b82f6;
            
            /* Nuances de gris modernes */
            --color-gray-50: #f9fafb;
            --color-gray-100: #f3f4f6;
            --color-gray-200: #e5e7eb;
            --color-gray-300: #d1d5db;
            --color-gray-400: #9ca3af;
            --color-gray-500: #6b7280;
            --color-gray-600: #4b5563;
            --color-gray-700: #374151;
            --color-gray-800: #1f2937;
            --color-gray-900: #111827;
            
            /* Ombres modernes */
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            
            /* Transitions */
            --transition-fast: 0.15s ease-in-out;
            --transition-normal: 0.3s ease-in-out;
            --transition-slow: 0.5s ease-in-out;
            
            /* Border radius */
            --radius-sm: 0.375rem;
            --radius-md: 0.5rem;
            --radius-lg: 0.75rem;
            --radius-xl: 1rem;
        }

        /* ========== SIDEBAR AMÉLIORÉE ========== */
        .sidebar-active { 
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-dark) 100%);
            color: white;
            box-shadow: var(--shadow-md);
            transform: translateX(2px);
            border-right: 3px solid var(--color-accent);
        }
        
        .sidebar-item {
            position: relative;
            transition: all var(--transition-normal);
            border-radius: var(--radius-md);
            margin: 0.25rem 0.5rem;
        }
        
        .sidebar-item:hover {
            background: linear-gradient(135deg, var(--color-gray-700) 0%, var(--color-gray-600) 100%);
            transform: translateX(4px);
            box-shadow: var(--shadow-md);
        }
        
        .sidebar-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 0;
            background: var(--color-accent);
            transition: height var(--transition-normal);
            border-radius: 0 2px 2px 0;
        }
        
        .sidebar-item:hover::before,
        .sidebar-active::before {
            height: 60%;
        }

        /* ========== BOUTONS MODERNISÉS ========== */
        .btn-modern {
            position: relative;
            overflow: hidden;
            transition: all var(--transition-normal);
            border: none;
            border-radius: var(--radius-lg);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.025em;
            box-shadow: var(--shadow-md);
        }
        
        .btn-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left var(--transition-normal);
        }
        
        .btn-modern:hover::before {
            left: 100%;
        }
        
        .btn-modern:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-xl);
        }
        
        .btn-modern:active {
            transform: translateY(0);
            box-shadow: var(--shadow-md);
        }
        
        .btn-primary-modern {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-dark) 100%);
            color: white;
        }
        
        .btn-success-modern {
            background: linear-gradient(135deg, var(--color-secondary) 0%, var(--color-secondary-dark) 100%);
            color: white;
        }
        
        .btn-accent-modern {
            background: linear-gradient(135deg, var(--color-accent) 0%, #d97706 100%);
            color: white;
        }

        /* ========== TABLEAUX INTERACTIFS ========== */
        .table-modern {
            border-collapse: separate;
            border-spacing: 0;
            background: white;
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }
        
        .table-modern thead tr {
            background: linear-gradient(135deg, var(--color-gray-50) 0%, var(--color-gray-100) 100%);
        }
        
        .table-modern thead th {
            position: relative;
            padding: 1rem 1.5rem;
            font-weight: 700;
            color: var(--color-gray-700);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-size: 0.75rem;
            border-bottom: 2px solid var(--color-gray-200);
        }
        
        .table-modern tbody tr {
            transition: all var(--transition-fast);
            cursor: pointer;
        }
        
        .table-modern tbody tr:hover {
            background: linear-gradient(135deg, var(--color-gray-50) 0%, #f8fafc 100%);
            transform: scale(1.001);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .table-modern tbody td {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--color-gray-100);
            vertical-align: middle;
        }
        
        .table-modern tbody tr:last-child td {
            border-bottom: none;
        }
        
        /* Headers avec dégradés spécialisés */
        .table-clients thead tr {
            background: linear-gradient(135deg, var(--color-primary-light) 0%, #dbeafe 50%, #eff6ff 100%);
        }
        
        .table-fournisseurs thead tr {
            background: linear-gradient(135deg, var(--color-secondary-light) 0%, #d1fae5 50%, #ecfdf5 100%);
        }

        /* ========== CARTES DE MÉTRIQUES ÉLÉGANTES ========== */
        .metric-card {
            background: white;
            border-radius: var(--radius-xl);
            padding: 1.5rem;
            box-shadow: var(--shadow-lg);
            transition: all var(--transition-normal);
            border: 1px solid var(--color-gray-100);
            position: relative;
            overflow: hidden;
        }
        
        .metric-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--color-primary), var(--color-secondary), var(--color-accent));
        }
        
        .metric-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-xl);
            border-color: var(--color-primary);
        }
        
        .metric-card .metric-icon {
            width: 3rem;
            height: 3rem;
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, var(--color-primary-light), var(--color-primary));
            color: var(--color-primary-dark);
            box-shadow: var(--shadow-md);
        }
        
        .metric-card .metric-value {
            font-size: 2rem;
            font-weight: 800;
            color: var(--color-gray-900);
            line-height: 1;
            margin-bottom: 0.25rem;
        }
        
        .metric-card .metric-label {
            color: var(--color-gray-600);
            font-size: 0.875rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* ========== FILTRES MODERNISÉS ========== */
        .filter-container {
            background: white;
            border-radius: var(--radius-xl);
            padding: 1.5rem;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--color-gray-100);
            transition: all var(--transition-normal);
        }
        
        .filter-container:hover {
            box-shadow: var(--shadow-xl);
            border-color: var(--color-primary);
        }
        
        .filter-input {
            border: 2px solid var(--color-gray-200);
            border-radius: var(--radius-lg);
            padding: 0.75rem 1rem;
            transition: all var(--transition-normal);
            background: var(--color-gray-50);
        }
        
        .filter-input:focus {
            border-color: var(--color-primary);
            background: white;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            outline: none;
        }
        
        .filter-input:hover {
            border-color: var(--color-gray-300);
            background: white;
        }

        /* ========== MODALES ÉLÉGANTES ========== */
        .modal { 
            display: none; 
            position: fixed; 
            z-index: 1000; 
            left: 0; 
            top: 0; 
            width: 100%; 
            height: 100%; 
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(4px);
            animation: fadeIn var(--transition-normal);
        }
        
        .modal-content { 
            background: white;
            margin: 5% auto; 
            border-radius: var(--radius-xl); 
            width: 90%; 
            max-width: 600px; 
            box-shadow: var(--shadow-xl);
            animation: slideInDown var(--transition-normal);
            border: 1px solid var(--color-gray-200);
        }
        
        .modal-header { 
            padding: 1.5rem; 
            border-bottom: 2px solid var(--color-gray-100); 
            cursor: move;
            background: linear-gradient(135deg, var(--color-gray-50), white);
            border-radius: var(--radius-xl) var(--radius-xl) 0 0;
        }
        
        .modal-body { 
            padding: 1.5rem; 
        }

        /* ========== SYSTÈME D'ONGLETS POUR MODALES ========== */
        .transaction-tab-button {
            border-color: transparent;
            color: #6b7280;
            border-bottom-width: 2px;
            transition: all 0.2s ease;
        }
        
        .transaction-tab-button:hover {
            color: #374151;
            border-color: #e5e7eb;
        }
        
        .transaction-tab-button.active {
            color: #2563eb;
            border-color: #2563eb;
            background-color: rgba(37, 99, 235, 0.05);
        }
        
        .transaction-tab-content {
            animation: fadeIn 0.3s ease-in-out;
        }
        
        .transaction-tab-content.hidden {
            display: none;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ========== INDICATEURS DE STATUT ========== */
        .status-indicator {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        .status-success {
            background: var(--color-secondary-light);
            color: var(--color-secondary-dark);
        }
        
        .status-warning {
            background: var(--color-accent-light);
            color: #d97706;
        }
        
        .status-danger {
            background: var(--color-danger-light);
            color: var(--color-danger);
        }
        
        .status-info {
            background: var(--color-primary-light);
            color: var(--color-primary-dark);
        }

        /* ========== ANIMATIONS ========== */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideInDown {
            from { 
                opacity: 0;
                transform: translateY(-30px) scale(0.95);
            }
            to { 
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* ========== LOADING AMÉLIORÉ ========== */
        .loading {
            display: inline-block;
            width: 24px;
            height: 24px;
            border: 3px solid var(--color-gray-200);
            border-top: 3px solid var(--color-primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        .loading-text {
            animation: pulse 2s infinite;
        }

        /* ========== CHART CONTAINER ========== */
        .chart-container { 
            height: 400px;
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-md);
        }

        /* ========== RESPONSIVE PRINT ========== */
        @media print { 
            .no-print { display: none !important; } 
            body { margin: 0; padding: 0; }
            .print-full-width { width: 100% !important; margin: 0 !important; }
        }

        /* ========== ONGLETS TIERS MODERNISÉS ========== */
        .tiers-tab-content {
            min-height: 300px;
            border-radius: var(--radius-lg);
        }
        
        .tiers-tab {
            transition: all var(--transition-normal);
            border-radius: var(--radius-lg) var(--radius-lg) 0 0;
            position: relative;
            overflow: hidden;
        }
        
        .tiers-tab::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--color-primary);
            transform: scaleX(0);
            transition: transform var(--transition-normal);
        }
        
        .tiers-tab.active {
            border-color: var(--color-primary) !important;
            color: var(--color-primary) !important;
            background: linear-gradient(135deg, var(--color-primary-light), white);
            font-weight: 600;
        }
        
        .tiers-tab.active::before {
            transform: scaleX(1);
        }

        /* ========== SYSTÈME DE FILTRES AVANCÉS AVEC ICÔNES ========== */
        .advanced-filters-container {
            background: linear-gradient(135deg, white 0%, #f8fafc 100%);
            border-radius: var(--radius-xl);
            padding: 1.5rem;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--color-gray-100);
            margin-bottom: 1.5rem;
            transition: all var(--transition-normal);
        }

        .filters-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--color-gray-200);
        }

        .filters-header h5 {
            font-size: 1.125rem;
            font-weight: 700;
            color: var(--color-gray-800);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Zone de recherche globale améliorée */
        .global-search-container {
            position: relative;
            flex: 1;
            max-width: 400px;
        }

        .global-search-input {
            width: 100%;
            padding: 0.875rem 1rem 0.875rem 3rem;
            border: 2px solid var(--color-gray-200);
            border-radius: var(--radius-lg);
            background: white;
            font-size: 0.875rem;
            transition: all var(--transition-normal);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .global-search-input:focus {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1), 0 1px 3px rgba(0, 0, 0, 0.1);
            outline: none;
        }

        .global-search-input:hover:not(:focus) {
            border-color: var(--color-gray-300);
        }

        .global-search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--color-gray-400);
            font-size: 1rem;
            transition: color var(--transition-fast);
        }

        .global-search-input:focus + .global-search-icon {
            color: var(--color-primary);
        }

        /* Icônes de filtres cliquables */
        .filter-icons-container {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .filter-icon-btn {
            position: relative;
            width: 3rem;
            height: 3rem;
            border-radius: var(--radius-lg);
            border: 2px solid var(--color-gray-200);
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all var(--transition-normal);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .filter-icon-btn:hover {
            border-color: var(--color-primary);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15);
        }

        .filter-icon-btn.active {
            border-color: var(--color-primary);
            background: linear-gradient(135deg, var(--color-primary), var(--color-primary-dark));
            color: white;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .filter-icon-btn .badge {
            position: absolute;
            top: -0.5rem;
            right: -0.5rem;
            width: 1.25rem;
            height: 1.25rem;
            background: var(--color-accent);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.625rem;
            font-weight: 700;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        /* Panneaux de filtres déroulants */
        .filter-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            z-index: 50;
            min-width: 320px;
            background: white;
            border-radius: var(--radius-xl);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border: 1px solid var(--color-gray-200);
            padding: 1.5rem;
            margin-top: 0.5rem;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all var(--transition-normal);
        }

        .filter-dropdown.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .filter-dropdown::before {
            content: '';
            position: absolute;
            top: -8px;
            right: 2rem;
            width: 16px;
            height: 16px;
            background: white;
            border: 1px solid var(--color-gray-200);
            border-bottom: none;
            border-right: none;
            transform: rotate(45deg);
        }

        .filter-section {
            margin-bottom: 1.5rem;
        }

        .filter-section:last-child {
            margin-bottom: 0;
        }

        .filter-section h6 {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--color-gray-700);
            margin-bottom: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }

        .filter-group {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 0.5rem;
        }

        .filter-option {
            padding: 0.5rem 0.75rem;
            border: 1px solid var(--color-gray-200);
            border-radius: var(--radius-md);
            background: var(--color-gray-50);
            font-size: 0.8rem;
            cursor: pointer;
            transition: all var(--transition-fast);
            text-align: center;
        }

        .filter-option:hover {
            border-color: var(--color-primary);
            background: var(--color-primary-light);
        }

        .filter-option.selected {
            border-color: var(--color-primary);
            background: var(--color-primary);
            color: white;
        }

        /* Indicateur de filtres actifs */
        .active-filters-bar {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid var(--color-gray-200);
        }

        .active-filter-tag {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.375rem 0.75rem;
            background: var(--color-primary-light);
            color: var(--color-primary-dark);
            border-radius: var(--radius-md);
            font-size: 0.75rem;
            font-weight: 500;
            border: 1px solid var(--color-primary);
        }

        .active-filter-tag button {
            width: 1rem;
            height: 1rem;
            border-radius: 50%;
            background: var(--color-primary);
            color: white;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.625rem;
            transition: all var(--transition-fast);
        }

        .active-filter-tag button:hover {
            background: var(--color-primary-dark);
        }

        .clear-all-filters {
            padding: 0.375rem 0.75rem;
            background: var(--color-danger-light);
            color: var(--color-danger);
            border: 1px solid var(--color-danger);
            border-radius: var(--radius-md);
            font-size: 0.75rem;
            font-weight: 500;
            cursor: pointer;
            transition: all var(--transition-fast);
        }

        .clear-all-filters:hover {
            background: var(--color-danger);
            color: white;
        }

        /* Animations pour les microinteractions */
        @keyframes filterPulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .filter-icon-btn.pulse {
            animation: filterPulse 0.3s ease-in-out;
        }

        /* Responsive pour les filtres */
        @media (max-width: 768px) {
            .filters-header {
                flex-direction: column;
                gap: 1rem;
                align-items: stretch;
            }

            .global-search-container {
                max-width: none;
            }

            .filter-icons-container {
                justify-content: center;
            }

            .filter-dropdown {
                left: 0;
                right: 0;
                min-width: auto;
            }

            .filter-dropdown::before {
                left: 50%;
                right: auto;
                transform: translateX(-50%) rotate(45deg);
            }
        }

        /* ========== SYSTÈME D'ONGLETS BANQUE/CAISSE ========== */
        .section-tabs {
            display: flex;
            border-bottom: 2px solid var(--color-gray-200);
            margin-bottom: 1.5rem;
            background: white;
            border-radius: var(--radius-lg) var(--radius-lg) 0 0;
            overflow: hidden;
            box-shadow: var(--shadow-md);
        }
        
        .section-tab {
            flex: 1;
            padding: 1rem 1.5rem;
            background: linear-gradient(135deg, var(--color-gray-50), var(--color-gray-100));
            border: none;
            cursor: pointer;
            transition: all var(--transition-normal);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.025em;
            position: relative;
            overflow: hidden;
        }
        
        .section-tab::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--color-primary), var(--color-accent));
            transform: scaleX(0);
            transition: transform var(--transition-normal);
        }
        
        .section-tab:hover {
            background: linear-gradient(135deg, var(--color-gray-100), var(--color-gray-200));
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        
        .section-tab.active {
            background: linear-gradient(135deg, white, var(--color-gray-50));
            color: var(--color-primary);
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }
        
        .section-tab.active::before {
            transform: scaleX(1);
        }
        
        /* Onglets spécialisés pour Banque */
        .banque-tab.active {
            color: var(--color-info);
        }
        
        .banque-tab.active::before {
            background: linear-gradient(90deg, var(--color-info), var(--color-primary));
        }
        
        /* Onglets spécialisés pour Caisse */
        .caisse-tab.active {
            color: var(--color-accent);
        }
        
        .caisse-tab.active::before {
            background: linear-gradient(90deg, var(--color-accent), #d97706);
        }
        
        /* Contenu des onglets */
        .tab-content {
            display: none;
            animation: fadeIn var(--transition-normal);
        }
        
        .tab-content.active {
            display: block;
        }

        /* ========== MICRO-ANIMATIONS SPÉCIALES ========== */
        .hover-lift {
            transition: all var(--transition-normal);
        }
        
        .hover-lift:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }
        
        .hover-scale {
            transition: all var(--transition-fast);
        }
        
        .hover-scale:hover {
            transform: scale(1.02);
        }
        
        /* ========== BADGE MODERNE ========== */
        .badge-modern {
            display: inline-flex;
            align-items: center;
            padding: 0.375rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.025em;
            box-shadow: var(--shadow-sm);
        }

        /* ========== SCROLLBAR MODERNE ========== */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: var(--color-gray-100);
            border-radius: var(--radius-sm);
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--color-gray-400), var(--color-gray-500));
            border-radius: var(--radius-sm);
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, var(--color-gray-500), var(--color-gray-600));
        }

        /* ========== CORRECTION BOUTONS CAISSE ========== */
        /* Forcer la visibilité des boutons de caisse en mode modification */
        #caisse-validate-button {
            display: inline-block !important;
            visibility: visible !important;
            opacity: 1 !important;
            position: relative !important;
            z-index: 9999 !important;
            background-color: #f97316 !important;
            color: white !important;
            border: none !important;
            pointer-events: auto !important;
        }

        #caisse-modal-buttons {
            display: flex !important;
            justify-content: flex-end !important;
            gap: 0.5rem !important;
        }

        #caisse-modal-buttons button {
            display: inline-block !important;
            visibility: visible !important;
            opacity: 1 !important;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-gray-800 text-white flex-shrink-0 no-print">
            <div class="p-6 border-b border-gray-700">
                <h1 class="text-xl font-bold"><i class="fas fa-cash-register mr-2"></i>Caisse Régie</h1>
                <p class="text-xs text-gray-400 mt-1">Version PHP/PostgreSQL</p>
            </div>
            <nav class="mt-6">
                <a href="#" onclick="showSection('dashboard')" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700 hover:text-white sidebar-item sidebar-active">
                    <i class="fas fa-tachometer-alt mr-3"></i>Tableau de bord
                </a>
                <a href="#" onclick="showSection('transactions')" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700 hover:text-white sidebar-item">
                    <i class="fas fa-exchange-alt mr-3"></i>Transactions
                </a>
                <a href="#" onclick="showSection('clients')" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700 hover:text-white sidebar-item">
                    <i class="fas fa-user-friends mr-3"></i>Clients
                </a>
                <a href="#" onclick="showSection('fournisseurs')" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700 hover:text-white sidebar-item">
                    <i class="fas fa-truck mr-3"></i>Fournisseurs
                </a>
                <a href="#" onclick="showSection('banque')" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700 hover:text-white sidebar-item">
                    <i class="fas fa-university mr-3"></i>Banque
                </a>
                <a href="#" onclick="showSection('caisse')" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700 hover:text-white sidebar-item">
                    <i class="fas fa-cash-register mr-3"></i>Caisse
                </a>
                <a href="#" onclick="showSection('rapports')" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700 hover:text-white sidebar-item">
                    <i class="fas fa-chart-bar mr-3"></i>Rapports
                </a>
                <a href="#" onclick="showSection('parametres')" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700 hover:text-white sidebar-item">
                    <i class="fas fa-cog mr-3"></i>Paramètres
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Header -->
            <header class="bg-white shadow-sm p-4 flex justify-between items-center no-print">
                <h2 id="page-title" class="text-2xl font-semibold text-gray-800">Tableau de bord</h2>
                <div class="flex gap-2">
                    <div id="connection-status" class="px-3 py-1 rounded-full text-sm">
                        <i class="fas fa-circle mr-1"></i>
                        <span id="status-text">Connexion...</span>
                    </div>
                    <button onclick="refreshData()" class="btn-modern btn-primary-modern px-4 py-2">
                        <i class="fas fa-sync-alt mr-2"></i>Actualiser
                    </button>
                </div>
            </header>

            <!-- Content Area -->
            <main class="flex-1 p-6 overflow-auto print-full-width">
                <!-- Dashboard Section -->
                <div id="dashboard-section" class="section">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                        <div class="bg-white p-6 rounded-lg shadow">
                            <div class="flex items-center">
                                <div class="p-2 bg-blue-100 rounded-lg">
                                    <i class="fas fa-wallet text-blue-600 text-xl"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-600">Solde Total</p>
                                    <p id="total-balance" class="text-2xl font-semibold">
                                        <div class="loading"></div>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white p-6 rounded-lg shadow">
                            <div class="flex items-center">
                                <div class="p-2 bg-green-100 rounded-lg">
                                    <i class="fas fa-arrow-up text-green-600 text-xl"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-600">Total Recettes</p>
                                    <p id="total-recettes" class="text-2xl font-semibold text-green-600">
                                        <div class="loading"></div>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white p-6 rounded-lg shadow">
                            <div class="flex items-center">
                                <div class="p-2 bg-red-100 rounded-lg">
                                    <i class="fas fa-arrow-down text-red-600 text-xl"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-600">Total Dépenses</p>
                                    <p id="total-depenses" class="text-2xl font-semibold text-red-600">
                                        <div class="loading"></div>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white p-6 rounded-lg shadow">
                            <div class="flex items-center">
                                <div class="p-2 bg-yellow-100 rounded-lg">
                                    <i class="fas fa-list text-yellow-600 text-xl"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-600">Transactions</p>
                                    <p id="total-transactions" class="text-2xl font-semibold">
                                        <div class="loading"></div>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="bg-white p-6 rounded-lg shadow">
                            <h3 class="text-lg font-semibold mb-4">Répartition Recettes/Dépenses</h3>
                            <div class="chart-container">
                                <canvas id="repartitionChart"></canvas>
                            </div>
                        </div>
                        <div class="bg-white p-6 rounded-lg shadow">
                            <h3 class="text-lg font-semibold mb-4">Répartition par Compte</h3>
                            <div class="chart-container">
                                <canvas id="comptesChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow mt-6">
                        <h3 class="text-lg font-semibold mb-4">Dernières Transactions</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full table-auto">
                                <thead>
                                    <tr class="bg-gray-50">
                                        <th class="px-4 py-2 text-left">Date</th>
                                        <th class="px-4 py-2 text-left">Type</th>
                                        <th class="px-4 py-2 text-left">Description</th>
                                        <th class="px-4 py-2 text-left">Compte</th>
                                        <th class="px-4 py-2 text-left">Tiers</th>
                                        <th class="px-4 py-2 text-right">Montant</th>
                                    </tr>
                                </thead>
                                <tbody id="recent-transactions">
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <div class="loading mx-auto"></div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Transactions Section -->
                <div id="transactions-section" class="section" style="display: none;">
                    <div class="flex flex-wrap justify-between items-center mb-6 gap-2">
                        <h3 class="text-xl font-semibold">Gestion des Transactions</h3>
                        <div class="flex gap-2">
                            <button onclick="openTransactionModal()" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg no-print">
                                <i class="fas fa-plus mr-2"></i>Nouvelle Transaction
                            </button>
                            <button onclick="openTransferModal()" class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-lg no-print">
                                <i class="fas fa-exchange-alt mr-2"></i>Virement de fonds
                            </button>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow mb-6 no-print">
                        <h4 class="text-lg font-semibold mb-4">Filtres</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">
                            <input type="text" id="search-transactions" placeholder="Rechercher..." class="border rounded-lg px-3 py-2" oninput="debouncedApplyTransactionFilters()">
                            <select id="filter-type" class="border rounded-lg px-3 py-2" onchange="applyTransactionFilters()">
                                <option value="">Tous les types</option>
                                <option value="recette">Recettes</option>
                                <option value="depense">Dépenses</option>
                                <option value="virement_debit">Virements (débit)</option>
                                <option value="virement_credit">Virements (crédit)</option>
                            </select>
                            <select id="filter-account" class="border rounded-lg px-3 py-2" onchange="applyTransactionFilters()">
                                <option value="">Tous les comptes</option>
                            </select>
                            <select id="filter-tiers" class="border rounded-lg px-3 py-2" onchange="applyTransactionFilters()">
                                <option value="">Tous les tiers</option>
                            </select>
                            <select id="filter-category" class="border rounded-lg px-3 py-2" onchange="applyTransactionFilters()">
                                <option value="">Toutes les catégories</option>
                            </select>
                            <select id="filter-month" class="border rounded-lg px-3 py-2" onchange="applyTransactionFilters()">
                                <option value="">Tous les mois</option>
                                <option value="1">Janvier</option>
                                <option value="2">Février</option>
                                <option value="3">Mars</option>
                                <option value="4">Avril</option>
                                <option value="5">Mai</option>
                                <option value="6">Juin</option>
                                <option value="7">Juillet</option>
                                <option value="8">Août</option>
                                <option value="9">Septembre</option>
                                <option value="10">Octobre</option>
                                <option value="11">Novembre</option>
                                <option value="12">Décembre</option>
                            </select>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow">
                        <div class="overflow-x-auto">
                            <table class="min-w-full table-auto">
                                <thead>
                                    <tr class="bg-gray-50">
                                        <th class="px-4 py-3 text-left">Date</th>
                                        <th class="px-4 py-3 text-left">Type</th>
                                        <th class="px-4 py-3 text-left">Description</th>
                                        <th class="px-4 py-3 text-left">Compte</th>
                                        <th class="px-4 py-3 text-left">Tiers</th>
                                        <th class="px-4 py-3 text-left">Catégorie</th>
                                        <th class="px-4 py-3 text-right">Montant</th>
                                        <th class="px-4 py-3 text-right">Solde</th>
                                        <th class="px-4 py-3 text-center no-print">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="transactions-table">
                                    <tr>
                                        <td colspan="9" class="text-center py-4">
                                            <div class="loading mx-auto"></div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Autres sections similaires à l'original mais adaptées pour PHP... -->
                <!-- Section Clients -->
                <div id="clients-section" class="section" style="display: none;">
                    <!-- Filtres Clients -->
                    <div class="filter-container mb-6 no-print">
                        <h4 class="text-lg font-semibold mb-4">
                            <i class="fas fa-filter mr-2 text-blue-600"></i>Filtres Clients
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                            <input type="text" id="search-clients" placeholder="Rechercher clients (nom, code, contact, email, téléphone...)" 
                                   class="filter-input col-span-1 lg:col-span-2" 
                                   oninput="debouncedApplyClientsFilters()">
                            
                            <select id="filter-clients-solde" class="filter-input" onchange="applyClientsFilters()">
                                <option value="">Tous les soldes</option>
                                <option value="debiteur">Débiteurs (solde > 0)</option>
                                <option value="crediteur">Créditeurs (solde < 0)</option>
                                <option value="equilibre">Équilibrés (solde = 0)</option>
                            </select>
                            
                            <select id="filter-clients-periode" class="filter-input" onchange="applyClientsFilters()">
                                <option value="">Toutes les périodes</option>
                                <option value="recent">Récents (30 derniers jours)</option>
                                <option value="mois">Ce mois</option>
                                <option value="trimestre">Ce trimestre</option>
                                <option value="ancien">Plus anciens</option>
                            </select>
                            
                            <select id="filter-clients-statut" class="filter-input" onchange="applyClientsFilters()">
                                <option value="">Tous les statuts</option>
                                <option value="actif">Actifs</option>
                                <option value="inactif">Inactifs</option>
                            </select>
                        </div>
                        
                        <!-- Statistiques des filtres clients -->
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <div class="flex flex-wrap gap-4 text-sm text-gray-600">
                                <span id="clients-count-total" class="flex items-center">
                                    <i class="fas fa-user-friends mr-1 text-blue-600"></i>
                                    Total clients: <strong class="ml-1">0</strong>
                                </span>
                                <span id="clients-count-filtered" class="flex items-center">
                                    <i class="fas fa-filter mr-1 text-green-600"></i>
                                    Affichés: <strong class="ml-1">0</strong>
                                </span>
                                <span id="clients-solde-total" class="flex items-center">
                                    <i class="fas fa-euro-sign mr-1 text-purple-600"></i>
                                    Solde total: <strong class="ml-1">0,00 €</strong>
                                </span>
                                <button onclick="clearClientsFilters()" class="text-blue-600 hover:text-blue-800 ml-auto">
                                    <i class="fas fa-times mr-1"></i>Effacer les filtres
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Contenu Clients -->
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-800">
                            <i class="fas fa-user-friends mr-3 text-blue-600"></i>Gestion des Clients
                        </h3>
                        <button onclick="openTiersModal('client')" class="btn-modern btn-primary-modern px-6 py-3 no-print">
                            <i class="fas fa-plus mr-2"></i>Nouveau Client
                        </button>
                    </div>
                    <div class="hover-lift">
                        <div class="overflow-x-auto">
                            <table class="table-modern table-clients min-w-full">
                                <thead>
                                    <tr>
                                        <th class="text-left">Code</th>
                                        <th class="text-left">Raison Sociale</th>
                                        <th class="text-left">Contact</th>
                                        <th class="text-left">Téléphone</th>
                                        <th class="text-left">Email</th>
                                        <th class="text-right">Solde</th>
                                        <th class="text-center no-print">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="clients-table">
                                    <tr>
                                        <td colspan="7" class="text-center py-8">
                                            <div class="loading mx-auto"></div>
                                            <p class="text-gray-500 mt-3 loading-text">Chargement des clients...</p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Section Fournisseurs -->
                <div id="fournisseurs-section" class="section" style="display: none;">
                    <!-- Filtres Fournisseurs -->
                    <div class="filter-container mb-6 no-print">
                        <h4 class="text-lg font-semibold mb-4">
                            <i class="fas fa-filter mr-2 text-green-600"></i>Filtres Fournisseurs
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                            <input type="text" id="search-fournisseurs" placeholder="Rechercher fournisseurs (nom, code, contact, email, téléphone...)" 
                                   class="filter-input col-span-1 lg:col-span-2" 
                                   oninput="debouncedApplyFournisseursFilters()">
                            
                            <select id="filter-fournisseurs-solde" class="filter-input" onchange="applyFournisseursFilters()">
                                <option value="">Tous les soldes</option>
                                <option value="debiteur">Débiteurs (solde > 0)</option>
                                <option value="crediteur">Créditeurs (solde < 0)</option>
                                <option value="equilibre">Équilibrés (solde = 0)</option>
                            </select>
                            
                            <select id="filter-fournisseurs-periode" class="filter-input" onchange="applyFournisseursFilters()">
                                <option value="">Toutes les périodes</option>
                                <option value="recent">Récents (30 derniers jours)</option>
                                <option value="mois">Ce mois</option>
                                <option value="trimestre">Ce trimestre</option>
                                <option value="ancien">Plus anciens</option>
                            </select>
                            
                            <select id="filter-fournisseurs-statut" class="filter-input" onchange="applyFournisseursFilters()">
                                <option value="">Tous les statuts</option>
                                <option value="actif">Actifs</option>
                                <option value="inactif">Inactifs</option>
                            </select>
                        </div>
                        
                        <!-- Statistiques des filtres fournisseurs -->
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <div class="flex flex-wrap gap-4 text-sm text-gray-600">
                                <span id="fournisseurs-count-total" class="flex items-center">
                                    <i class="fas fa-truck mr-1 text-green-600"></i>
                                    Total fournisseurs: <strong class="ml-1">0</strong>
                                </span>
                                <span id="fournisseurs-count-filtered" class="flex items-center">
                                    <i class="fas fa-filter mr-1 text-green-600"></i>
                                    Affichés: <strong class="ml-1">0</strong>
                                </span>
                                <span id="fournisseurs-solde-total" class="flex items-center">
                                    <i class="fas fa-euro-sign mr-1 text-purple-600"></i>
                                    Solde total: <strong class="ml-1">0,00 €</strong>
                                </span>
                                <button onclick="clearFournisseursFilters()" class="text-green-600 hover:text-green-800 ml-auto">
                                    <i class="fas fa-times mr-1"></i>Effacer les filtres
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Contenu Fournisseurs -->
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-800">
                            <i class="fas fa-truck mr-3 text-green-600"></i>Gestion des Fournisseurs
                        </h3>
                        <button onclick="openTiersModal('fournisseur')" class="btn-modern btn-success-modern px-6 py-3 no-print">
                            <i class="fas fa-plus mr-2"></i>Nouveau Fournisseur
                        </button>
                    </div>
                    <div class="hover-lift">
                        <div class="overflow-x-auto">
                            <table class="table-modern table-fournisseurs min-w-full">
                                <thead>
                                    <tr>
                                        <th class="text-left">Code</th>
                                        <th class="text-left">Raison Sociale</th>
                                        <th class="text-left">Contact</th>
                                        <th class="text-left">Téléphone</th>
                                        <th class="text-left">Email</th>
                                        <th class="text-right">Solde</th>
                                        <th class="text-center no-print">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="fournisseurs-table">
                                    <tr>
                                        <td colspan="7" class="text-center py-8">
                                            <div class="loading mx-auto"></div>
                                            <p class="text-gray-500 mt-3 loading-text">Chargement des fournisseurs...</p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Section Banque avec Onglets -->
                <div id="banque-section" class="section" style="display: none;">
                    <!-- Header de la section -->
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-800">
                            <i class="fas fa-university mr-3 text-blue-600"></i>Gestion Bancaire
                        </h3>
                        <button onclick="openAccountModal('banque')" class="btn-modern btn-primary-modern px-6 py-3 no-print">
                            <i class="fas fa-plus mr-2"></i>Nouveau Compte Bancaire
                        </button>
                    </div>

                    <!-- Système d'onglets Banque -->
                    <div class="section-tabs">
                        <button class="section-tab banque-tab active" onclick="showBanqueTab('comptes')">
                            <i class="fas fa-credit-card mr-2"></i>Comptes
                        </button>
                        <button class="section-tab banque-tab" onclick="showBanqueTab('historique')">
                            <i class="fas fa-history mr-2"></i>Historique
                        </button>
                        <button class="section-tab banque-tab" onclick="showBanqueTab('virements')">
                            <i class="fas fa-exchange-alt mr-2"></i>Virements
                        </button>
                        <button class="section-tab banque-tab" onclick="showBanqueTab('rapports')">
                            <i class="fas fa-chart-line mr-2"></i>Rapports
                        </button>
                    </div>

                    <!-- Contenu Onglet Comptes -->
                    <div id="banque-comptes-content" class="tab-content active">
                        <div class="filter-container mb-6 no-print">
                            <h4 class="text-lg font-semibold mb-4">
                                <i class="fas fa-filter mr-2 text-blue-600"></i>Filtres Comptes Bancaires
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <input type="text" placeholder="Rechercher compte..." class="filter-input">
                                <select class="filter-input">
                                    <option>Tous les types</option>
                                    <option>Compte courant</option>
                                    <option>Livret</option>
                                    <option>Épargne</option>
                                </select>
                                <select class="filter-input">
                                    <option>Toutes les banques</option>
                                    <option>BNP Paribas</option>
                                    <option>Crédit Agricole</option>
                                    <option>Société Générale</option>
                                </select>
                                <button class="btn-modern btn-primary-modern px-4 py-2">
                                    <i class="fas fa-search mr-2"></i>Filtrer
                                </button>
                            </div>
                        </div>

                        <div id="banque-cards" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
                            <!-- Cards seront chargées ici -->
                            <div class="metric-card hover-lift">
                                <div class="metric-icon" style="background: linear-gradient(135deg, #dbeafe, #3b82f6); color: #1d4ed8;">
                                    <i class="fas fa-university text-xl"></i>
                                </div>
                                <div class="metric-value">€15,234</div>
                                <div class="metric-label">Compte Principal</div>
                                <div class="mt-2 text-sm text-gray-600">BNP Paribas - ****1234</div>
                            </div>
                        </div>
                    </div>

                    <!-- Contenu Onglet Historique -->
                    <div id="banque-historique-content" class="tab-content">
                        <div class="filter-container mb-6 no-print">
                            <h4 class="text-lg font-semibold mb-4">
                                <i class="fas fa-filter mr-2 text-blue-600"></i>Filtres Historique
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                                <input type="date" placeholder="Date début" class="filter-input">
                                <input type="date" placeholder="Date fin" class="filter-input">
                                <select class="filter-input">
                                    <option>Tous les comptes</option>
                                    <option>Compte Principal</option>
                                    <option>Compte Épargne</option>
                                </select>
                                <select class="filter-input">
                                    <option>Tous les types</option>
                                    <option>Dépôts</option>
                                    <option>Retraits</option>
                                    <option>Virements</option>
                                </select>
                                <button class="btn-modern btn-primary-modern px-4 py-2">
                                    <i class="fas fa-search mr-2"></i>Rechercher
                                </button>
                            </div>
                        </div>

                        <div class="hover-lift">
                            <div class="overflow-x-auto">
                                <table class="table-modern min-w-full">
                                    <thead>
                                        <tr style="background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 50%, #93c5fd 100%);">
                                            <th class="text-left">Date</th>
                                            <th class="text-left">Compte</th>
                                            <th class="text-left">Description</th>
                                            <th class="text-left">Type</th>
                                            <th class="text-right">Montant</th>
                                            <th class="text-right">Solde</th>
                                            <th class="text-center no-print">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="banque-transactions">
                                        <tr>
                                            <td colspan="7" class="text-center py-8">
                                                <div class="loading mx-auto"></div>
                                                <p class="text-gray-500 mt-3 loading-text">Chargement de l'historique bancaire...</p>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Contenu Onglet Virements -->
                    <div id="banque-virements-content" class="tab-content">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div class="filter-container">
                                <h4 class="text-lg font-semibold mb-4">
                                    <i class="fas fa-paper-plane mr-2 text-blue-600"></i>Nouveau Virement
                                </h4>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Compte débiteur</label>
                                        <select class="filter-input w-full">
                                            <option>Sélectionner un compte</option>
                                            <option>Compte Principal - ****1234</option>
                                            <option>Compte Épargne - ****5678</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Compte créditeur</label>
                                        <input type="text" placeholder="IBAN du destinataire" class="filter-input w-full">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Montant</label>
                                        <input type="number" placeholder="0,00 €" class="filter-input w-full">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Motif</label>
                                        <input type="text" placeholder="Motif du virement" class="filter-input w-full">
                                    </div>
                                    <button class="btn-modern btn-primary-modern px-6 py-3 w-full">
                                        <i class="fas fa-paper-plane mr-2"></i>Effectuer le Virement
                                    </button>
                                </div>
                            </div>

                            <div class="filter-container">
                                <h4 class="text-lg font-semibold mb-4">
                                    <i class="fas fa-list mr-2 text-blue-600"></i>Virements Récents
                                </h4>
                                <div class="space-y-3">
                                    <div class="p-3 bg-gray-50 rounded-lg">
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <p class="font-semibold">Virement SEPA</p>
                                                <p class="text-sm text-gray-600">Vers ****9876 - 15/10/2025</p>
                                            </div>
                                            <span class="text-lg font-bold text-red-600">-€1,250</span>
                                        </div>
                                    </div>
                                    <div class="p-3 bg-gray-50 rounded-lg">
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <p class="font-semibold">Virement Interne</p>
                                                <p class="text-sm text-gray-600">Vers Épargne - 14/10/2025</p>
                                            </div>
                                            <span class="text-lg font-bold text-blue-600">-€500</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contenu Onglet Rapports -->
                    <div id="banque-rapports-content" class="tab-content">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div class="filter-container">
                                <h4 class="text-lg font-semibold mb-4">
                                    <i class="fas fa-chart-bar mr-2 text-blue-600"></i>Générer un Rapport Bancaire
                                </h4>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Type de rapport</label>
                                        <select class="filter-input w-full">
                                            <option>Relevé de compte</option>
                                            <option>Synthèse mensuelle</option>
                                            <option>Analyse des flux</option>
                                            <option>Rapport annuel</option>
                                        </select>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Date début</label>
                                            <input type="date" class="filter-input w-full">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Date fin</label>
                                            <input type="date" class="filter-input w-full">
                                        </div>
                                    </div>
                                    <button class="btn-modern btn-primary-modern px-6 py-3 w-full">
                                        <i class="fas fa-file-alt mr-2"></i>Générer le Rapport
                                    </button>
                                </div>
                            </div>

                            <div class="filter-container">
                                <h4 class="text-lg font-semibold mb-4">
                                    <i class="fas fa-chart-pie mr-2 text-blue-600"></i>Statistiques Bancaires
                                </h4>
                                <div class="space-y-4">
                                    <div class="flex justify-between p-3 bg-blue-50 rounded-lg">
                                        <span class="font-medium">Solde Total</span>
                                        <span class="font-bold text-blue-600">€18,742.50</span>
                                    </div>
                                    <div class="flex justify-between p-3 bg-green-50 rounded-lg">
                                        <span class="font-medium">Entrées du mois</span>
                                        <span class="font-bold text-green-600">€5,230.00</span>
                                    </div>
                                    <div class="flex justify-between p-3 bg-red-50 rounded-lg">
                                        <span class="font-medium">Sorties du mois</span>
                                        <span class="font-bold text-red-600">€3,450.00</span>
                                    </div>
                                    <div class="flex justify-between p-3 bg-yellow-50 rounded-lg">
                                        <span class="font-medium">Virements en attente</span>
                                        <span class="font-bold text-yellow-600">2</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section Caisse avec Onglets -->
                <div id="caisse-section" class="section" style="display: none;">
                    <!-- Header simplifié de la section -->
                    <div class="mb-4">
                        <h3 class="text-2xl font-bold text-gray-800">
                            <i class="fas fa-cash-register mr-3 text-orange-600"></i>Gestion de Caisse
                        </h3>
                    </div>

                    <!-- Système d'onglets Caisse avec boutons de contrôle -->
                    <div class="flex justify-between items-center mb-4">
                        <div class="section-tabs">
                            <button class="section-tab caisse-tab active" onclick="showCaisseTab('caisses')">
                                <i class="fas fa-cash-register mr-2"></i>Caisses
                            </button>
                            <button class="section-tab caisse-tab" onclick="showCaisseTab('historique')">
                                <i class="fas fa-history mr-2"></i>Historique
                            </button>
                            <button class="section-tab caisse-tab" onclick="showCaisseTab('mouvements')">
                                <i class="fas fa-arrows-alt-v mr-2"></i>Mouvements
                            </button>
                            <button class="section-tab caisse-tab" onclick="showCaisseTab('rapports')">
                                <i class="fas fa-chart-line mr-2"></i>Rapports
                            </button>
                        </div>
                        
                        <!-- Boutons de contrôle -->
                        <div class="flex items-center space-x-3">
                            <div class="flex items-center space-x-2 bg-green-50 px-3 py-2 rounded-lg border border-green-200">
                                <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                                <span class="text-sm font-medium text-green-700">Connecté</span>
                            </div>
                            <button class="btn-modern bg-gradient-to-r from-blue-500 to-blue-600 text-white px-4 py-2 hover:from-blue-600 hover:to-blue-700 transition-all duration-200">
                                <i class="fas fa-sync-alt mr-2"></i>Actualiser
                            </button>
                        </div>
                    </div>

                    <!-- Contenu Onglet Caisses -->
                    <div id="caisse-caisses-content" class="tab-content active">
                        <!-- Header avec actions et recherche globale améliorée -->
                        <div class="advanced-filters-container">
                            <!-- En-tête principal -->
                            <div class="flex flex-col lg:flex-row lg:justify-between lg:items-start mb-6">
                                <div class="mb-4 lg:mb-0 flex-1">
                                    <h4 class="text-2xl font-bold text-gray-800 mb-2">
                                        <i class="fas fa-th-large mr-3 text-orange-600"></i>Vue d'ensemble des Caisses
                                    </h4>
                                    <p class="text-gray-600 text-lg">Gérez et surveillez l'état de toutes vos caisses en temps réel</p>
                                </div>
                                <div class="flex flex-col sm:flex-row gap-3">
                                    <button onclick="openAccountModal('caisse')" class="btn-modern btn-accent-modern px-8 py-4 hover-lift text-lg">
                                        <i class="fas fa-plus mr-3"></i>Nouvelle Caisse
                                    </button>
                                    <button class="btn-modern bg-gradient-to-r from-blue-500 to-blue-600 text-white px-8 py-4 hover:from-blue-600 hover:to-blue-700 hover-lift text-lg">
                                        <i class="fas fa-download mr-3"></i>Exporter
                                    </button>
                                </div>
                            </div>

                            <!-- Système de filtres avancés avec recherche globale -->
                            <div class="filters-header">
                                <h5>
                                    <i class="fas fa-search text-orange-600"></i>
                                    Recherche & Filtres Intelligents
                                </h5>
                                
                                <!-- Zone de recherche globale améliorée -->
                                <div class="global-search-container">
                                    <input type="text" 
                                           placeholder="Rechercher dans toutes les données des caisses..." 
                                           class="global-search-input"
                                           id="globalCaisseSearch"
                                           oninput="performGlobalCaisseSearch(this.value)">
                                    <i class="fas fa-search global-search-icon"></i>
                                </div>

                                <!-- Icônes de filtres cliquables -->
                                <div class="filter-icons-container">
                                    <div class="relative">
                                        <button class="filter-icon-btn" id="typeFilterBtn" onclick="toggleFilterDropdown('typeFilter')">
                                            <i class="fas fa-tags"></i>
                                            <span class="badge" id="typeFilterCount" style="display: none;">0</span>
                                        </button>
                                        
                                        <!-- Dropdown Type -->
                                        <div class="filter-dropdown" id="typeFilterDropdown">
                                            <div class="filter-section">
                                                <h6>Type de Caisse</h6>
                                                <div class="filter-group">
                                                    <div class="filter-option" onclick="toggleFilterOption(this, 'type', 'principale')">
                                                        <i class="fas fa-cash-register mr-1 text-orange-500"></i>Principale
                                                    </div>
                                                    <div class="filter-option" onclick="toggleFilterOption(this, 'type', 'secondaire')">
                                                        <i class="fas fa-store mr-1 text-blue-500"></i>Secondaire
                                                    </div>
                                                    <div class="filter-option" onclick="toggleFilterOption(this, 'type', 'petite')">
                                                        <i class="fas fa-coins mr-1 text-amber-500"></i>Petite Caisse
                                                    </div>
                                                    <div class="filter-option" onclick="toggleFilterOption(this, 'type', 'mobile')">
                                                        <i class="fas fa-mobile-alt mr-1 text-red-500"></i>Mobile
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="relative">
                                        <button class="filter-icon-btn" id="statusFilterBtn" onclick="toggleFilterDropdown('statusFilter')">
                                            <i class="fas fa-circle"></i>
                                            <span class="badge" id="statusFilterCount" style="display: none;">0</span>
                                        </button>
                                        
                                        <!-- Dropdown Statut -->
                                        <div class="filter-dropdown" id="statusFilterDropdown">
                                            <div class="filter-section">
                                                <h6>Statut des Caisses</h6>
                                                <div class="filter-group">
                                                    <div class="filter-option" onclick="toggleFilterOption(this, 'status', 'ouverte')">
                                                        <span class="w-2 h-2 bg-green-500 rounded-full inline-block mr-1"></span>Ouverte
                                                    </div>
                                                    <div class="filter-option" onclick="toggleFilterOption(this, 'status', 'fermee')">
                                                        <span class="w-2 h-2 bg-red-500 rounded-full inline-block mr-1"></span>Fermée
                                                    </div>
                                                    <div class="filter-option" onclick="toggleFilterOption(this, 'status', 'maintenance')">
                                                        <span class="w-2 h-2 bg-yellow-500 rounded-full inline-block mr-1"></span>Maintenance
                                                    </div>
                                                    <div class="filter-option" onclick="toggleFilterOption(this, 'status', 'suspendue')">
                                                        <span class="w-2 h-2 bg-gray-500 rounded-full inline-block mr-1"></span>Suspendue
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="relative">
                                        <button class="filter-icon-btn" id="amountFilterBtn" onclick="toggleFilterDropdown('amountFilter')">
                                            <i class="fas fa-euro-sign"></i>
                                            <span class="badge" id="amountFilterCount" style="display: none;">0</span>
                                        </button>
                                        
                                        <!-- Dropdown Montant -->
                                        <div class="filter-dropdown" id="amountFilterDropdown">
                                            <div class="filter-section">
                                                <h6>Plage de Soldes</h6>
                                                <div class="filter-group">
                                                    <div class="filter-option" onclick="toggleFilterOption(this, 'amount', 'low')">
                                                        <i class="fas fa-arrow-down mr-1 text-red-500"></i>< €500
                                                    </div>
                                                    <div class="filter-option" onclick="toggleFilterOption(this, 'amount', 'medium')">
                                                        <i class="fas fa-minus mr-1 text-yellow-500"></i>€500-€2000
                                                    </div>
                                                    <div class="filter-option" onclick="toggleFilterOption(this, 'amount', 'high')">
                                                        <i class="fas fa-arrow-up mr-1 text-green-500"></i>> €2000
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="relative">
                                        <button class="filter-icon-btn" id="activityFilterBtn" onclick="toggleFilterDropdown('activityFilter')">
                                            <i class="fas fa-chart-line"></i>
                                            <span class="badge" id="activityFilterCount" style="display: none;">0</span>
                                        </button>
                                        
                                        <!-- Dropdown Activité -->
                                        <div class="filter-dropdown" id="activityFilterDropdown">
                                            <div class="filter-section">
                                                <h6>Niveau d'Activité</h6>
                                                <div class="filter-group">
                                                    <div class="filter-option" onclick="toggleFilterOption(this, 'activity', 'high')">
                                                        <i class="fas fa-fire mr-1 text-red-500"></i>Très Active
                                                    </div>
                                                    <div class="filter-option" onclick="toggleFilterOption(this, 'activity', 'medium')">
                                                        <i class="fas fa-chart-bar mr-1 text-yellow-500"></i>Modérée
                                                    </div>
                                                    <div class="filter-option" onclick="toggleFilterOption(this, 'activity', 'low')">
                                                        <i class="fas fa-bed mr-1 text-blue-500"></i>Faible
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Barre des filtres actifs -->
                            <div class="active-filters-bar" id="activeFiltersBar" style="display: none;">
                                <span class="text-sm font-medium text-gray-600">Filtres actifs:</span>
                                <div id="activeFilterTags"></div>
                                <button class="clear-all-filters" onclick="clearAllFilters()">
                                    <i class="fas fa-times mr-1"></i>Tout effacer
                                </button>
                            </div>
                        </div>

                        <!-- Tableau de bord des statistiques amélioré -->
                        <div class="mb-8">
                            <div class="flex items-center justify-between mb-6">
                                <h5 class="text-xl font-bold text-gray-800">
                                    <i class="fas fa-chart-pie mr-2 text-orange-600"></i>Tableau de Bord - Vue d'ensemble
                                </h5>
                                <div class="flex items-center space-x-2 text-sm text-gray-500">
                                    <i class="fas fa-sync-alt"></i>
                                    <span>Mis à jour il y a 2 min</span>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                                <!-- Total Caisses -->
                                <div class="bg-gradient-to-br from-orange-500 to-orange-600 text-white rounded-2xl p-6 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                                    <div class="flex items-center justify-between mb-4">
                                        <div class="bg-white bg-opacity-25 p-3 rounded-xl">
                                            <i class="fas fa-cash-register text-2xl"></i>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-orange-200 text-xs font-semibold uppercase tracking-wider">Total</div>
                                            <div class="text-3xl font-black">3</div>
                                        </div>
                                    </div>
                                    <div class="border-t border-orange-400 pt-3">
                                        <p class="text-orange-100 text-sm font-medium">Caisses enregistrées</p>
                                        <p class="text-xs text-orange-200 mt-1">+1 ce mois</p>
                                    </div>
                                </div>

                                <!-- Caisses Ouvertes -->
                                <div class="bg-gradient-to-br from-green-500 to-green-600 text-white rounded-2xl p-6 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                                    <div class="flex items-center justify-between mb-4">
                                        <div class="bg-white bg-opacity-25 p-3 rounded-xl">
                                            <i class="fas fa-unlock text-2xl"></i>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-green-200 text-xs font-semibold uppercase tracking-wider">Actives</div>
                                            <div class="text-3xl font-black">2</div>
                                        </div>
                                    </div>
                                    <div class="border-t border-green-400 pt-3">
                                        <p class="text-green-100 text-sm font-medium">Caisses ouvertes</p>
                                        <div class="flex items-center justify-between text-xs text-green-200 mt-1">
                                            <span>Taux d'activité</span>
                                            <span class="font-semibold">67%</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Solde Total -->
                                <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-2xl p-6 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                                    <div class="flex items-center justify-between mb-4">
                                        <div class="bg-white bg-opacity-25 p-3 rounded-xl">
                                            <i class="fas fa-euro-sign text-2xl"></i>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-blue-200 text-xs font-semibold uppercase tracking-wider">Solde</div>
                                            <div class="text-3xl font-black">3,389</div>
                                        </div>
                                    </div>
                                    <div class="border-t border-blue-400 pt-3">
                                        <p class="text-blue-100 text-sm font-medium">Total en caisse (€)</p>
                                        <div class="flex items-center text-xs text-blue-200 mt-1">
                                            <i class="fas fa-arrow-up mr-1"></i>
                                            <span>+5.2% vs hier</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Mouvements du jour -->
                                <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-2xl p-6 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                                    <div class="flex items-center justify-between mb-4">
                                        <div class="bg-white bg-opacity-25 p-3 rounded-xl">
                                            <i class="fas fa-exchange-alt text-2xl"></i>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-purple-200 text-xs font-semibold uppercase tracking-wider">Aujourd'hui</div>
                                            <div class="text-3xl font-black">12</div>
                                        </div>
                                    </div>
                                    <div class="border-t border-purple-400 pt-3">
                                        <p class="text-purple-100 text-sm font-medium">Opérations effectuées</p>
                                        <div class="flex items-center justify-between text-xs text-purple-200 mt-1">
                                            <span>Dernière: 09:45</span>
                                            <span class="font-semibold">↗ +2 vs hier</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Indicateurs additionnels -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
                                <div class="bg-white rounded-xl p-4 border border-gray-200 shadow-sm">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                                            <i class="fas fa-clock text-yellow-600"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600">Dernière reconciliation</p>
                                            <p class="font-semibold text-gray-800">Il y a 3 heures</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-white rounded-xl p-4 border border-gray-200 shadow-sm">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center mr-3">
                                            <i class="fas fa-shield-alt text-indigo-600"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600">Sécurité système</p>
                                            <p class="font-semibold text-green-600">Optimal</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-white rounded-xl p-4 border border-gray-200 shadow-sm">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-pink-100 rounded-lg flex items-center justify-center mr-3">
                                            <i class="fas fa-users text-pink-600"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600">Utilisateurs connectés</p>
                                            <p class="font-semibold text-gray-800">3 opérateurs</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Gestion des caisses - Interface améliorée -->
                        <div class="mb-6">
                            <div class="flex items-center justify-between mb-6">
                                <h5 class="text-xl font-bold text-gray-800">
                                    <i class="fas fa-store mr-2 text-orange-600"></i>Gestion des Caisses Détaillée
                                </h5>
                                <div class="flex items-center space-x-3">
                                    <button class="text-sm bg-gray-100 hover:bg-gray-200 px-3 py-1 rounded-lg transition-colors">
                                        <i class="fas fa-th mr-1"></i>Vue grille
                                    </button>
                                    <button class="text-sm bg-blue-500 text-white px-3 py-1 rounded-lg">
                                        <i class="fas fa-list mr-1"></i>Vue liste
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-8">
                            <!-- Caisse Principale - Version améliorée -->
                            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-all duration-300 hover:-translate-y-1 relative overflow-hidden">
                                <!-- Indicateur de performance -->
                                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-orange-500 to-orange-600"></div>
                                
                                <!-- Header avec statut -->
                                <div class="flex items-start justify-between mb-6">
                                    <div class="flex items-center">
                                        <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl flex items-center justify-center text-white mr-4 shadow-lg">
                                            <i class="fas fa-cash-register text-2xl"></i>
                                        </div>
                                        <div>
                                            <h5 class="text-xl font-bold text-gray-800">Caisse Principale</h5>
                                            <p class="text-sm text-gray-500 font-medium">REF: CP-001</p>
                                            <p class="text-xs text-gray-400 mt-1">Ouverte depuis 08:30</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800 border border-green-200">
                                            <span class="w-3 h-3 bg-green-500 rounded-full mr-2 animate-pulse"></span>
                                            Active
                                        </span>
                                        <p class="text-xs text-gray-500 mt-2">Responsable: Marie D.</p>
                                    </div>
                                </div>
                                
                                <!-- Solde principal -->
                                <div class="mb-6 p-4 bg-gradient-to-r from-orange-50 to-orange-100 rounded-xl border border-orange-200">
                                    <div class="flex justify-between items-center mb-3">
                                        <span class="text-sm font-semibold text-orange-700">Solde actuel</span>
                                        <span class="text-3xl font-black text-orange-600">€2,847.30</span>
                                    </div>
                                    <div class="bg-orange-200 rounded-full h-3 mb-2">
                                        <div class="bg-gradient-to-r from-orange-500 to-orange-600 h-3 rounded-full shadow-inner" style="width: 84%"></div>
                                    </div>
                                    <div class="flex justify-between text-xs text-orange-600 font-medium">
                                        <span>Min: €0</span>
                                        <span class="font-bold">84% de capacité</span>
                                        <span>Max: €3,400</span>
                                    </div>
                                </div>

                                <!-- Métriques journalières -->
                                <div class="grid grid-cols-3 gap-3 mb-6">
                                    <div class="text-center p-3 bg-green-50 rounded-xl border border-green-100">
                                        <div class="text-lg font-bold text-green-600">+€234</div>
                                        <div class="text-xs text-green-600 font-medium">Entrées (5)</div>
                                    </div>
                                    <div class="text-center p-3 bg-red-50 rounded-xl border border-red-100">
                                        <div class="text-lg font-bold text-red-600">-€67</div>
                                        <div class="text-xs text-red-600 font-medium">Sorties (2)</div>
                                    </div>
                                    <div class="text-center p-3 bg-blue-50 rounded-xl border border-blue-100">
                                        <div class="text-lg font-bold text-blue-600">7</div>
                                        <div class="text-xs text-blue-600 font-medium">Opérations</div>
                                    </div>
                                </div>

                                <!-- Informations additionnelles -->
                                <div class="mb-6 space-y-2">
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-600">Dernière opération:</span>
                                        <span class="font-medium text-gray-800">09:45 - Vente</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-600">Prochaine réconciliation:</span>
                                        <span class="font-medium text-gray-800">18:00</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-600">Niveau de sécurité:</span>
                                        <span class="font-medium text-green-600">
                                            <i class="fas fa-shield-alt mr-1"></i>Élevé
                                        </span>
                                    </div>
                                </div>

                                <!-- Actions améliorées -->
                                <div class="flex gap-2">
                                    <button class="flex-1 bg-gradient-to-r from-orange-500 to-orange-600 text-white px-4 py-3 rounded-xl text-sm font-semibold hover:from-orange-600 hover:to-orange-700 transition-all duration-200 shadow-md">
                                        <i class="fas fa-eye mr-2"></i>Détails
                                    </button>
                                    <button class="flex-1 bg-gray-100 text-gray-700 px-4 py-3 rounded-xl text-sm font-semibold hover:bg-gray-200 transition-colors">
                                        <i class="fas fa-edit mr-2"></i>Configurer
                                    </button>
                                    <button class="px-4 py-3 bg-blue-100 text-blue-600 rounded-xl hover:bg-blue-200 transition-colors">
                                        <i class="fas fa-print"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Petite Caisse - Version améliorée -->
                            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-all duration-300 hover:-translate-y-1 relative overflow-hidden">
                                <!-- Indicateur de performance -->
                                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-amber-500 to-amber-600"></div>
                                
                                <!-- Header avec statut -->
                                <div class="flex items-start justify-between mb-6">
                                    <div class="flex items-center">
                                        <div class="w-16 h-16 bg-gradient-to-br from-amber-500 to-amber-600 rounded-2xl flex items-center justify-center text-white mr-4 shadow-lg">
                                            <i class="fas fa-coins text-2xl"></i>
                                        </div>
                                        <div>
                                            <h5 class="text-xl font-bold text-gray-800">Petite Caisse</h5>
                                            <p class="text-sm text-gray-500 font-medium">REF: PC-002</p>
                                            <p class="text-xs text-gray-400 mt-1">Ouverte depuis 09:15</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800 border border-green-200">
                                            <span class="w-3 h-3 bg-green-500 rounded-full mr-2 animate-pulse"></span>
                                            Active
                                        </span>
                                        <p class="text-xs text-gray-500 mt-2">Responsable: Jean L.</p>
                                    </div>
                                </div>
                                
                                <!-- Solde principal -->
                                <div class="mb-6 p-4 bg-gradient-to-r from-amber-50 to-amber-100 rounded-xl border border-amber-200">
                                    <div class="flex justify-between items-center mb-3">
                                        <span class="text-sm font-semibold text-amber-700">Solde actuel</span>
                                        <span class="text-3xl font-black text-amber-600">€542.11</span>
                                    </div>
                                    <div class="bg-amber-200 rounded-full h-3 mb-2">
                                        <div class="bg-gradient-to-r from-amber-500 to-amber-600 h-3 rounded-full shadow-inner" style="width: 54%"></div>
                                    </div>
                                    <div class="flex justify-between text-xs text-amber-600 font-medium">
                                        <span>Min: €0</span>
                                        <span class="font-bold">54% de capacité</span>
                                        <span>Max: €1,000</span>
                                    </div>
                                </div>

                                <!-- Métriques journalières -->
                                <div class="grid grid-cols-3 gap-3 mb-6">
                                    <div class="text-center p-3 bg-green-50 rounded-xl border border-green-100">
                                        <div class="text-lg font-bold text-green-600">+€89</div>
                                        <div class="text-xs text-green-600 font-medium">Entrées (3)</div>
                                    </div>
                                    <div class="text-center p-3 bg-red-50 rounded-xl border border-red-100">
                                        <div class="text-lg font-bold text-red-600">-€25</div>
                                        <div class="text-xs text-red-600 font-medium">Sorties (1)</div>
                                    </div>
                                    <div class="text-center p-3 bg-blue-50 rounded-xl border border-blue-100">
                                        <div class="text-lg font-bold text-blue-600">4</div>
                                        <div class="text-xs text-blue-600 font-medium">Opérations</div>
                                    </div>
                                </div>

                                <!-- Informations additionnelles -->
                                <div class="mb-6 space-y-2">
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-600">Dernière opération:</span>
                                        <span class="font-medium text-gray-800">14:22 - Achat</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-600">Prochaine réconciliation:</span>
                                        <span class="font-medium text-gray-800">16:00</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-600">Niveau de sécurité:</span>
                                        <span class="font-medium text-green-600">
                                            <i class="fas fa-shield-alt mr-1"></i>Standard
                                        </span>
                                    </div>
                                </div>

                                <!-- Actions améliorées -->
                                <div class="flex gap-2">
                                    <button class="flex-1 bg-gradient-to-r from-amber-500 to-amber-600 text-white px-4 py-3 rounded-xl text-sm font-semibold hover:from-amber-600 hover:to-amber-700 transition-all duration-200 shadow-md">
                                        <i class="fas fa-eye mr-2"></i>Détails
                                    </button>
                                    <button class="flex-1 bg-gray-100 text-gray-700 px-4 py-3 rounded-xl text-sm font-semibold hover:bg-gray-200 transition-colors">
                                        <i class="fas fa-edit mr-2"></i>Configurer
                                    </button>
                                    <button class="px-4 py-3 bg-blue-100 text-blue-600 rounded-xl hover:bg-blue-200 transition-colors">
                                        <i class="fas fa-print"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Caisse Mobile - Version améliorée -->
                            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-all duration-300 hover:-translate-y-1 relative overflow-hidden opacity-75">
                                <!-- Indicateur de performance -->
                                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-gray-400 to-gray-500"></div>
                                
                                <!-- Header avec statut -->
                                <div class="flex items-start justify-between mb-6">
                                    <div class="flex items-center">
                                        <div class="w-16 h-16 bg-gradient-to-br from-gray-400 to-gray-500 rounded-2xl flex items-center justify-center text-white mr-4 shadow-lg">
                                            <i class="fas fa-mobile-alt text-2xl"></i>
                                        </div>
                                        <div>
                                            <h5 class="text-xl font-bold text-gray-800">Caisse Mobile</h5>
                                            <p class="text-sm text-gray-500 font-medium">REF: CM-003</p>
                                            <p class="text-xs text-gray-400 mt-1">Fermée depuis hier</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-800 border border-red-200">
                                            <span class="w-3 h-3 bg-red-500 rounded-full mr-2"></span>
                                            Fermée
                                        </span>
                                        <p class="text-xs text-gray-500 mt-2">Non assignée</p>
                                    </div>
                                </div>
                                
                                <!-- Solde principal -->
                                <div class="mb-6 p-4 bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl border border-gray-200">
                                    <div class="flex justify-between items-center mb-3">
                                        <span class="text-sm font-semibold text-gray-700">Solde actuel</span>
                                        <span class="text-3xl font-black text-gray-400">€0.00</span>
                                    </div>
                                    <div class="bg-gray-200 rounded-full h-3 mb-2">
                                        <div class="bg-gray-300 h-3 rounded-full shadow-inner" style="width: 0%"></div>
                                    </div>
                                    <div class="flex justify-between text-xs text-gray-500 font-medium">
                                        <span>Min: €0</span>
                                        <span class="font-bold">0% de capacité</span>
                                        <span>Max: €500</span>
                                    </div>
                                </div>

                                <!-- Métriques journalières -->
                                <div class="grid grid-cols-3 gap-3 mb-6">
                                    <div class="text-center p-3 bg-gray-50 rounded-xl border border-gray-100">
                                        <div class="text-lg font-bold text-gray-400">€0</div>
                                        <div class="text-xs text-gray-400 font-medium">Entrées (0)</div>
                                    </div>
                                    <div class="text-center p-3 bg-gray-50 rounded-xl border border-gray-100">
                                        <div class="text-lg font-bold text-gray-400">€0</div>
                                        <div class="text-xs text-gray-400 font-medium">Sorties (0)</div>
                                    </div>
                                    <div class="text-center p-3 bg-gray-50 rounded-xl border border-gray-100">
                                        <div class="text-lg font-bold text-gray-400">0</div>
                                        <div class="text-xs text-gray-400 font-medium">Opérations</div>
                                    </div>
                                </div>

                                <!-- Informations additionnelles -->
                                <div class="mb-6 space-y-2">
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-600">Dernière opération:</span>
                                        <span class="font-medium text-gray-400">Aucune</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-600">Disponible pour:</span>
                                        <span class="font-medium text-gray-800">Ouverture</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-600">Statut technique:</span>
                                        <span class="font-medium text-green-600">
                                            <i class="fas fa-check-circle mr-1"></i>Prêt
                                        </span>
                                    </div>
                                </div>

                                <!-- Actions améliorées -->
                                <div class="flex gap-2">
                                    <button class="flex-1 bg-gradient-to-r from-green-500 to-green-600 text-white px-4 py-3 rounded-xl text-sm font-semibold hover:from-green-600 hover:to-green-700 transition-all duration-200 shadow-md">
                                        <i class="fas fa-unlock mr-2"></i>Ouvrir
                                    </button>
                                    <button class="flex-1 bg-gray-100 text-gray-700 px-4 py-3 rounded-xl text-sm font-semibold hover:bg-gray-200 transition-colors">
                                        <i class="fas fa-edit mr-2"></i>Configurer
                                    </button>
                                    <button class="px-4 py-3 bg-blue-100 text-blue-600 rounded-xl hover:bg-blue-200 transition-colors">
                                        <i class="fas fa-cog"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contenu Onglet Historique -->
                    <div id="caisse-historique-content" class="tab-content">
                        <div class="flex flex-wrap justify-between items-center mb-6 gap-2">
                            <h3 class="text-xl font-semibold">Historique des Opérations de Caisse</h3>
                            <div class="flex gap-2">
                                <button onclick="openCaisseOperationModal()" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg no-print">
                                    <i class="fas fa-plus mr-2"></i>Nouvelle Opération
                                </button>
                                <button onclick="openCaisseTransferModal()" class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-lg no-print">
                                    <i class="fas fa-exchange-alt mr-2"></i>Transfert entre comptes
                                </button>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-lg shadow mb-6 no-print">
                            <h4 class="text-lg font-semibold mb-4">Filtres</h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">
                                <input type="text" id="search-caisse-historique" placeholder="Rechercher..." class="border rounded-lg px-3 py-2" oninput="debouncedApplyCaisseHistoriqueFilters()">
                                <select id="filter-caisse-type" class="border rounded-lg px-3 py-2" onchange="applyCaisseHistoriqueFilters()">
                                    <option value="">Tous les types</option>
                                    <option value="recette">Recettes</option>
                                    <option value="depense">Dépenses</option>
                                    <option value="virement_debit">Virements (débit)</option>
                                    <option value="virement_credit">Virements (crédit)</option>
                                </select>
                                <select id="filter-caisse-account" class="border rounded-lg px-3 py-2" onchange="applyCaisseHistoriqueFilters()">
                                    <option value="">Toutes les caisses</option>
                                    <option value="principale">Caisse Principale</option>
                                    <option value="petite">Petite Caisse</option>
                                    <option value="mobile">Caisse Mobile</option>
                                    <option value="secondaire">Caisse Secondaire</option>
                                </select>
                                <select id="filter-caisse-tiers" class="border rounded-lg px-3 py-2" onchange="applyCaisseHistoriqueFilters()">
                                    <option value="">Tous les tiers</option>
                                </select>
                                <select id="filter-caisse-category" class="border rounded-lg px-3 py-2" onchange="applyCaisseHistoriqueFilters()">
                                    <option value="">Toutes les catégories</option>
                                </select>
                                <select id="filter-caisse-month" class="border rounded-lg px-3 py-2" onchange="applyCaisseHistoriqueFilters()">
                                    <option value="">Tous les mois</option>
                                    <option value="1">Janvier</option>
                                    <option value="2">Février</option>
                                    <option value="3">Mars</option>
                                    <option value="4">Avril</option>
                                    <option value="5">Mai</option>
                                    <option value="6">Juin</option>
                                    <option value="7">Juillet</option>
                                    <option value="8">Août</option>
                                    <option value="9">Septembre</option>
                                    <option value="10">Octobre</option>
                                    <option value="11">Novembre</option>
                                    <option value="12">Décembre</option>
                                </select>
                            </div>
                        </div>

                        <div class="bg-white rounded-lg shadow">
                            <div class="overflow-x-auto">
                                <table class="min-w-full table-auto">
                                    <thead>
                                        <tr class="bg-gray-50">
                                            <th class="px-4 py-3 text-left">Date</th>
                                            <th class="px-4 py-3 text-left">Type</th>
                                            <th class="px-4 py-3 text-left">Description</th>
                                            <th class="px-4 py-3 text-left">Caisse</th>
                                            <th class="px-4 py-3 text-left">Tiers</th>
                                            <th class="px-4 py-3 text-left">Catégorie</th>
                                            <th class="px-4 py-3 text-right">Montant</th>
                                            <th class="px-4 py-3 text-right">Solde</th>
                                            <th class="px-4 py-3 text-center no-print">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="caisse-historique-table">
                                        <tr>
                                            <td colspan="9" class="text-center py-4">
                                                <div class="loading mx-auto"></div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>




                    <!-- Contenu Onglet Mouvements -->
                    <div id="caisse-mouvements-content" class="tab-content">
                        <!-- Header avec recherche et filtres améliorés -->
                        <div class="advanced-filters-container">
                            <!-- En-tête principal -->
                            <div class="flex flex-col lg:flex-row lg:justify-between lg:items-start mb-6">
                                <div class="mb-4 lg:mb-0 flex-1">
                                    <h4 class="text-2xl font-bold text-gray-800 mb-2">
                                        <i class="fas fa-arrows-alt-v mr-3 text-orange-600"></i>Gestion des Mouvements & Transferts
                                    </h4>
                                    <p class="text-gray-600 text-lg">Effectuez et surveillez tous les mouvements financiers entre vos caisses en temps réel</p>
                                </div>
                            </div>

                            <!-- Système de filtres pour les mouvements -->
                            <div class="filters-header">
                                <h5>
                                    <i class="fas fa-funnel-dollar text-orange-600"></i>
                                    Recherche & Filtres de Mouvements
                                </h5>
                                
                                <!-- Zone de recherche globale pour les mouvements -->
                                <div class="global-search-container">
                                    <input type="text" 
                                           placeholder="Rechercher par description, référence, montant, caisses..." 
                                           class="global-search-input"
                                           id="globalMouvementsSearch"
                                           oninput="performGlobalMouvementsSearch(this.value)">
                                    <i class="fas fa-search global-search-icon"></i>
                                </div>

                                <!-- Icônes de filtres pour les mouvements -->
                                <div class="filter-icons-container">
                                    <div class="relative">
                                        <button class="filter-icon-btn" id="mouvementTypeFilterBtn" onclick="toggleFilterDropdown('mouvementTypeFilter')">
                                            <i class="fas fa-exchange-alt"></i>
                                            <span class="badge" id="mouvementTypeFilterCount" style="display: none;">0</span>
                                        </button>
                                        
                                        <!-- Dropdown Type de mouvement -->
                                        <div class="filter-dropdown" id="mouvementTypeFilterDropdown">
                                            <div class="filter-section">
                                                <h6>Type de Mouvement</h6>
                                                <div class="filter-group">
                                                    <div class="filter-option" onclick="toggleFilterOption(this, 'mouvement_type', 'encaissement')">
                                                        <i class="fas fa-plus mr-1 text-green-500"></i>Encaissement
                                                    </div>
                                                    <div class="filter-option" onclick="toggleFilterOption(this, 'mouvement_type', 'decaissement')">
                                                        <i class="fas fa-minus mr-1 text-red-500"></i>Décaissement
                                                    </div>
                                                    <div class="filter-option" onclick="toggleFilterOption(this, 'mouvement_type', 'virement')">
                                                        <i class="fas fa-exchange-alt mr-1 text-blue-500"></i>Virement
                                                    </div>
                                                    <div class="filter-option" onclick="toggleFilterOption(this, 'mouvement_type', 'transfert')">
                                                        <i class="fas fa-arrow-right mr-1 text-purple-500"></i>Transfert
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="relative">
                                        <button class="filter-icon-btn" id="caissesMouvFilterBtn" onclick="toggleFilterDropdown('caissesMouvFilter')">
                                            <i class="fas fa-cash-register"></i>
                                            <span class="badge" id="caissesMouvFilterCount" style="display: none;">0</span>
                                        </button>
                                        
                                        <!-- Dropdown Caisses -->
                                        <div class="filter-dropdown" id="caissesMouvFilterDropdown">
                                            <div class="filter-section">
                                                <h6>Caisses Impliquées</h6>
                                                <div class="filter-group">
                                                    <div class="filter-option" onclick="toggleFilterOption(this, 'caisse_mouv', 'principale')">
                                                        <span class="w-2 h-2 bg-orange-500 rounded-full inline-block mr-1"></span>Principale
                                                    </div>
                                                    <div class="filter-option" onclick="toggleFilterOption(this, 'caisse_mouv', 'petite')">
                                                        <span class="w-2 h-2 bg-amber-500 rounded-full inline-block mr-1"></span>Petite Caisse
                                                    </div>
                                                    <div class="filter-option" onclick="toggleFilterOption(this, 'caisse_mouv', 'mobile')">
                                                        <span class="w-2 h-2 bg-red-500 rounded-full inline-block mr-1"></span>Mobile
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="relative">
                                        <button class="filter-icon-btn" id="statusMouvFilterBtn" onclick="toggleFilterDropdown('statusMouvFilter')">
                                            <i class="fas fa-check-circle"></i>
                                            <span class="badge" id="statusMouvFilterCount" style="display: none;">0</span>
                                        </button>
                                        
                                        <!-- Dropdown Statut -->
                                        <div class="filter-dropdown" id="statusMouvFilterDropdown">
                                            <div class="filter-section">
                                                <h6>Statut du Mouvement</h6>
                                                <div class="filter-group">
                                                    <div class="filter-option" onclick="toggleFilterOption(this, 'status_mouv', 'valide')">
                                                        <i class="fas fa-check mr-1 text-green-500"></i>Validé
                                                    </div>
                                                    <div class="filter-option" onclick="toggleFilterOption(this, 'status_mouv', 'en_cours')">
                                                        <i class="fas fa-clock mr-1 text-yellow-500"></i>En cours
                                                    </div>
                                                    <div class="filter-option" onclick="toggleFilterOption(this, 'status_mouv', 'rejete')">
                                                        <i class="fas fa-times mr-1 text-red-500"></i>Rejeté
                                                    </div>
                                                    <div class="filter-option" onclick="toggleFilterOption(this, 'status_mouv', 'attente')">
                                                        <i class="fas fa-pause mr-1 text-blue-500"></i>En attente
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Barre des filtres actifs -->
                            <div class="active-filters-bar" id="activeMouvementsFiltersBar" style="display: none;">
                                <span class="text-sm font-medium text-gray-600">Filtres actifs:</span>
                                <div id="activeMouvementsFilterTags"></div>
                                <button class="clear-all-filters" onclick="clearAllMouvementsFilters()">
                                    <i class="fas fa-times mr-1"></i>Tout effacer
                                </button>
                            </div>
                        </div>

                        <!-- Actions rapides améliorées -->
                        <div class="mb-8">
                            <div class="flex items-center justify-between mb-6">
                                <h5 class="text-xl font-bold text-gray-800">
                                    <i class="fas fa-bolt mr-2 text-orange-600"></i>Actions Rapides
                                </h5>
                                <div class="text-sm text-gray-500">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Cliquez pour effectuer une opération express
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <button class="group bg-gradient-to-br from-green-500 to-green-600 text-white p-6 rounded-2xl hover:from-green-600 hover:to-green-700 transition-all duration-300 hover:-translate-y-1 shadow-xl hover:shadow-2xl">
                                    <div class="flex items-center">
                                        <div class="w-16 h-16 bg-white bg-opacity-25 rounded-2xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform">
                                            <i class="fas fa-plus-circle text-3xl"></i>
                                        </div>
                                        <div class="text-left">
                                            <div class="text-xl font-bold mb-1">Encaissement Express</div>
                                            <div class="text-green-200 text-sm">Ajouter des fonds rapidement</div>
                                            <div class="text-green-100 text-xs mt-2">⚡ Action en 2 clics</div>
                                        </div>
                                    </div>
                                </button>
                                <button class="group bg-gradient-to-br from-red-500 to-red-600 text-white p-6 rounded-2xl hover:from-red-600 hover:to-red-700 transition-all duration-300 hover:-translate-y-1 shadow-xl hover:shadow-2xl">
                                    <div class="flex items-center">
                                        <div class="w-16 h-16 bg-white bg-opacity-25 rounded-2xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform">
                                            <i class="fas fa-minus-circle text-3xl"></i>
                                        </div>
                                        <div class="text-left">
                                            <div class="text-xl font-bold mb-1">Décaissement Express</div>
                                            <div class="text-red-200 text-sm">Retirer des fonds rapidement</div>
                                            <div class="text-red-100 text-xs mt-2">⚡ Action en 2 clics</div>
                                        </div>
                                    </div>
                                </button>
                                <button class="group bg-gradient-to-br from-blue-500 to-blue-600 text-white p-6 rounded-2xl hover:from-blue-600 hover:to-blue-700 transition-all duration-300 hover:-translate-y-1 shadow-xl hover:shadow-2xl">
                                    <div class="flex items-center">
                                        <div class="w-16 h-16 bg-white bg-opacity-25 rounded-2xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform">
                                            <i class="fas fa-exchange-alt text-3xl"></i>
                                        </div>
                                        <div class="text-left">
                                            <div class="text-xl font-bold mb-1">Virement Inter-Caisses</div>
                                            <div class="text-blue-200 text-sm">Transférer entre caisses</div>
                                            <div class="text-blue-100 text-xs mt-2">🔄 Transfert sécurisé</div>
                                        </div>
                                    </div>
                                </button>
                            </div>
                        </div>

                        <!-- Interface principale améliorée -->
                        <div class="grid grid-cols-1 xl:grid-cols-5 gap-8">
                            <!-- Formulaire de mouvement amélioré -->
                            <div class="xl:col-span-2">
                                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                                    <div class="flex items-center justify-between mb-6">
                                        <h5 class="text-xl font-bold text-gray-800">
                                            <i class="fas fa-plus-circle mr-3 text-green-600"></i>Nouveau Mouvement
                                        </h5>
                                        <div class="text-sm bg-orange-100 text-orange-600 px-3 py-1 rounded-full font-medium">
                                            <i class="fas fa-shield-alt mr-1"></i>Sécurisé
                                        </div>
                                    </div>
                                    
                                    <div class="space-y-6">
                                        <!-- Caisse source -->
                                        <div>
                                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                                <i class="fas fa-money-check-alt mr-2 text-orange-500"></i>Caisse Source
                                            </label>
                                            <select class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-white transition-all duration-200 text-sm font-medium">
                                                <option disabled selected>🎯 Sélectionner la caisse source</option>
                                                <option value="principale">🟠 Caisse Principale • €2,847.30 • Active</option>
                                                <option value="petite">🟡 Petite Caisse • €542.11 • Active</option>
                                                <option value="mobile" disabled>🔴 Caisse Mobile • €0.00 • Fermée</option>
                                            </select>
                                        </div>

                                        <!-- Type de mouvement -->
                                        <div>
                                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                                <i class="fas fa-exchange-alt mr-2 text-blue-500"></i>Type de Mouvement
                                            </label>
                                            <select class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-white transition-all duration-200 text-sm font-medium">
                                                <option value="encaissement">📈 Encaissement • Ajouter des fonds</option>
                                                <option value="decaissement">📉 Décaissement • Retirer des fonds</option>
                                                <option value="virement">🔄 Virement vers autre caisse</option>
                                                <option value="banque">🏦 Remise en banque</option>
                                                <option value="correction">🔧 Correction comptable</option>
                                            </select>
                                        </div>

                                        <!-- Caisse destination (conditionnelle) -->
                                        <div>
                                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                                <i class="fas fa-bullseye mr-2 text-purple-500"></i>Caisse Destination
                                                <span class="text-xs text-gray-500 font-normal">(pour les virements)</span>
                                            </label>
                                            <select class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-white transition-all duration-200 text-sm font-medium">
                                                <option disabled selected>🎯 Sélectionner la destination</option>
                                                <option value="principale">🟠 Caisse Principale • €2,847.30</option>
                                                <option value="petite">🟡 Petite Caisse • €542.11</option>
                                                <option value="mobile">🔴 Caisse Mobile • €0.00</option>
                                                <option value="banque">🏦 Compte bancaire principal</option>
                                            </select>
                                        </div>

                                        <!-- Montant avec calculateur -->
                                        <div>
                                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                                <i class="fas fa-euro-sign mr-2 text-green-500"></i>Montant
                                            </label>
                                            <div class="relative">
                                                <input type="number" step="0.01" placeholder="0.00" 
                                                       class="w-full px-4 py-3 pr-20 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-white transition-all duration-200 text-lg font-bold text-center">
                                                <div class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 font-bold">EUR</div>
                                            </div>
                                            <div class="mt-2 flex gap-2">
                                                <button type="button" class="px-3 py-1 bg-gray-100 hover:bg-gray-200 rounded-lg text-xs font-medium transition-colors">+€50</button>
                                                <button type="button" class="px-3 py-1 bg-gray-100 hover:bg-gray-200 rounded-lg text-xs font-medium transition-colors">+€100</button>
                                                <button type="button" class="px-3 py-1 bg-gray-100 hover:bg-gray-200 rounded-lg text-xs font-medium transition-colors">+€500</button>
                                                <button type="button" class="px-3 py-1 bg-blue-100 hover:bg-blue-200 text-blue-600 rounded-lg text-xs font-medium transition-colors">Solde complet</button>
                                            </div>
                                        </div>

                                        <!-- Description -->
                                        <div>
                                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                                <i class="fas fa-comment-alt mr-2 text-indigo-500"></i>Description
                                            </label>
                                            <textarea rows="3" placeholder="Décrivez le motif de ce mouvement..." 
                                                      class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-white transition-all duration-200 text-sm resize-none"></textarea>
                                        </div>

                                        <!-- Référence -->
                                        <div>
                                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                                <i class="fas fa-hashtag mr-2 text-pink-500"></i>Référence / Justificatif
                                            </label>
                                            <input type="text" placeholder="N° facture, bon de commande, référence..." 
                                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-white transition-all duration-200 text-sm font-medium">
                                        </div>

                                        <!-- Actions -->
                                        <div class="flex gap-3 pt-4">
                                            <button class="flex-1 bg-gradient-to-r from-orange-500 to-orange-600 text-white px-6 py-4 rounded-xl font-bold hover:from-orange-600 hover:to-orange-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                                                <i class="fas fa-check mr-2"></i>Valider le Mouvement
                                            </button>
                                            <button class="px-6 py-4 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors font-medium">
                                                <i class="fas fa-times"></i>
                                            </button>
                                            <button class="px-6 py-4 bg-blue-100 text-blue-600 rounded-xl hover:bg-blue-200 transition-colors font-medium">
                                                <i class="fas fa-save"></i>
                                            </button>
                                        </div>

                                        <!-- Aide contextuelle -->
                                        <div class="bg-orange-50 border border-orange-200 rounded-xl p-4 mt-4">
                                            <div class="flex items-start space-x-3">
                                                <i class="fas fa-lightbulb text-orange-500 mt-1"></i>
                                                <div>
                                                    <h6 class="text-sm font-bold text-orange-700 mb-1">Aide rapide</h6>
                                                    <p class="text-xs text-orange-600">Les mouvements sont automatiquement validés. Pour les montants > €1000, une confirmation supplémentaire sera demandée.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Dashboard analytique et mouvements -->
                            <div class="xl:col-span-3 space-y-8">
                                <!-- Mouvements récents améliorés -->
                                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                                    <div class="flex justify-between items-center mb-6">
                                        <h5 class="text-xl font-bold text-gray-800">
                                            <i class="fas fa-history mr-3 text-orange-600"></i>Flux de Mouvements en Temps Réel
                                        </h5>
                                        <div class="flex items-center space-x-2">
                                            <div class="text-sm bg-green-100 text-green-600 px-3 py-1 rounded-full font-medium">
                                                <i class="fas fa-circle mr-1 animate-pulse"></i>Live
                                            </div>
                                            <button class="text-sm text-orange-600 hover:text-orange-800 font-medium px-3 py-1 hover:bg-orange-50 rounded-lg transition-colors">Historique complet</button>
                                        </div>
                                    </div>
                                    
                                    <div class="space-y-4">
                                        <!-- Mouvement 1 - Amélioré -->
                                        <div class="group flex items-center justify-between p-5 bg-gradient-to-r from-green-50 to-green-100 rounded-xl border border-green-200 hover:shadow-md transition-all duration-200 hover:-translate-y-1">
                                            <div class="flex items-center space-x-4">
                                                <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform">
                                                    <i class="fas fa-arrow-up text-xl"></i>
                                                </div>
                                                <div>
                                                    <p class="font-bold text-gray-800 text-lg">Vente produits - Client ABC Corp</p>
                                                    <div class="flex items-center space-x-3 text-sm text-gray-600 mt-1">
                                                        <span class="flex items-center">
                                                            <i class="fas fa-cash-register mr-1 text-orange-500"></i>Caisse Principale
                                                        </span>
                                                        <span class="flex items-center">
                                                            <i class="fas fa-clock mr-1 text-blue-500"></i>16/10/2025 09:45
                                                        </span>
                                                        <span class="flex items-center">
                                                            <i class="fas fa-user mr-1 text-purple-500"></i>Marie D.
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-2xl font-black text-green-600">+€234.50</p>
                                                <div class="text-xs text-gray-500 mt-1">
                                                    <span class="bg-gray-100 px-2 py-1 rounded-md font-mono">FACT-2025-001</span>
                                                </div>
                                                <div class="text-xs text-green-600 mt-1 font-medium">✓ Validé • CB</div>
                                            </div>
                                        </div>
                                        
                                        <!-- Mouvement 2 - Amélioré -->
                                        <div class="group flex items-center justify-between p-5 bg-gradient-to-r from-red-50 to-red-100 rounded-xl border border-red-200 hover:shadow-md transition-all duration-200 hover:-translate-y-1">
                                            <div class="flex items-center space-x-4">
                                                <div class="w-14 h-14 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform">
                                                    <i class="fas fa-arrow-down text-xl"></i>
                                                </div>
                                                <div>
                                                    <p class="font-bold text-gray-800 text-lg">Achat fournitures bureau</p>
                                                    <div class="flex items-center space-x-3 text-sm text-gray-600 mt-1">
                                                        <span class="flex items-center">
                                                            <i class="fas fa-coins mr-1 text-amber-500"></i>Petite Caisse
                                                        </span>
                                                        <span class="flex items-center">
                                                            <i class="fas fa-clock mr-1 text-blue-500"></i>15/10/2025 14:22
                                                        </span>
                                                        <span class="flex items-center">
                                                            <i class="fas fa-user mr-1 text-purple-500"></i>Jean L.
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-2xl font-black text-red-600">-€67.89</p>
                                                <div class="text-xs text-gray-500 mt-1">
                                                    <span class="bg-gray-100 px-2 py-1 rounded-md font-mono">BON-2025-045</span>
                                                </div>
                                                <div class="text-xs text-red-600 mt-1 font-medium">✓ Validé • Espèces</div>
                                            </div>
                                        </div>

                                        <!-- Mouvement 3 - Amélioré -->
                                        <div class="group flex items-center justify-between p-5 bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl border border-blue-200 hover:shadow-md transition-all duration-200 hover:-translate-y-1">
                                            <div class="flex items-center space-x-4">
                                                <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform">
                                                    <i class="fas fa-exchange-alt text-xl"></i>
                                                </div>
                                                <div>
                                                    <p class="font-bold text-gray-800 text-lg">Remise en banque journalière</p>
                                                    <div class="flex items-center space-x-3 text-sm text-gray-600 mt-1">
                                                        <span class="flex items-center">
                                                            <i class="fas fa-university mr-1 text-blue-500"></i>Vers Banque
                                                        </span>
                                                        <span class="flex items-center">
                                                            <i class="fas fa-clock mr-1 text-blue-500"></i>14/10/2025 16:30
                                                        </span>
                                                        <span class="flex items-center">
                                                            <i class="fas fa-robot mr-1 text-gray-500"></i>Auto
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-2xl font-black text-blue-600">-€1,000.00</p>
                                                <div class="text-xs text-gray-500 mt-1">
                                                    <span class="bg-gray-100 px-2 py-1 rounded-md font-mono">VIR-2025-012</span>
                                                </div>
                                                <div class="text-xs text-blue-600 mt-1 font-medium">✓ Traité • Virement</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tableau de bord analytique du jour -->
                                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                                    <div class="flex items-center justify-between mb-6">
                                        <h5 class="text-xl font-bold text-gray-800">
                                            <i class="fas fa-chart-pie mr-3 text-orange-600"></i>Analytics & Performance du Jour
                                        </h5>
                                        <div class="text-sm text-gray-500">
                                            <i class="fas fa-calendar-day mr-1"></i>16 Octobre 2025
                                        </div>
                                    </div>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                                        <!-- Encaissements -->
                                        <div class="text-center p-6 bg-gradient-to-br from-green-50 to-green-100 rounded-2xl border border-green-200">
                                            <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl mx-auto mb-4 flex items-center justify-center shadow-lg">
                                                <i class="fas fa-plus text-white text-2xl"></i>
                                            </div>
                                            <div class="text-3xl font-black text-green-600 mb-1">€847.30</div>
                                            <div class="text-sm font-bold text-green-700 mb-2">Encaissements</div>
                                            <div class="text-xs text-gray-600">
                                                <span class="bg-green-200 text-green-800 px-2 py-1 rounded-full font-medium">8 opérations</span>
                                            </div>
                                            <div class="text-xs text-green-600 mt-2">↗ +12% vs hier</div>
                                        </div>

                                        <!-- Décaissements -->
                                        <div class="text-center p-6 bg-gradient-to-br from-red-50 to-red-100 rounded-2xl border border-red-200">
                                            <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-red-600 rounded-2xl mx-auto mb-4 flex items-center justify-center shadow-lg">
                                                <i class="fas fa-minus text-white text-2xl"></i>
                                            </div>
                                            <div class="text-3xl font-black text-red-600 mb-1">€125.60</div>
                                            <div class="text-sm font-bold text-red-700 mb-2">Décaissements</div>
                                            <div class="text-xs text-gray-600">
                                                <span class="bg-red-200 text-red-800 px-2 py-1 rounded-full font-medium">3 opérations</span>
                                            </div>
                                            <div class="text-xs text-red-600 mt-2">↘ -5% vs hier</div>
                                        </div>

                                        <!-- Solde Net -->
                                        <div class="text-center p-6 bg-gradient-to-br from-orange-50 to-orange-100 rounded-2xl border border-orange-200">
                                            <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl mx-auto mb-4 flex items-center justify-center shadow-lg">
                                                <i class="fas fa-calculator text-white text-2xl"></i>
                                            </div>
                                            <div class="text-3xl font-black text-orange-600 mb-1">€721.70</div>
                                            <div class="text-sm font-bold text-orange-700 mb-2">Solde Net</div>
                                            <div class="text-xs text-gray-600">
                                                <span class="bg-orange-200 text-orange-800 px-2 py-1 rounded-full font-medium">Variation</span>
                                            </div>
                                            <div class="text-xs text-orange-600 mt-2">↗ Positif</div>
                                        </div>

                                        <!-- Virements -->
                                        <div class="text-center p-6 bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl border border-blue-200">
                                            <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl mx-auto mb-4 flex items-center justify-center shadow-lg">
                                                <i class="fas fa-exchange-alt text-white text-2xl"></i>
                                            </div>
                                            <div class="text-3xl font-black text-blue-600 mb-1">€1,000</div>
                                            <div class="text-sm font-bold text-blue-700 mb-2">Virements</div>
                                            <div class="text-xs text-gray-600">
                                                <span class="bg-blue-200 text-blue-800 px-2 py-1 rounded-full font-medium">1 opération</span>
                                            </div>
                                            <div class="text-xs text-blue-600 mt-2">🏦 Vers banque</div>
                                        </div>
                                    </div>

                                    <!-- Graphiques et indicateurs supplémentaires -->
                                    <div class="mt-6 pt-6 border-t border-gray-200">
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                            <div class="text-center p-4 bg-gray-50 rounded-xl">
                                                <div class="text-lg font-bold text-gray-800">15.2%</div>
                                                <div class="text-sm text-gray-600">Taux de rotation</div>
                                            </div>
                                            <div class="text-center p-4 bg-gray-50 rounded-xl">
                                                <div class="text-lg font-bold text-gray-800">€109.64</div>
                                                <div class="text-sm text-gray-600">Montant moyen</div>
                                            </div>
                                            <div class="text-center p-4 bg-gray-50 rounded-xl">
                                                <div class="text-lg font-bold text-gray-800">2h 15m</div>
                                                <div class="text-sm text-gray-600">Temps entre ops</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contenu Onglet Rapports -->
                    <div id="caisse-rapports-content" class="tab-content">
                        <!-- Header -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
                            <div class="mb-6">
                                <h4 class="text-xl font-bold text-gray-800 mb-2">
                                    <i class="fas fa-chart-bar mr-2 text-orange-600"></i>Rapports et Analyses de Caisse
                                </h4>
                                <p class="text-gray-600">Générez des rapports détaillés et analysez les performances de vos caisses</p>
                            </div>

                            <!-- Types de rapports rapides -->
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <button class="p-4 bg-blue-50 rounded-lg border border-blue-200 hover:bg-blue-100 transition-colors">
                                    <i class="fas fa-file-alt text-2xl text-blue-600 mb-2"></i>
                                    <div class="text-sm font-semibold text-blue-800">Situation Journalière</div>
                                </button>
                                <button class="p-4 bg-green-50 rounded-lg border border-green-200 hover:bg-green-100 transition-colors">
                                    <i class="fas fa-calendar-week text-2xl text-green-600 mb-2"></i>
                                    <div class="text-sm font-semibold text-green-800">Rapport Hebdomadaire</div>
                                </button>
                                <button class="p-4 bg-purple-50 rounded-lg border border-purple-200 hover:bg-purple-100 transition-colors">
                                    <i class="fas fa-calendar-alt text-2xl text-purple-600 mb-2"></i>
                                    <div class="text-sm font-semibold text-purple-800">Rapport Mensuel</div>
                                </button>
                                <button class="p-4 bg-orange-50 rounded-lg border border-orange-200 hover:bg-orange-100 transition-colors">
                                    <i class="fas fa-cog text-2xl text-orange-600 mb-2"></i>
                                    <div class="text-sm font-semibold text-orange-800">Rapport Personnalisé</div>
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                            <!-- Configuration du rapport -->
                            <div class="xl:col-span-1">
                                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                                    <h5 class="text-lg font-bold text-gray-800 mb-4">
                                        <i class="fas fa-cogs mr-2 text-orange-600"></i>Configuration du Rapport
                                    </h5>
                                    <div class="space-y-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Type de rapport</label>
                                            <select class="w-full px-3 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-white">
                                                <option>📊 Situation de caisse</option>
                                                <option>📋 Journal de caisse</option>
                                                <option>🔄 Réconciliation bancaire</option>
                                                <option>📈 Analyse des mouvements</option>
                                                <option>💰 Bilan financier</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Période</label>
                                            <select class="w-full px-3 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-white">
                                                <option>📅 Aujourd'hui</option>
                                                <option>📊 Cette semaine</option>
                                                <option>🗓️ Ce mois</option>
                                                <option>🎯 Période personnalisée</option>
                                            </select>
                                        </div>
                                        <div class="grid grid-cols-2 gap-3">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Date début</label>
                                                <input type="date" class="w-full px-3 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-white">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Date fin</label>
                                                <input type="date" class="w-full px-3 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-white">
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Caisses à inclure</label>
                                            <div class="space-y-2">
                                                <label class="flex items-center">
                                                    <input type="checkbox" checked class="rounded border-gray-300 text-orange-600 focus:ring-orange-500">
                                                    <span class="ml-2 text-sm">🟠 Caisse Principale</span>
                                                </label>
                                                <label class="flex items-center">
                                                    <input type="checkbox" checked class="rounded border-gray-300 text-orange-600 focus:ring-orange-500">
                                                    <span class="ml-2 text-sm">🟡 Petite Caisse</span>
                                                </label>
                                                <label class="flex items-center">
                                                    <input type="checkbox" class="rounded border-gray-300 text-orange-600 focus:ring-orange-500">
                                                    <span class="ml-2 text-sm">🔴 Caisse Mobile</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="space-y-3">
                                            <button class="w-full btn-modern btn-accent-modern px-4 py-2.5">
                                                <i class="fas fa-chart-bar mr-2"></i>Générer le Rapport
                                            </button>
                                            <div class="grid grid-cols-2 gap-2">
                                                <button class="btn-modern bg-red-500 text-white px-4 py-2 hover:bg-red-600">
                                                    <i class="fas fa-file-pdf mr-1"></i>PDF
                                                </button>
                                                <button class="btn-modern bg-green-500 text-white px-4 py-2 hover:bg-green-600">
                                                    <i class="fas fa-file-excel mr-1"></i>Excel
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Statistiques et visualisations -->
                            <div class="xl:col-span-2 space-y-6">
                                <!-- Statistiques principales -->
                                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                                    <h5 class="text-lg font-bold text-gray-800 mb-4">
                                        <i class="fas fa-chart-pie mr-2 text-orange-600"></i>Statistiques Principales
                                    </h5>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div class="p-4 bg-gradient-to-br from-orange-50 to-orange-100 rounded-lg border border-orange-200">
                                            <div class="flex justify-between items-center">
                                                <div>
                                                    <p class="text-sm font-medium text-orange-700">Solde Total Caisses</p>
                                                    <p class="text-2xl font-bold text-orange-600">€3,389.41</p>
                                                </div>
                                                <div class="w-12 h-12 bg-orange-200 rounded-lg flex items-center justify-center">
                                                    <i class="fas fa-coins text-orange-600 text-xl"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="p-4 bg-gradient-to-br from-green-50 to-green-100 rounded-lg border border-green-200">
                                            <div class="flex justify-between items-center">
                                                <div>
                                                    <p class="text-sm font-medium text-green-700">Encaissements du mois</p>
                                                    <p class="text-2xl font-bold text-green-600">€12,459.80</p>
                                                </div>
                                                <div class="w-12 h-12 bg-green-200 rounded-lg flex items-center justify-center">
                                                    <i class="fas fa-arrow-up text-green-600 text-xl"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="p-4 bg-gradient-to-br from-red-50 to-red-100 rounded-lg border border-red-200">
                                            <div class="flex justify-between items-center">
                                                <div>
                                                    <p class="text-sm font-medium text-red-700">Décaissements du mois</p>
                                                    <p class="text-2xl font-bold text-red-600">€9,070.39</p>
                                                </div>
                                                <div class="w-12 h-12 bg-red-200 rounded-lg flex items-center justify-center">
                                                    <i class="fas fa-arrow-down text-red-600 text-xl"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="p-4 bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg border border-blue-200">
                                            <div class="flex justify-between items-center">
                                                <div>
                                                    <p class="text-sm font-medium text-blue-700">Nombre d'opérations</p>
                                                    <p class="text-2xl font-bold text-blue-600">342</p>
                                                </div>
                                                <div class="w-12 h-12 bg-blue-200 rounded-lg flex items-center justify-center">
                                                    <i class="fas fa-list text-blue-600 text-xl"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Répartition par caisse -->
                                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                                    <h5 class="text-lg font-bold text-gray-800 mb-4">
                                        <i class="fas fa-chart-donut mr-2 text-orange-600"></i>Répartition par Caisse
                                    </h5>
                                    <div class="space-y-4">
                                        <div class="flex items-center justify-between p-3 bg-orange-50 rounded-lg">
                                            <div class="flex items-center">
                                                <div class="w-4 h-4 bg-orange-500 rounded-full mr-3"></div>
                                                <span class="font-medium text-gray-800">Caisse Principale</span>
                                            </div>
                                            <div class="text-right">
                                                <span class="font-bold text-orange-600">€2,847.30</span>
                                                <div class="text-xs text-gray-500">84.0%</div>
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-between p-3 bg-amber-50 rounded-lg">
                                            <div class="flex items-center">
                                                <div class="w-4 h-4 bg-amber-500 rounded-full mr-3"></div>
                                                <span class="font-medium text-gray-800">Petite Caisse</span>
                                            </div>
                                            <div class="text-right">
                                                <span class="font-bold text-amber-600">€542.11</span>
                                                <div class="text-xs text-gray-500">16.0%</div>
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                            <div class="flex items-center">
                                                <div class="w-4 h-4 bg-gray-400 rounded-full mr-3"></div>
                                                <span class="font-medium text-gray-800">Caisse Mobile</span>
                                            </div>
                                            <div class="text-right">
                                                <span class="font-bold text-gray-500">€0.00</span>
                                                <div class="text-xs text-gray-500">0.0%</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Rapports Section -->
                <div id="rapports-section" class="section" style="display: none;">
                    <h3 class="text-xl font-semibold mb-6">Rapports</h3>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                        <div class="bg-white p-6 rounded-lg shadow">
                            <h4 class="text-lg font-semibold mb-4">Générer un Rapport</h4>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Type de rapport</label>
                                    <select id="rapport-type" class="mt-1 block w-full border rounded-lg px-3 py-2" onchange="togglePeriodeFields()">
                                        <option value="mensuel">Rapport Mensuel</option>
                                        <option value="annuel">Rapport Annuel</option>
                                        <option value="periode">Période Personnalisée</option>
                                    </select>
                                </div>
                                <div id="periode-fields" style="display: none;">
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Date de début</label>
                                            <input type="date" id="rapport-debut" class="mt-1 block w-full border rounded-lg px-3 py-2">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Date de fin</label>
                                            <input type="date" id="rapport-fin" class="mt-1 block w-full border rounded-lg px-3 py-2">
                                        </div>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <button onclick="generateReport()" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">
                                        <i class="fas fa-file-alt mr-2"></i>Générer
                                    </button>
                                    <button onclick="exportToPDF()" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">
                                        <i class="fas fa-file-pdf mr-2"></i>Export PDF
                                    </button>
                                </div>
                                <button onclick="exportToExcel()" class="w-full bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg">
                                    <i class="fas fa-file-excel mr-2"></i>Export Excel
                                </button>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-lg shadow">
                            <h4 class="text-lg font-semibold mb-4">Résumé Actuel</h4>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span>Total Recettes:</span>
                                    <span id="rapport-recettes" class="font-semibold text-green-600">0,00 €</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Total Dépenses:</span>
                                    <span id="rapport-depenses" class="font-semibold text-red-600">0,00 €</span>
                                </div>
                                <div class="flex justify-between border-t pt-3">
                                    <span class="font-semibold">Solde Final:</span>
                                    <span id="rapport-solde" class="font-bold">0,00 €</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Nombre de transactions:</span>
                                    <span id="rapport-nb-transactions">0</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="rapport-details" class="bg-white rounded-lg shadow" style="display: none;">
                        <div class="p-6">
                            <h4 class="text-lg font-semibold mb-4">Détails du Rapport</h4>
                            <div class="overflow-x-auto">
                                <table class="min-w-full table-auto">
                                    <thead>
                                        <tr class="bg-gray-50">
                                            <th class="px-4 py-3 text-left">Date</th>
                                            <th class="px-4 py-3 text-left">Type</th>
                                            <th class="px-4 py-3 text-left">Description</th>
                                            <th class="px-4 py-3 text-left">Compte</th>
                                            <th class="px-4 py-3 text-right">Montant</th>
                                        </tr>
                                    </thead>
                                    <tbody id="rapport-table">
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Parametres Section -->
                <div id="parametres-section" class="section" style="display: none;">
                    <h3 class="text-xl font-semibold mb-6">Paramètres</h3>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="bg-white p-6 rounded-lg shadow">
                            <h4 class="text-lg font-semibold mb-4">Catégories</h4>
                            <div class="mb-4">
                                <div class="flex gap-2 mb-4">
                                    <input type="text" id="new-category" placeholder="Nouvelle catégorie" class="flex-1 border rounded-lg px-3 py-2">
                                    <button onclick="addCategory()" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                                <div id="categories-list" class="space-y-2">
                                    <!-- Categories will be loaded here -->
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-lg shadow">
                            <h4 class="text-lg font-semibold mb-4">Configuration</h4>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Devise</label>
                                    <select id="currency-setting" class="mt-1 block w-full border rounded-lg px-3 py-2">
                                        <option value="EUR">Euro (€)</option>
                                        <option value="USD">Dollar ($)</option>
                                        <option value="GBP">Livre (£)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Nom de l'organisation</label>
                                    <input type="text" id="org-name" placeholder="Nom de l'organisation" class="mt-1 block w-full border rounded-lg px-3 py-2">
                                </div>
                                <button onclick="saveSettings()" class="w-full bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg">
                                    <i class="fas fa-save mr-2"></i>Sauvegarder
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow mt-6">
                        <h4 class="text-lg font-semibold mb-4">Sauvegarde et Restauration</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <button onclick="exportData()" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">
                                <i class="fas fa-download mr-2"></i>Exporter les données
                            </button>
                            <label class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg cursor-pointer text-center">
                                <i class="fas fa-upload mr-2"></i>Importer les données
                                <input type="file" id="import-data" accept=".json" style="display: none;" onchange="importData(event)">
                            </label>
                            <button onclick="clearAllData()" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">
                                <i class="fas fa-trash mr-2"></i>Effacer toutes les données
                            </button>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modals (identiques à l'original) -->
    <!-- Transaction Modal avec Onglets -->
    <div id="transactionModal" class="modal">
        <div class="modal-content" style="max-width: 900px; max-height: 90vh; overflow-y: auto;">
            <div class="modal-header">
                <h3 class="text-lg font-semibold">
                    <i class="fas fa-exchange-alt mr-2 text-blue-600"></i>
                    <span id="transaction-modal-title">Nouvelle Transaction</span>
                </h3>
                <button onclick="closeTransactionModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <!-- Navigation des onglets -->
                <div class="border-b border-gray-200 mb-6">
                    <nav class="-mb-px flex space-x-8">
                        <button onclick="switchTransactionTab('main')" id="tab-main" 
                                class="transaction-tab-button active whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                            <i class="fas fa-info-circle mr-2"></i>Informations principales
                        </button>
                        <button onclick="switchTransactionTab('commercial')" id="tab-commercial" 
                                class="transaction-tab-button whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                            <i class="fas fa-handshake mr-2"></i>Informations commerciales
                        </button>
                        <button onclick="switchTransactionTab('banking')" id="tab-banking" 
                                class="transaction-tab-button whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                            <i class="fas fa-university mr-2"></i>Informations bancaires
                        </button>
                        <button onclick="switchTransactionTab('management')" id="tab-management" 
                                class="transaction-tab-button whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                            <i class="fas fa-cogs mr-2"></i>Gestion et actions
                        </button>
                        <button onclick="switchTransactionTab('documents')" id="tab-documents" 
                                class="transaction-tab-button whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                            <i class="fas fa-paperclip mr-2"></i>Documents
                        </button>
                    </nav>
                </div>

                <form id="transactionForm">
                    <!-- Onglet 1: Informations principales -->
                    <div id="tab-content-main" class="transaction-tab-content">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Type d'opération *</label>
                                <select id="transaction-type" required class="mt-1 block w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Sélectionner le type</option>
                                    <option value="recette">💰 Recette (Encaissement)</option>
                                    <option value="depense">💸 Dépense (Décaissement)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Compte *</label>
                                <select id="transaction-account" required class="mt-1 block w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Sélectionner le compte</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Montant (€) *</label>
                                <input type="number" id="transaction-amount" step="0.01" min="0" required 
                                       class="mt-1 block w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                       placeholder="0.00">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Date de l'opération *</label>
                                <input type="date" id="transaction-date" required 
                                       class="mt-1 block w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Mode de paiement</label>
                                <select id="transaction-payment-method" class="mt-1 block w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Sélectionner le mode</option>
                                    <option value="especes">💵 Espèces</option>
                                    <option value="cheque">🏦 Chèque</option>
                                    <option value="virement">💳 Virement</option>
                                    <option value="carte">💳 Carte bancaire</option>
                                    <option value="paypal">🅿️ PayPal</option>
                                    <option value="autre">📄 Autre</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Référence</label>
                                <input type="text" id="transaction-reference" 
                                       class="mt-1 block w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                       placeholder="N° chèque, N° virement, N° facture...">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Description *</label>
                                <input type="text" id="transaction-description" required 
                                       class="mt-1 block w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                       placeholder="Description de l'opération">
                            </div>
                            <div class="md:col-span-2">
                                <div class="flex items-center">
                                    <input type="checkbox" id="transaction-tiers-enabled" class="mr-2">
                                    <label class="block text-sm font-medium text-gray-700">Activer la liaison avec un tiers</label>
                                </div>
                                <select id="transaction-tiers" disabled class="mt-2 block w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-gray-100">
                                    <option value="">Sélectionner un tiers</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Onglet 2: Informations commerciales -->
                    <div id="tab-content-commercial" class="transaction-tab-content hidden">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Catégorie</label>
                                <select id="transaction-category" class="mt-1 block w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Aucune catégorie</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Vendeur / Responsable</label>
                                <input type="text" id="transaction-seller" 
                                       class="mt-1 block w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                       placeholder="Nom du vendeur ou responsable">
                            </div>
                            <div class="md:col-span-2">
                                <div class="flex items-center mb-2">
                                    <input type="checkbox" id="transaction-due-date-enabled" class="mr-2">
                                    <label class="block text-sm font-medium text-gray-700">Définir une échéance</label>
                                </div>
                                <input type="date" id="transaction-due-date" disabled 
                                       class="mt-1 block w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-gray-100">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Notes commerciales</label>
                                <textarea id="transaction-commercial-notes" rows="3" 
                                          class="mt-1 block w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                          placeholder="Conditions commerciales, remarques..."></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Onglet 3: Informations bancaires -->
                    <div id="tab-content-banking" class="transaction-tab-content hidden">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">État bancaire</label>
                                <select id="transaction-bank-status" class="mt-1 block w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="en_attente">⏳ En attente</option>
                                    <option value="valide">✅ Validé</option>
                                    <option value="rejete">❌ Rejeté</option>
                                    <option value="annule">🚫 Annulé</option>
                                    <option value="en_cours">🔄 En cours</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Date de valeur</label>
                                <input type="date" id="transaction-value-date" 
                                       class="mt-1 block w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                       title="Date de comptabilisation effective">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Notes bancaires</label>
                                <textarea id="transaction-banking-notes" rows="3" 
                                          class="mt-1 block w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                          placeholder="Informations de suivi bancaire..."></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Onglet 4: Gestion et actions -->
                    <div id="tab-content-management" class="transaction-tab-content hidden">
                        <div class="space-y-6">
                            <!-- Indicateur d'état visuel -->
                            <div class="bg-gray-50 p-4 rounded-lg border">
                                <h4 class="text-lg font-semibold text-gray-800 mb-3">
                                    <i class="fas fa-chart-line mr-2"></i>État de la transaction
                                </h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div class="text-center">
                                        <div id="status-indicator" class="inline-block w-4 h-4 rounded-full bg-orange-400 mb-2"></div>
                                        <p class="text-sm font-medium">État : <span id="status-text">En cours de saisie</span></p>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-lg font-bold text-blue-600" id="amount-display">0,00 €</div>
                                        <p class="text-sm text-gray-600">Montant</p>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-lg font-bold text-green-600" id="balance-impact">+0,00 €</div>
                                        <p class="text-sm text-gray-600">Impact sur le solde</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Récapitulatif -->
                            <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                                <h4 class="text-lg font-semibold text-blue-800 mb-3">
                                    <i class="fas fa-clipboard-list mr-2"></i>Récapitulatif de l'opération
                                </h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                                    <div><strong>Type :</strong> <span id="recap-type">-</span></div>
                                    <div><strong>Compte :</strong> <span id="recap-account">-</span></div>
                                    <div><strong>Montant :</strong> <span id="recap-amount">-</span></div>
                                    <div><strong>Date :</strong> <span id="recap-date">-</span></div>
                                    <div><strong>Référence :</strong> <span id="recap-reference">-</span></div>
                                    <div><strong>Catégorie :</strong> <span id="recap-category">-</span></div>
                                </div>
                            </div>

                            <!-- Zone d'actions supplémentaires -->
                            <div class="bg-gray-50 p-4 rounded-lg border">
                                <h4 class="text-lg font-semibold text-gray-800 mb-3">
                                    <i class="fas fa-tools mr-2"></i>Actions supplémentaires
                                </h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <button type="button" onclick="duplicateTransaction()" 
                                            class="flex items-center justify-center px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                                        <i class="fas fa-copy mr-2"></i>Dupliquer cette transaction
                                    </button>
                                    <button type="button" onclick="scheduleTransaction()" 
                                            class="flex items-center justify-center px-4 py-2 bg-purple-500 text-white rounded-lg hover:bg-purple-600">
                                        <i class="fas fa-calendar-alt mr-2"></i>Programmer une récurrence
                                    </button>
                                </div>
                            </div>

                            <!-- Notes générales -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Notes générales et commentaires</label>
                                <textarea id="transaction-notes" rows="4" 
                                          class="mt-1 block w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                          placeholder="Notes additionnelles, commentaires, instructions spéciales..."></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Onglet 5: Documents et Pièces Jointes -->
                    <div id="tab-content-documents" class="transaction-tab-content hidden">
                        <div class="space-y-6">
                            <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                                <h4 class="text-lg font-semibold text-blue-800 mb-3">
                                    <i class="fas fa-file-upload mr-2"></i>Gestion des Documents
                                </h4>
                                <p class="text-blue-700 text-sm mb-4">
                                    Joignez vos justificatifs : factures, reçus, chèques scannés, contrats, etc.
                                </p>
                            </div>

                            <!-- Zone d'upload principal -->
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-400 transition-colors">
                                <div class="space-y-3">
                                    <i class="fas fa-cloud-upload-alt text-4xl text-gray-400"></i>
                                    <h5 class="text-lg font-medium text-gray-700">Ajouter des documents</h5>
                                    <p class="text-gray-500">Glissez-déposez vos fichiers ici ou cliquez pour sélectionner</p>
                                    <input type="file" id="transaction-documents" multiple 
                                           accept=".pdf,.jpg,.jpeg,.png,.gif,.doc,.docx,.xls,.xlsx,.txt"
                                           class="hidden"
                                           onchange="handleDocumentUpload(this)">
                                    <button type="button" onclick="document.getElementById('transaction-documents').click()" 
                                            class="inline-flex items-center px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
                                        <i class="fas fa-plus mr-2"></i>Sélectionner des fichiers
                                    </button>
                                </div>
                                <div class="mt-3 text-xs text-gray-400">
                                    Formats acceptés : PDF, Images (JPG, PNG, GIF), Documents Office, TXT<br>
                                    Taille maximum : 10 MB par fichier
                                </div>
                            </div>

                            <!-- Liste des documents ajoutés -->
                            <div id="documents-list" class="space-y-3">
                                <h5 class="text-lg font-medium text-gray-700 border-b pb-2">
                                    <i class="fas fa-list mr-2"></i>Documents attachés
                                </h5>
                                <div id="documents-container" class="space-y-2">
                                    <!-- Les documents seront ajoutés dynamiquement ici -->
                                    <div class="text-gray-500 text-center py-4 italic" id="no-documents-message">
                                        Aucun document attaché pour le moment
                                    </div>
                                </div>
                            </div>

                            <!-- Modèle de document (caché, utilisé par JavaScript) -->
                            <template id="document-item-template">
                                <div class="document-item bg-white border rounded-lg p-4 shadow-sm">
                                    <div class="flex items-start justify-between">
                                        <div class="flex items-start space-x-3 flex-1">
                                            <div class="document-icon text-2xl"></div>
                                            <div class="flex-1 min-w-0">
                                                <div class="flex items-center space-x-2 mb-2">
                                                    <input type="text" class="document-name flex-1 border rounded px-2 py-1 text-sm" 
                                                           placeholder="Nom du document (ex: Facture fournisseur)">
                                                    <span class="document-size text-xs text-gray-500"></span>
                                                </div>
                                                <div class="document-filename text-xs text-gray-600 truncate"></div>
                                                <div class="flex items-center space-x-4 mt-2">
                                                    <select class="document-category text-xs border rounded px-2 py-1">
                                                        <option value="">Type de document</option>
                                                        <option value="facture">📄 Facture</option>
                                                        <option value="recu">🧾 Reçu/Ticket</option>
                                                        <option value="cheque">💳 Chèque</option>
                                                        <option value="contrat">📝 Contrat</option>
                                                        <option value="justificatif">📋 Justificatif</option>
                                                        <option value="autre">📎 Autre</option>
                                                    </select>
                                                    <label class="flex items-center text-xs">
                                                        <input type="checkbox" class="document-required mr-1">
                                                        <span class="text-gray-600">Document obligatoire</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-center space-x-2 ml-4">
                                            <button type="button" class="document-preview text-blue-500 hover:text-blue-700" 
                                                    title="Prévisualiser">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button type="button" class="document-download text-green-500 hover:text-green-700" 
                                                    title="Télécharger">
                                                <i class="fas fa-download"></i>
                                            </button>
                                            <button type="button" class="document-remove text-red-500 hover:text-red-700" 
                                                    title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </template>

                            <!-- Statistiques des documents -->
                            <div class="bg-gray-50 p-4 rounded-lg border">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-center">
                                    <div>
                                        <div class="text-lg font-bold text-blue-600" id="documents-count">0</div>
                                        <p class="text-sm text-gray-600">Documents</p>
                                    </div>
                                    <div>
                                        <div class="text-lg font-bold text-green-600" id="documents-size">0 KB</div>
                                        <p class="text-sm text-gray-600">Taille totale</p>
                                    </div>
                                    <div>
                                        <div class="text-lg font-bold text-purple-600" id="required-documents">0</div>
                                        <p class="text-sm text-gray-600">Obligatoires</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Actions rapides -->
                            <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                                <h5 class="text-lg font-medium text-yellow-800 mb-3">
                                    <i class="fas fa-magic mr-2"></i>Actions rapides
                                </h5>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <button type="button" onclick="scanDocument()" 
                                            class="flex items-center justify-center px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">
                                        <i class="fas fa-camera mr-2"></i>Scanner un document
                                    </button>
                                    <button type="button" onclick="importFromEmail()" 
                                            class="flex items-center justify-center px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
                                        <i class="fas fa-envelope mr-2"></i>Importer depuis email
                                    </button>
                                    <button type="button" onclick="compressDocuments()" 
                                            class="flex items-center justify-center px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600">
                                        <i class="fas fa-compress mr-2"></i>Compresser tout
                                    </button>
                                    <button type="button" onclick="exportDocuments()" 
                                            class="flex items-center justify-center px-4 py-2 bg-purple-500 text-white rounded-lg hover:bg-purple-600">
                                        <i class="fas fa-file-export mr-2"></i>Exporter en ZIP
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Boutons d'action -->
                    <div class="flex justify-between items-center gap-2 mt-8 pt-4 border-t border-gray-200">
                        <div class="flex gap-2">
                            <button type="button" onclick="resetTransactionForm()" 
                                    class="px-4 py-2 text-gray-600 border rounded-lg hover:bg-gray-50">
                                <i class="fas fa-undo mr-2"></i>Réinitialiser
                            </button>
                        </div>
                        <div class="flex gap-2">
                            <button type="button" onclick="closeTransactionModal()" 
                                    class="px-4 py-2 text-gray-600 border rounded-lg hover:bg-gray-50">
                                <i class="fas fa-times mr-2"></i>Annuler
                            </button>
                            <button type="button" onclick="saveTransaction(false)" 
                                    class="px-6 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
                                <i class="fas fa-save mr-2"></i>Valider et fermer
                            </button>
                            <button type="button" onclick="saveTransaction(true)" 
                                    class="px-6 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600">
                                <i class="fas fa-plus mr-2"></i>Ajouter et continuer
                            </button>
                </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Transfer Modal -->
    <div id="transferModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="text-lg font-semibold">Virement de Fonds</h3>
                <button onclick="closeTransferModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="transferForm">
                <div class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Compte source *</label>
                            <select id="transfer-from-account" required class="mt-1 block w-full border rounded-lg px-3 py-2">
                                <option value="">Sélectionner le compte source</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Compte destination *</label>
                            <select id="transfer-to-account" required class="mt-1 block w-full border rounded-lg px-3 py-2">
                                <option value="">Sélectionner le compte destination</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Montant (€) *</label>
                        <input type="number" id="transfer-amount" step="0.01" required class="mt-1 block w-full border rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <input type="text" id="transfer-description" placeholder="Virement de fonds" class="mt-1 block w-full border rounded-lg px-3 py-2">
                    </div>
                </div>
                <div class="flex justify-end gap-2 mt-6">
                    <button type="button" onclick="closeTransferModal()" class="px-4 py-2 text-gray-600 border rounded-lg hover:bg-gray-50">
                        Annuler
                    </button>
                    <button type="button" onclick="saveTransfer()" class="px-4 py-2 bg-purple-500 text-white rounded-lg hover:bg-purple-600">
                        Effectuer le virement
                    </button>
                </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Account Modal -->
    <div id="accountModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="accountModalTitle" class="text-lg font-semibold">Nouveau Compte</h3>
                <button onclick="closeAccountModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="accountForm">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nom *</label>
                        <input type="text" id="account-name" required class="mt-1 block w-full border rounded-lg px-3 py-2">
                    </div>
                    <div id="bank-field" style="display: none;">
                        <label class="block text-sm font-medium text-gray-700">Banque</label>
                        <input type="text" id="account-bank" class="mt-1 block w-full border rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Solde initial (€)</label>
                        <input type="number" id="account-balance" step="0.01" value="0" class="mt-1 block w-full border rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea id="account-description" rows="3" class="mt-1 block w-full border rounded-lg px-3 py-2"></textarea>
                    </div>
                </div>
                <div class="flex justify-end gap-2 mt-6">
                    <button type="button" onclick="closeAccountModal()" class="px-4 py-2 text-gray-600 border rounded-lg hover:bg-gray-50">
                        Annuler
                    </button>
                    <button type="button" onclick="saveAccount()" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
                        Enregistrer
                    </button>
                </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Tiers Modal -->
    <div id="tiersModal" class="modal">
        <div class="modal-content" style="max-width: 900px; max-height: 90vh; overflow-y: auto;">
            <div class="modal-header">
                <h3 id="tiersModalTitle" class="text-lg font-semibold">Nouveau Tiers</h3>
                <button onclick="closeTiersModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <!-- Onglets Navigation -->
                <div class="border-b border-gray-200 mb-4">
                    <nav class="flex space-x-6">
                        <button onclick="switchTiersTab('identite')" id="tab-identite" class="tiers-tab py-2 px-1 border-b-2 border-blue-500 text-blue-600 font-medium text-sm">
                            🧾 Identité
                        </button>
                        <button onclick="switchTiersTab('generales')" id="tab-generales" class="tiers-tab py-2 px-1 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 font-medium text-sm">
                            🏠 Infos générales
                        </button>
                        <button onclick="switchTiersTab('contact')" id="tab-contact" class="tiers-tab py-2 px-1 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 font-medium text-sm">
                            👤 Contact
                        </button>
                        <button onclick="switchTiersTab('legal')" id="tab-legal" class="tiers-tab py-2 px-1 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 font-medium text-sm">
                            💼 Légal
                        </button>
                        <button onclick="switchTiersTab('compta')" id="tab-compta" class="tiers-tab py-2 px-1 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 font-medium text-sm">
                            💳 Comptabilité
                        </button>
                        <button onclick="switchTiersTab('dates')" id="tab-dates" class="tiers-tab py-2 px-1 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 font-medium text-sm">
                            🗓️ Dates
                        </button>
                        <button onclick="switchTiersTab('autres')" id="tab-autres" class="tiers-tab py-2 px-1 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 font-medium text-sm">
                            📝 Autres
                        </button>
                    </nav>
                </div>

                <form id="tiersForm">
                    <!-- Onglet 1: Identité -->
                    <div id="content-identite" class="tiers-tab-content">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Code client</label>
                                <input type="text" id="tiers-code" class="mt-1 block w-full border rounded-lg px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Famille</label>
                                <input type="text" id="tiers-famille" class="mt-1 block w-full border rounded-lg px-3 py-2">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Raison sociale / Nom complet *</label>
                                <input type="text" id="tiers-raison-sociale" required class="mt-1 block w-full border rounded-lg px-3 py-2">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Adresse principale</label>
                                <textarea id="tiers-adresse" rows="3" class="mt-1 block w-full border rounded-lg px-3 py-2"></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Téléphone principal</label>
                                <input type="tel" id="tiers-telephone" class="mt-1 block w-full border rounded-lg px-3 py-2">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Note interne</label>
                                <textarea id="tiers-note-interne" rows="3" class="mt-1 block w-full border rounded-lg px-3 py-2"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Onglet 2: Informations générales -->
                    <div id="content-generales" class="tiers-tab-content hidden">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Référence</label>
                                <input type="text" id="tiers-reference" class="mt-1 block w-full border rounded-lg px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Type de client</label>
                                <select id="tiers-type" class="mt-1 block w-full border rounded-lg px-3 py-2">
                                    <option value="">Sélectionner...</option>
                                    <option value="particulier">Particulier</option>
                                    <option value="societe">Société</option>
                                    <option value="fournisseur">Fournisseur</option>
                                    <option value="autre">Autre</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Statut</label>
                                <select id="tiers-statut" class="mt-1 block w-full border rounded-lg px-3 py-2">
                                    <option value="actif">Actif</option>
                                    <option value="bloque">Bloqué</option>
                                    <option value="special">Spécial</option>
                                    <option value="groupe">Groupe</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Code postal</label>
                                <input type="text" id="tiers-code-postal" class="mt-1 block w-full border rounded-lg px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Ville</label>
                                <input type="text" id="tiers-ville" class="mt-1 block w-full border rounded-lg px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Wilaya / Région</label>
                                <input type="text" id="tiers-wilaya" class="mt-1 block w-full border rounded-lg px-3 py-2">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Adresse de livraison</label>
                                <textarea id="tiers-adresse-livraison" rows="3" class="mt-1 block w-full border rounded-lg px-3 py-2"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Onglet 3: Contact -->
                    <div id="content-contact" class="tiers-tab-content hidden">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Correspondant</label>
                                <input type="text" id="tiers-contact" class="mt-1 block w-full border rounded-lg px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Téléphone fixe</label>
                                <input type="tel" id="tiers-telephone-fixe" class="mt-1 block w-full border rounded-lg px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Mobile</label>
                                <input type="tel" id="tiers-mobile" class="mt-1 block w-full border rounded-lg px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Fax</label>
                                <input type="tel" id="tiers-fax" class="mt-1 block w-full border rounded-lg px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">E-mail</label>
                                <input type="email" id="tiers-email" class="mt-1 block w-full border rounded-lg px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Site web</label>
                                <input type="url" id="tiers-site-web" class="mt-1 block w-full border rounded-lg px-3 py-2">
                            </div>
                        </div>
                    </div>

                    <!-- Onglet 4: Informations légales -->
                    <div id="content-legal" class="tiers-tab-content hidden">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Identifiant fiscal</label>
                                <input type="text" id="tiers-identifiant-fiscal" class="mt-1 block w-full border rounded-lg px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">NIS</label>
                                <input type="text" id="tiers-nis" class="mt-1 block w-full border rounded-lg px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Registre du commerce (RC)</label>
                                <input type="text" id="tiers-siret" class="mt-1 block w-full border rounded-lg px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Article d'imposition</label>
                                <input type="text" id="tiers-article-imposition" class="mt-1 block w-full border rounded-lg px-3 py-2">
                            </div>
                        </div>
                    </div>

                    <!-- Onglet 5: Comptabilité -->
                    <div id="content-compta" class="tiers-tab-content hidden">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Code comptable</label>
                                <input type="text" id="tiers-code-comptable" class="mt-1 block w-full border rounded-lg px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Numéro de compte</label>
                                <input type="text" id="tiers-numero-compte" class="mt-1 block w-full border rounded-lg px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">RIB / IBAN</label>
                                <input type="text" id="tiers-rib" class="mt-1 block w-full border rounded-lg px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Solde actuel</label>
                                <input type="number" step="0.01" id="tiers-solde-actuel" class="mt-1 block w-full border rounded-lg px-3 py-2" readonly>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">TVA</label>
                                <select id="tiers-exoneration-tva" class="mt-1 block w-full border rounded-lg px-3 py-2">
                                    <option value="non">Non exonéré</option>
                                    <option value="oui">Exonéré</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Mode de paiement</label>
                                <select id="tiers-mode-paiement" class="mt-1 block w-full border rounded-lg px-3 py-2">
                                    <option value="">Sélectionner...</option>
                                    <option value="especes">Espèces</option>
                                    <option value="cheque">Chèque</option>
                                    <option value="virement">Virement</option>
                                    <option value="carte">Carte bancaire</option>
                                    <option value="autre">Autre</option>
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Conditions d'échéance</label>
                                <input type="text" id="tiers-conditions-echeance" class="mt-1 block w-full border rounded-lg px-3 py-2" placeholder="Ex: 30 jours fin de mois">
                            </div>
                        </div>
                    </div>

                    <!-- Onglet Dates importantes -->
                    <div id="content-dates" class="tiers-tab-content hidden">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Date de création</label>
                                <input type="date" id="tiers-date-creation" class="mt-1 block w-full border rounded-lg px-3 py-2" readonly>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Dernière modification</label>
                                <input type="date" id="tiers-date-modification" class="mt-1 block w-full border rounded-lg px-3 py-2" readonly>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Date 1 (libre)</label>
                                <input type="date" id="tiers-date1" class="mt-1 block w-full border rounded-lg px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Date 2 (libre)</label>
                                <input type="date" id="tiers-date2" class="mt-1 block w-full border rounded-lg px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Date 3 (libre)</label>
                                <input type="date" id="tiers-date3" class="mt-1 block w-full border rounded-lg px-3 py-2">
                            </div>
                        </div>
                    </div>

                    <!-- Onglet Autres informations -->
                    <div id="content-autres" class="tiers-tab-content hidden">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Remarques</label>
                                <textarea id="tiers-notes" rows="4" class="mt-1 block w-full border rounded-lg px-3 py-2"></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Mots-clés</label>
                                <input type="text" id="tiers-mots-cles" class="mt-1 block w-full border rounded-lg px-3 py-2" placeholder="Séparés par des virgules">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Solvabilité</label>
                                <select id="tiers-solvabilite" class="mt-1 block w-full border rounded-lg px-3 py-2">
                                    <option value="">Non évaluée</option>
                                    <option value="excellente">Excellente</option>
                                    <option value="bonne">Bonne</option>
                                    <option value="moyenne">Moyenne</option>
                                    <option value="faible">Faible</option>
                                    <option value="risquee">Risquée</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 mt-6 pt-4 border-t">
                        <button type="button" onclick="closeTiersModal()" class="px-4 py-2 text-gray-600 border rounded-lg hover:bg-gray-50">
                            Annuler
                        </button>
                        <button type="button" onclick="saveTiers()" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
                            Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Opération de Caisse -->
    <div id="caisseOperationModal" class="modal">
        <div class="modal-content" style="max-width: 800px;">
            <div class="modal-header">
                <h3 class="text-lg font-semibold">
                    <i class="fas fa-cash-register mr-2 text-orange-600"></i>Nouvelle Opération de Caisse
                </h3>
                <button onclick="closeCaisseOperationModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="caisseOperationForm">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Caisse *</label>
                            <select id="caisse-operation-caisse" required class="mt-1 block w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                                <option value="">Sélectionner une caisse</option>
                                <option value="caisse_principale">Caisse Principale</option>
                                <option value="petite_caisse">Petite Caisse</option>
                                <option value="caisse_secondaire">Caisse Secondaire</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Type d'opération *</label>
                            <select id="caisse-operation-type" required class="mt-1 block w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                                <option value="">Sélectionner le type</option>
                                <option value="recette">💰 Recette (Encaissement)</option>
                                <option value="depense">💸 Dépense (Décaissement)</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Description *</label>
                            <input type="text" id="caisse-operation-description" required class="mt-1 block w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-orange-500" placeholder="Ex: Vente produits, Achat fournitures...">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Montant (€) *</label>
                            <input type="number" id="caisse-operation-amount" step="0.01" min="0" required class="mt-1 block w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-orange-500" placeholder="0.00">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Date *</label>
                            <input type="date" id="caisse-operation-date" required class="mt-1 block w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Référence</label>
                            <input type="text" id="caisse-operation-reference" class="mt-1 block w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-orange-500" placeholder="N° facture, N° reçu...">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Catégorie</label>
                            <select id="caisse-operation-category" class="mt-1 block w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                                <option value="">Aucune catégorie</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tiers concerné</label>
                            <select id="caisse-operation-tiers" class="mt-1 block w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                                <option value="">Aucun tiers</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Notes / Commentaires</label>
                            <textarea id="caisse-operation-notes" rows="3" class="mt-1 block w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-orange-500" placeholder="Informations complémentaires..."></textarea>
                        </div>
                    </div>
                    
                    <!-- Résumé de l'opération -->
                    <div id="operation-summary" class="mt-6 p-4 bg-orange-50 border border-orange-200 rounded-lg" style="display: none;">
                        <h4 class="text-sm font-semibold text-orange-800 mb-2">
                            <i class="fas fa-info-circle mr-2"></i>Résumé de l'opération
                        </h4>
                        <div class="text-sm text-orange-700">
                            <p><strong>Caisse:</strong> <span id="summary-caisse">-</span></p>
                            <p><strong>Type:</strong> <span id="summary-type">-</span></p>
                            <p><strong>Montant:</strong> <span id="summary-amount">-</span></p>
                            <p><strong>Impact sur le solde:</strong> <span id="summary-impact">-</span></p>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 mt-6" id="caisse-modal-buttons">
                        <button type="button" onclick="closeCaisseOperationModal()" class="px-4 py-2 text-gray-600 border rounded-lg hover:bg-gray-50">
                            Annuler
                        </button>
                        <button type="button" id="caisse-validate-button" onclick="saveCaisseOperation(false)" class="px-4 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600" style="display: inline-block !important; visibility: visible !important; opacity: 1 !important; position: relative !important; z-index: 9999 !important;">
                            <i class="fas fa-save mr-2"></i>Valider et fermer
                        </button>
                        <button type="button" id="caisse-continue-button" onclick="saveCaisseOperation(true)" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600" style="display: inline-block !important;">
                            <i class="fas fa-plus mr-2"></i>Ajouter et continuer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="js/main.js"></script>
</body>
</html>