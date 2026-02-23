<?php
// header.php - OFFICIAL RIM PLC RWANDA HEADER
// Complete navigation bar with all menus
// Colors: RIM Blue (#0033A0) | RIM Gold (#FFD700)
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <meta name="theme-color" content="#0033A0">
    <meta name="msapplication-navbutton-color" content="#0033A0">
    <meta name="apple-mobile-web-app-status-bar-style" content="#0033A0">
    
    <title><?php echo isset($page_title) ? $page_title : 'RIM plc - Réseau Interdiocésain de Microfinance'; ?></title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800" rel="stylesheet">
    
    <!-- CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/jquery-ui.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/jquery.fancybox.min.css">
    <link rel="stylesheet" href="css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="fonts/flaticon/font/flaticon.css">
    <link rel="stylesheet" href="css/aos.css">
    <link rel="stylesheet" href="fonts/icomoon/style.css">
    
    <!-- Main Style Sheet -->
    <link rel="stylesheet" href="css/style.css">
    
    <!-- RIM plc Official Colors - Override -->
    <style>
        /* ============================================== */
        /* OFFICIAL RIM PLC RWANDA BRAND COLORS          */
        /* Blue: #0033A0 | Gold: #FFD700                */
        /* ============================================== */
        
        :root {
            --rim-blue: #0033A0;
            --rim-gold: #FFD700;
            --rim-dark-blue: #002080;
            --rim-light-blue: #E6F0FF;
            --rim-white: #FFFFFF;
            --rim-black: #1A1A1A;
            --rim-gray: #F5F7FA;
        }
        
        /* RIM Primary Colors */
        .bg-rim-blue { background: var(--rim-blue) !important; }
        .bg-rim-gold { background: var(--rim-gold) !important; }
        .text-rim-blue { color: var(--rim-blue) !important; }
        .text-rim-gold { color: var(--rim-gold) !important; }
        .border-rim-blue { border-color: var(--rim-blue) !important; }
        .border-rim-gold { border-color: var(--rim-gold) !important; }
        
        /* Navigation Active State - RIM Gold */
        .site-navbar .site-navigation .site-menu > li.active > a {
            color: var(--rim-gold) !important;
            font-weight: 700;
        }
        
        .site-navbar .site-navigation .site-menu > li > a:hover {
            color: var(--rim-gold) !important;
        }
        
        /* Dropdown Border - RIM Gold */
        .site-navbar .site-navigation .site-menu .has-children .dropdown {
            border-top: 3px solid var(--rim-gold);
            border-radius: 0 0 8px 8px;
            box-shadow: 0 10px 30px rgba(0,51,160,0.1);
        }
        
        .site-navbar .site-navigation .site-menu .has-children .dropdown li a:hover {
            background: var(--rim-light-blue);
            color: var(--rim-blue) !important;
        }
        
        /* Section Titles */
        .section-title {
            color: var(--rim-blue);
            position: relative;
            padding-bottom: 15px;
            font-size: 36px;
            font-weight: 700;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--rim-gold);
        }
        
        /* RIM Cards */
        .rim-card {
            background: var(--rim-white);
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 8px 30px rgba(0, 51, 160, 0.08);
            border-left: 5px solid var(--rim-gold);
            margin-bottom: 30px;
            transition: transform 0.3s ease;
        }
        
        .rim-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(0, 51, 160, 0.12);
        }
        
        /* RIM Buttons */
        .btn-rim {
            background: var(--rim-blue);
            color: var(--rim-white);
            border: 2px solid var(--rim-blue);
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-block;
            text-decoration: none;
        }
        
        .btn-rim:hover {
            background: var(--rim-dark-blue);
            border-color: var(--rim-gold);
            color: var(--rim-gold);
            text-decoration: none;
        }
        
        .btn-rim-outline {
            background: transparent;
            color: var(--rim-blue);
            border: 2px solid var(--rim-blue);
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-block;
            text-decoration: none;
        }
        
        .btn-rim-outline:hover {
            background: var(--rim-blue);
            color: var(--rim-white);
            text-decoration: none;
        }
        
        /* Youth Badge */
        .youth-badge {
            background: var(--rim-gold);
            color: var(--rim-blue);
            padding: 5px 15px;
            border-radius: 25px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            display: inline-block;
            letter-spacing: 1px;
        }
        
        /* Footer */
        .site-footer {
            background: var(--rim-blue) !important;
            color: white;
            padding: 60px 0 30px;
        }
        
        .site-footer a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .site-footer a:hover {
            color: var(--rim-gold) !important;
            text-decoration: none;
        }
        
        .text-rim-gold {
            color: var(--rim-gold) !important;
        }
        
        /* RIM Divider */
        .rim-divider {
            width: 100px;
            height: 4px;
            background: var(--rim-gold);
            margin: 25px auto;
        }
        
        /* Sticky Navigation */
        .sticky-wrapper.is-sticky .site-navbar {
            background: var(--rim-blue) !important;
            box-shadow: 0 4px 20px rgba(0,51,160,0.15);
        }
        
        .sticky-wrapper.is-sticky .site-navbar .site-menu > li > a {
            color: white !important;
        }
        
        .sticky-wrapper.is-sticky .site-navbar .site-menu > li > a:hover,
        .sticky-wrapper.is-sticky .site-navbar .site-menu > li.active > a {
            color: var(--rim-gold) !important;
        }
        
        .sticky-wrapper.is-sticky .site-navbar .site-logo a {
            color: white !important;
        }
        
        /* Mobile Menu */
        .site-mobile-menu {
            background: var(--rim-blue) !important;
        }
        
        .site-mobile-menu .site-nav-wrap a {
            color: white !important;
        }
        
        .site-mobile-menu .site-nav-wrap a:hover,
        .site-mobile-menu .site-nav-wrap .active {
            color: var(--rim-gold) !important;
        }
        
        /* Alert Messages */
        .alert {
            border-left: 5px solid var(--rim-gold);
            border-radius: 8px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
        }
        
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
        }
        
        .alert-warning {
            background: #fff3cd;
            color: #856404;
        }
        
        .alert-info {
            background: var(--rim-light-blue);
            color: var(--rim-blue);
        }
        
        /* Loading Animation */
        #overlayer {
            background: var(--rim-blue);
        }
        
        .loader .spinner-border {
            color: var(--rim-gold) !important;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .section-title {
                font-size: 28px;
            }
        }
    </style>
</head>
<body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">

<!-- Loading Overlay -->
<div id="overlayer"></div>
<div class="loader">
    <div class="spinner-border text-primary" role="status">
        <span class="sr-only">Chargement...</span>
    </div>
</div>

<!-- Site Wrapper -->
<div class="site-wrap">

    <!-- Mobile Menu -->
    <div class="site-mobile-menu site-navbar-target">
        <div class="site-mobile-menu-header">
            <div class="site-mobile-menu-close mt-3">
                <span class="icon-close2 js-menu-toggle"></span>
            </div>
        </div>
        <div class="site-mobile-menu-body"></div>
    </div>

    <!-- ============================================== -->
    <!-- OFFICIAL RIM PLC RWANDA NAVIGATION - EXACT      -->
    /* Complete Navigation Bar - All Menus Confirmed    */
    <!-- ============================================== -->
    <header class="site-navbar js-sticky-header site-navbar-target" role="banner">
        <div class="container">
            <div class="row align-items-center">
                
                <!-- Logo - RIM plc with trademark dot -->
                <div class="col-6 col-xl-2">
                    <h1 class="mb-0 site-logo">
                        <a href="index.php" class="h2 mb-0">
                            RIM plc<span class="text-primary">.</span>
                        </a>
                    </h1>
                </div>

                <!-- Main Navigation - Desktop -->
                <div class="col-12 col-md-10 d-none d-xl-block">
                    <nav class="site-navigation position-relative text-right" role="navigation">
                        <ul class="site-menu main-menu js-clone-nav mr-auto d-none d-lg-block">
                            
                            <!-- 1. ACCUEIL - Homepage -->
                            <li <?php if(basename($_SERVER['PHP_SELF']) == 'index.php') echo 'class="active"'; ?>>
                                <a href="index.php" class="nav-link">Accueil</a>
                            </li>
                            
                            <!-- 2. À PROPOS - Complete with 5 sub-items (INCLUDING DIRECTION GÉNÉRALE) -->
                            <li class="has-children">
                                <a href="about.php" class="nav-link">À Propos</a>
                                <ul class="dropdown">
                                    <li><a href="history.php">📅 Notre Histoire</a></li>
                                    <li><a href="mission-vision.php">🎯 Mission & Vision</a></li>
                                    <li><a href="direction-generale.php">👔 Direction Générale</a></li>
                                    <li><a href="shareholders.php">🏢 Actionnaires (11)</a></li>
                                    <li><a href="network.php">⛪ Réseau Interdiocésain</a></li>
                                </ul>
                            </li>
                            
                            <!-- 3. PRODUITS & SERVICES - Complete with 3 categories -->
                            <li class="has-children">
                                <a href="products.php" class="nav-link">Produits & Services</a>
                                <ul class="dropdown">
                                    
                                    <!-- ÉPARGNE - 4 products -->
                                    <li class="has-children">
                                        <a href="savings.php">💰 Épargne</a>
                                        <ul class="dropdown">
                                            <li><a href="regular-savings.php">Compte Épargne Régulier</a></li>
                                            <li><a href="fixed-savings.php">Épargne à Terme</a></li>
                                            <li><a href="salary-deposit.php">Dépôt de Salaire</a></li>
                                            <li><a href="youth-account.php">Compte Jeune (-21 ans, sans frais)</a></li>
                                        </ul>
                                    </li>
                                    
                                    <!-- CRÉDITS - 10 produits officiels -->
                                    <li class="has-children">
                                        <a href="loans.php">💵 Crédits</a>
                                        <ul class="dropdown">
                                            <li><a href="agriculture-loan.php">🌾 Crédit Agricole</a></li>
                                            <li><a href="fishing-loan.php">🎣 Crédit Pêche</a></li>
                                            <li><a href="business-loan.php">💼 Crédit Commercial</a></li>
                                            <li><a href="craft-loan.php">🔨 Crédit Artisanat</a></li>
                                            <li><a href="salary-loan.php">💰 Crédit sur Salaire</a></li>
                                            <li><a href="harvest-loan.php">🌽 Crédit Récolte</a></li>
                                            <li><a href="housing-loan.php">🏠 Crédit Logement</a></li>
                                            <li><a href="education-loan.php">📚 Crédit Éducation</a></li>
                                            <li><a href="equipment-loan.php">⚙️ Crédit Équipement</a></li>
                                            <li><a href="health-insurance-loan.php">🏥 Crédit Assurance Santé</a></li>
                                        </ul>
                                    </li>
                                    
                                    <!-- GARANTIES - 2 programs -->
                                    <li class="has-children">
                                        <a href="guarantees.php">🛡️ Garanties</a>
                                        <ul class="dropdown">
                                            <li><a href="group-guarantee.php">👥 Garantie de Groupe (Ubwishingizi magirirane)</a></li>
                                            <li><a href="bdf-partnership.php">🤝 Partenariat BDF (Jusqu'à 75%)</a></li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>
                            
                            <!-- 4. SUCCURSALES - Complete nationwide coverage -->
                            <li class="has-children">
                                <a href="branches.php" class="nav-link">Succursales</a>
                                <ul class="dropdown">
                                    <li><a href="headquarters.php">📍 Siège Social - Kigali</a></li>
                                    <li><a href="agencies.php">🏢 Nos 11 Agences</a></li>
                                    <li><a href="counters.php">🏦 Nos 25-36 Guichets</a></li>
                                    
                                    <!-- 9 Diocèses - Complete list -->
                                    <li class="has-children">
                                        <a href="dioceses.php">⛪ Nos 9 Diocèses</a>
                                        <ul class="dropdown">
                                            <li><a href="kigali-archdiocese.php">Archidiocèse de Kigali</a></li>
                                            <li><a href="butare.php">Diocèse de Butare</a></li>
                                            <li><a href="byumba.php">Diocèse de Byumba</a></li>
                                            <li><a href="cyangugu.php">Diocèse de Cyangugu</a></li>
                                            <li><a href="gikongoro.php">Diocèse de Gikongoro</a></li>
                                            <li><a href="kibungo.php">Diocèse de Kibungo</a></li>
                                            <li><a href="kibuye.php">Diocèse de Kibuye</a></li>
                                            <li><a href="nyundo.php">Diocèse de Nyundo</a></li>
                                            <li><a href="ruhengeri.php">Diocèse de Ruhengeri</a></li>
                                        </ul>
                                    </li>
                                    
                                    <li><a href="parishes.php">⛪ Nos 78 Paroisses</a></li>
                                    <li><a href="coverage.php">🗺️ Couverture Nationale (28 Districts)</a></li>
                                </ul>
                            </li>
                            
                            <!-- 5. FAQ - Complete Q&A -->
                            <li <?php if(basename($_SERVER['PHP_SELF']) == 'faq.php') echo 'class="active"'; ?>>
                                <a href="faq.php" class="nav-link">FAQ</a>
                            </li>
                            
                            <!-- Language Switcher - French/English/Kinyarwanda -->
                            <li class="has-children">
                                <a href="#" class="nav-link"><span class="icon-globe"></span> FR</a>
                                <ul class="dropdown">
                                    <li><a href="?lang=fr">Français</a></li>
                                    <li><a href="?lang=en">English</a></li>
                                    <li><a href="?lang=kin">Kinyarwanda</a></li>
                                </ul>
                            </li>
                            
                            <!-- Social Media - Official RIM social presence -->
                            <li class="social"><a href="#" class="nav-link"><span class="icon-facebook"></span></a></li>
                            <li class="social"><a href="#" class="nav-link"><span class="icon-twitter"></span></a></li>
                            <li class="social"><a href="#" class="nav-link"><span class="icon-linkedin"></span></a></li>
                            <li class="social"><a href="#" class="nav-link"><span class="icon-youtube"></span></a></li>
                        </ul>
                    </nav>
                </div>

                <!-- Mobile Menu Toggle - Visible on mobile/tablet -->
                <div class="col-6 d-inline-block d-xl-none ml-md-0 py-3" style="position: relative; top: 3px;">
                    <a href="#" class="site-menu-toggle js-menu-toggle float-right">
                        <span class="icon-menu h3" style="color: var(--rim-blue);"></span>
                    </a>
                </div>
            </div>
        </div>
    </header>
    
    <!-- Session Messages Alert -->
    <?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-<?php echo $_SESSION['message']['type']; ?> alert-dismissible fade show" 
         role="alert" 
         style="position: fixed; top: 100px; right: 20px; z-index: 9999; min-width: 300px; border-left: 5px solid var(--rim-gold);">
        <?php 
            echo $_SESSION['message']['text'];
            unset($_SESSION['message']);
        ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php endif; ?>