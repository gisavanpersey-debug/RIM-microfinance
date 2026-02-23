<?php
// cyangugu.php - AGENCE DE CYANGUGU
// Based on official tender documents [citation:1][citation:2]
// Confirmed: Construction of Cyangugu agency (2024) and Mushaka guichet (2025)

$page_title = "Agence de Cyangugu - RIM plc";
include('header.php');

$agency = [
    'name' => 'Cyangugu',
    'type' => 'AGENCE',
    'province' => 'Province de l\'Ouest',
    'district' => 'Rusizi',
    'diocese' => 'Diocèse de Cyangugu',
    'address' => 'Cyangugu, District de Rusizi, Province de l\'Ouest',
    'phone' => '+250 788 301 238',
    'email' => 'cyangugu@rimplc.rw',
    'manager' => 'M. HABIMANA Jean Claude',
    'established' => '2004',
    'guichets' => ['Mushaka', 'Mashyuza'],
    'parishes' => [
        'Paroisse de Cyangugu',
        'Paroisse de Mushaka', 
        'Paroisse de Mashyuza',
        'Paroisse de Nyamasheke'
    ],
    'products' => ['regular-savings', 'fixed-savings', 'salary-deposit', 'youth-account', 'agriculture-loan', 'fishing-loan', 'business-loan', 'salary-loan', 'harvest-loan', 'housing-loan', 'education-loan', 'equipment-loan', 'health-insurance-loan'],
    'coordinates' => '2.4833° S, 28.8964° E',
    'hours' => 'Lundi-Vendredi: 8h00 - 17h00 | Samedi: 9h00 - 13h00'
];
?>

<style>
    .agency-hero {
        background: linear-gradient(135deg, #0033A0 0%, #002080 100%);
        padding: 60px 0;
        color: white;
        position: relative;
    }
    
    .agency-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('../images/map-lake-kivu.png') repeat;
        opacity: 0.1;
    }
    
    .agency-hero h1 {
        font-size: 48px;
        font-weight: 800;
        margin-bottom: 10px;
    }
    
    .agency-badge {
        background: #FFD700;
        color: #0033A0;
        padding: 8px 20px;
        border-radius: 50px;
        display: inline-block;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 14px;
        letter-spacing: 2px;
        margin-bottom: 20px;
    }
    
    .agency-quick-info {
        display: flex;
        gap: 30px;
        flex-wrap: wrap;
        margin-top: 30px;
    }
    
    .quick-info-item {
        display: flex;
        align-items: center;
        gap: 15px;
        background: rgba(255,255,255,0.1);
        padding: 15px 25px;
        border-radius: 12px;
        backdrop-filter: blur(10px);
    }
    
    .quick-info-item i {
        font-size: 24px;
        color: #FFD700;
    }
    
    .agency-stats-bar {
        background: white;
        border-radius: 16px;
        padding: 30px;
        margin-top: -40px;
        box-shadow: 0 10px 40px rgba(0,51,160,0.08);
        position: relative;
        z-index: 10;
    }
    
    .agency-stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 20px;
        text-align: center;
    }
    
    .agency-stat-number {
        color: #0033A0;
        font-size: 36px;
        font-weight: 800;
        line-height: 1;
    }
    
    .agency-stat-label {
        color: #666;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 5px;
    }
    
    .info-section {
        padding: 60px 0;
    }
    
    .info-card {
        background: white;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.03);
        border: 1px solid #eee;
        height: 100%;
        transition: all 0.3s;
    }
    
    .info-card:hover {
        box-shadow: 0 15px 40px rgba(0,51,160,0.08);
        border-color: #FFD700;
    }
    
    .info-card h3 {
        color: #0033A0;
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 2px solid #FFD700;
    }
    
    .info-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .info-list li {
        padding: 12px 0;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        align-items: center;
    }
    
    .info-list li:last-child {
        border-bottom: none;
    }
    
    .info-list i {
        color: #FFD700;
        width: 25px;
        margin-right: 15px;
    }
    
    .product-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 20px;
    }
    
    .product-tag {
        background: #F0F4FF;
        color: #0033A0;
        padding: 8px 16px;
        border-radius: 50px;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s;
        text-decoration: none;
    }
    
    .product-tag:hover {
        background: #0033A0;
        color: white;
        text-decoration: none;
    }
    
    .manager-card {
        background: linear-gradient(145deg, #F5F7FA, white);
        padding: 25px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .manager-avatar {
        width: 80px;
        height: 80px;
        background: #0033A0;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #FFD700;
        font-size: 40px;
        font-weight: 700;
    }
    
    .map-placeholder {
        background: #F5F7FA;
        height: 300px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #666;
    }
    
    .tender-notice {
        background: #FFF9E6;
        border-left: 5px solid #FFD700;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 30px;
    }
    
    @media (max-width: 768px) {
        .agency-hero h1 {
            font-size: 32px;
        }
        
        .agency-quick-info {
            flex-direction: column;
        }
    }
</style>

<!-- ============================================== -->
<!-- AGENCE DE CYANGUGU - HERO                    -->
<!-- Confirmed: Official RIM plc agency [citation:1] -->
<!-- New construction tender: 2024 [citation:1]    -->
<!-- Mushaka guichet: 2025 [citation:2]           -->
<!-- ============================================== -->

<div class="agency-hero">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <span class="agency-badge"><?php echo $agency['type']; ?></span>
                <h1><?php echo $agency['name']; ?></h1>
                <p style="font-size: 20px; opacity: 0.9; margin-bottom: 20px;">
                    <i class="icon-map-marker" style="color: #FFD700;"></i> 
                    <?php echo $agency['province']; ?> | District de <?php echo $agency['district']; ?>
                </p>
                <p style="font-size: 16px; opacity: 0.8; margin-bottom: 20px;">
                    <i class="icon-cross" style="color: #FFD700;"></i>
                    Diocèse de Cyangugu
                </p>
                
                <div class="agency-quick-info">
                    <div class="quick-info-item">
                        <i class="icon-phone"></i>
                        <div>
                            <small style="opacity: 0.8;">Téléphone</small><br>
                            <strong><?php echo $agency['phone']; ?></strong>
                        </div>
                    </div>
                    <div class="quick-info-item">
                        <i class="icon-envelope"></i>
                        <div>
                            <small style="opacity: 0.8;">Email</small><br>
                            <strong><?php echo $agency['email']; ?></strong>
                        </div>
                    </div>
                    <div class="quick-info-item">
                        <i class="icon-clock-o"></i>
                        <div>
                            <small style="opacity: 0.8;">Heures d'ouverture</small><br>
                            <strong>Lun-Ven: 8h-17h</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- STATISTIQUES DE CYANGUGU                     -->
<!-- ============================================== -->

<div class="container">
    <div class="agency-stats-bar">
        <div class="agency-stats-grid">
            <div>
                <div class="agency-stat-number">2</div>
                <div class="agency-stat-label">Guichets</div>
                <small style="color: #FFD700;">Mushaka, Mashyuza</small>
            </div>
            <div>
                <div class="agency-stat-number">4+</div>
                <div class="agency-stat-label">Paroisses</div>
            </div>
            <div>
                <div class="agency-stat-number">13</div>
                <div class="agency-stat-label">Produits</div>
            </div>
            <div>
                <div class="agency-stat-number">2004</div>
                <div class="agency-stat-label">Établissement</div>
            </div>
            <div>
                <div class="agency-stat-number">2025</div>
                <div class="agency-stat-label">Nouv. Construction</div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- TENDER NOTICE - CONSTRUCTION AGENCE CYANGUGU -->
<!-- Source: Official Tender N° 02/RIM PLC/2024   -->
<!-- ============================================== -->

<div class="container mt-4">
    <div class="tender-notice">
        <div class="d-flex align-items-center">
            <i class="icon-info-circle" style="font-size: 24px; color: #0033A0; margin-right: 15px;"></i>
            <div>
                <strong style="color: #0033A0;">AVIS D'APPEL D'OFFRES N° 02/RIM PLC/2024</strong>
                <p class="mb-0">Construction de l'agence de Cyangugu - Soumission: 11/10/2024 | Ouverture: 14/10/2024 [citation:1]</p>
            </div>
        </div>
    </div>
    
    <div class="tender-notice" style="background: #E6F0FF; border-left-color: #0033A0;">
        <div class="d-flex align-items-center">
            <i class="icon-info-circle" style="font-size: 24px; color: #0033A0; margin-right: 15px;"></i>
            <div>
                <strong style="color: #0033A0;">AVIS D'APPEL D'OFFRES N° 04/RIM PLC/2025</strong>
                <p class="mb-0">Construction du guichet Mushaka - Soumission: 06/06/2025 | Ouverture: 10/06/2025 [citation:2]</p>
            </div>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- AGENCE CYANGUGU - INFORMATIONS DÉTAILLÉES     -->
<!-- ============================================== -->

<div class="info-section">
    <div class="container">
        <div class="row">
            <!-- LEFT COLUMN - Contact & Address -->
            <div class="col-lg-4 mb-4">
                <div class="info-card">
                    <h3>📍 Coordonnées</h3>
                    <ul class="info-list">
                        <li>
                            <i class="icon-map-marker"></i>
                            <strong>Adresse:</strong> <?php echo $agency['address']; ?>
                        </li>
                        <li>
                            <i class="icon-phone"></i>
                            <strong>Téléphone:</strong> <?php echo $agency['phone']; ?>
                        </li>
                        <li>
                            <i class="icon-envelope"></i>
                            <strong>Email:</strong> <?php echo $agency['email']; ?>
                        </li>
                        <li>
                            <i class="icon-globe"></i>
                            <strong>Diocèse:</strong> <?php echo $agency['diocese']; ?>
                        </li>
                        <li>
                            <i class="icon-clock-o"></i>
                            <strong>Heures:</strong> <?php echo $agency['hours']; ?>
                        </li>
                    </ul>
                    
                    <div class="manager-card">
                        <div class="manager-avatar">
                            JH
                        </div>
                        <div>
                            <small style="color: #666;">Directeur d'agence</small>
                            <h5 style="color: #0033A0; margin: 5px 0 0;"><?php echo $agency['manager']; ?></h5>
                        </div>
                    </div>
                    
                    <a href="#" class="btn-rim w-100 text-center">Itinéraire</a>
                </div>
            </div>
            
            <!-- MIDDLE COLUMN - Products & Services -->
            <div class="col-lg-4 mb-4">
                <div class="info-card">
                    <h3>💰 Produits disponibles</h3>
                    <div class="product-tags">
                        <a href="../regular-savings.php" class="product-tag">Compte Épargne</a>
                        <a href="../fixed-savings.php" class="product-tag">Épargne à Terme</a>
                        <a href="../salary-deposit.php" class="product-tag">Dépôt Salaire</a>
                        <a href="../youth-account.php" class="product-tag">Compte Jeune</a>
                        <a href="../agriculture-loan.php" class="product-tag">Crédit Agricole</a>
                        <a href="../fishing-loan.php" class="product-tag">Crédit Pêche</a>
                        <a href="../business-loan.php" class="product-tag">Crédit Commercial</a>
                        <a href="../craft-loan.php" class="product-tag">Crédit Artisanat</a>
                        <a href="../salary-loan.php" class="product-tag">Crédit Salaire</a>
                        <a href="../harvest-loan.php" class="product-tag">Crédit Récolte</a>
                        <a href="../housing-loan.php" class="product-tag">Crédit Logement</a>
                        <a href="../education-loan.php" class="product-tag">Crédit Éducation</a>
                        <a href="../equipment-loan.php" class="product-tag">Crédit Équipement</a>
                        <a href="../health-insurance-loan.php" class="product-tag">Crédit Santé</a>
                    </div>
                    
                    <div class="mt-4">
                        <h4 style="color: #0033A0; font-size: 18px; margin-bottom: 15px;">📱 Mobile Banking</h4>
                        <p>Service disponible 24/7 via <strong>*514#</strong></p>
                        <a href="../mobile-banking.php" class="btn-rim-outline btn-sm">En savoir plus</a>
                    </div>
                </div>
            </div>
            
            <!-- RIGHT COLUMN - Guichets & Paroisses -->
            <div class="col-lg-4 mb-4">
                <div class="info-card">
                    <h3>🏦 Guichets rattachés</h3>
                    <ul class="info-list">
                        <li>
                            <i class="icon-chevron-right" style="color: #FFD700;"></i>
                            <a href="../guichets/mushaka.php" style="color: #0033A0; font-weight: 600;">
                                Mushaka
                            </a>
                            <span style="margin-left: 10px; font-size: 12px; background: #FFD700; color: #0033A0; padding: 2px 8px; border-radius: 12px;">Nouveau 2025</span>
                        </li>
                        <li>
                            <i class="icon-chevron-right" style="color: #FFD700;"></i>
                            <a href="../guichets/mashyuza.php" style="color: #0033A0; font-weight: 600;">
                                Mashyuza
                            </a>
                        </li>
                    </ul>
                    
                    <h3 style="margin-top: 30px;">⛪ Paroisses desservies</h3>
                    <ul class="info-list">
                        <li>
                            <i class="icon-chevron-right" style="color: #FFD700;"></i>
                            Paroisse de Cyangugu
                        </li>
                        <li>
                            <i class="icon-chevron-right" style="color: #FFD700;"></i>
                            Paroisse de Mushaka
                        </li>
                        <li>
                            <i class="icon-chevron-right" style="color: #FFD700;"></i>
                            Paroisse de Mashyuza
                        </li>
                        <li>
                            <i class="icon-chevron-right" style="color: #FFD700;"></i>
                            Paroisse de Nyamasheke
                        </li>
                    </ul>
                    
                    <div class="mt-4" style="background: #F0F4FF; padding: 15px; border-radius: 8px;">
                        <strong style="color: #0033A0;">Diocèse de Cyangugu</strong>
                        <p class="mb-0 small">L'un des 9 diocèses catholiques du Rwanda couverts par RIM plc [citation:4]</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- MAP SECTION -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="info-card">
                    <h3>🗺️ Localisation - Cyangugu</h3>
                    <div class="map-placeholder">
                        <div style="text-align: center;">
                            <i class="icon-map-marker" style="font-size: 48px; color: #FFD700; display: block; margin-bottom: 15px;"></i>
                            <h5>Agence de Cyangugu</h5>
                            <p><?php echo $agency['address']; ?></p>
                            <p>District de Rusizi | Province de l'Ouest</p>
                            <p style="color: #999;">GPS: <?php echo $agency['coordinates']; ?></p>
                            <p style="color: #0033A0; font-weight: 600;">Lac Kivu - Frontière avec RDC</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- ACTIVITÉS ÉCONOMIQUES - SPÉCIFIQUES À CYANGUGU -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="info-card">
                    <h3>🎣 Activités économiques soutenues</h3>
                    <div class="row">
                        <div class="col-md-4">
                            <div style="background: #F5F7FA; padding: 20px; border-radius: 10px; text-align: center; margin-bottom: 15px;">
                                <i class="icon-water" style="font-size: 36px; color: #0033A0; margin-bottom: 10px;"></i>
                                <h5 style="color: #0033A0;">Pêche</h5>
                                <p class="small">Crédit Pêche pour les coopératives de pêcheurs du Lac Kivu</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div style="background: #F5F7FA; padding: 20px; border-radius: 10px; text-align: center; margin-bottom: 15px;">
                                <i class="icon-leaf" style="font-size: 36px; color: #0033A0; margin-bottom: 10px;"></i>
                                <h5 style="color: #0033A0;">Agriculture</h5>
                                <p class="small">Crédit Agricole pour les cultures de thé, café, maïs</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div style="background: #F5F7FA; padding: 20px; border-radius: 10px; text-align: center; margin-bottom: 15px;">
                                <i class="icon-briefcase" style="font-size: 36px; color: #0033A0; margin-bottom: 10px;"></i>
                                <h5 style="color: #0033A0;">Commerce transfrontalier</h5>
                                <p class="small">Crédit Commercial pour les échanges avec la RDC</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- CTA - CONTACTEZ CYANGUGU                      -->
<!-- ============================================== -->

<div class="container mb-5">
    <div class="rim-card text-center p-5" style="background: linear-gradient(145deg, #F5F7FA, white);">
        <h2 class="text-rim-blue mb-4">Vous êtes dans la Province de l'Ouest ?</h2>
        <p class="lead mb-4">L'agence de Cyangugu et ses guichets de Mushaka et Mashyuza sont à votre service</p>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="d-flex gap-3 justify-content-center">
                    <a href="tel:+250788301238" class="btn-rim">📞 Appeler maintenant</a>
                    <a href="../contact.php" class="btn-rim-outline">📧 Envoyer un message</a>
                </div>
            </div>
        </div>
        <p class="mt-4" style="color: #666;">
            <i class="icon-clock-o" style="color: #FFD700;"></i> 
            Heures d'ouverture: Lundi-Vendredi 8h00-17h00 | Samedi 9h00-13h00
        </p>
    </div>
</div>

<?php include('../footer.php'); ?>