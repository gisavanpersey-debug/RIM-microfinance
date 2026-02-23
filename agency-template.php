<?php
// agency-template.php - MASTER TEMPLATE for all RIM plc Agency Pages
// Copy this template for EACH of the 11 agencies
// Replace [AGENCY_NAME], [LOCATION], [DETAILS] with agency-specific data

$page_title = "[AGENCY_NAME] - RIM plc";
include('../header.php');

// AGENCY CONFIGURATION - CHANGE FOR EACH AGENCY
$agency = [
    'name' => '[AGENCY_NAME]',
    'type' => '[SIÈGE SOCIAL / AGENCE]',
    'province' => '[PROVINCE]',
    'district' => '[DISTRICT]',
    'diocese' => '[DIOCÈSE]',
    'address' => '[ADDRESS DETAILS]',
    'phone' => '[PHONE NUMBER]',
    'email' => '[EMAIL]@rimplc.rw',
    'manager' => '[BRANCH MANAGER NAME]',
    'established' => '[YEAR]',
    'guichets' => [/* LIST OF GUICHETS */],
    'parishes' => [/* LIST OF PARISHES SERVED */],
    'products' => ['regular-savings', 'fixed-savings', 'salary-deposit', 'youth-account', 'agriculture-loan', 'business-loan', 'salary-loan', 'harvest-loan', 'housing-loan', 'education-loan', 'equipment-loan', 'health-insurance-loan'],
    'coordinates' => '[GPS COORDINATES]',
    'hours' => 'Lundi-Vendredi: 8h00 - 17h00 | Samedi: 9h00 - 13h00'
];
?>

<style>
    /* ============================================== */
    /* AGENCY DETAIL PAGE - RIM PLC RWANDA           */
    /* ============================================== */
    
    .agency-hero {
        background: linear-gradient(135deg, #0033A0 0%, #002080 100%);
        padding: 60px 0;
        color: white;
        position: relative;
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
<!-- AGENCY HERO - <?php echo $agency['name']; ?>             -->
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
<!-- AGENCY STATISTICS BAR                         -->
<!-- ============================================== -->

<div class="container">
    <div class="agency-stats-bar">
        <div class="agency-stats-grid">
            <div>
                <div class="agency-stat-number"><?php echo count($agency['guichets']); ?></div>
                <div class="agency-stat-label">Guichets</div>
            </div>
            <div>
                <div class="agency-stat-number"><?php echo count($agency['parishes']); ?>+</div>
                <div class="agency-stat-label">Paroisses</div>
            </div>
            <div>
                <div class="agency-stat-number">12</div>
                <div class="agency-stat-label">Produits</div>
            </div>
            <div>
                <div class="agency-stat-number"><?php echo $agency['established']; ?></div>
                <div class="agency-stat-label">Établissement</div>
            </div>
            <div>
                <div class="agency-stat-number">24/7</div>
                <div class="agency-stat-label">Mobile Banking</div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- AGENCY DETAILS - 3 COLUMN LAYOUT              -->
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
                            <?php echo substr($agency['manager'], 0, 1); ?>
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
                        <?php if(in_array('regular-savings', $agency['products'])): ?>
                            <a href="../regular-savings.php" class="product-tag">Compte Épargne</a>
                        <?php endif; ?>
                        <?php if(in_array('fixed-savings', $agency['products'])): ?>
                            <a href="../fixed-savings.php" class="product-tag">Épargne à Terme</a>
                        <?php endif; ?>
                        <?php if(in_array('salary-deposit', $agency['products'])): ?>
                            <a href="../salary-deposit.php" class="product-tag">Dépôt Salaire</a>
                        <?php endif; ?>
                        <?php if(in_array('youth-account', $agency['products'])): ?>
                            <a href="../youth-account.php" class="product-tag">Compte Jeune</a>
                        <?php endif; ?>
                        <?php if(in_array('agriculture-loan', $agency['products'])): ?>
                            <a href="../agriculture-loan.php" class="product-tag">Crédit Agricole</a>
                        <?php endif; ?>
                        <?php if(in_array('fishing-loan', $agency['products'])): ?>
                            <a href="../fishing-loan.php" class="product-tag">Crédit Pêche</a>
                        <?php endif; ?>
                        <?php if(in_array('business-loan', $agency['products'])): ?>
                            <a href="../business-loan.php" class="product-tag">Crédit Commercial</a>
                        <?php endif; ?>
                        <?php if(in_array('craft-loan', $agency['products'])): ?>
                            <a href="../craft-loan.php" class="product-tag">Crédit Artisanat</a>
                        <?php endif; ?>
                        <?php if(in_array('salary-loan', $agency['products'])): ?>
                            <a href="../salary-loan.php" class="product-tag">Crédit Salaire</a>
                        <?php endif; ?>
                        <?php if(in_array('harvest-loan', $agency['products'])): ?>
                            <a href="../harvest-loan.php" class="product-tag">Crédit Récolte</a>
                        <?php endif; ?>
                        <?php if(in_array('housing-loan', $agency['products'])): ?>
                            <a href="../housing-loan.php" class="product-tag">Crédit Logement</a>
                        <?php endif; ?>
                        <?php if(in_array('education-loan', $agency['products'])): ?>
                            <a href="../education-loan.php" class="product-tag">Crédit Éducation</a>
                        <?php endif; ?>
                        <?php if(in_array('equipment-loan', $agency['products'])): ?>
                            <a href="../equipment-loan.php" class="product-tag">Crédit Équipement</a>
                        <?php endif; ?>
                        <?php if(in_array('health-insurance-loan', $agency['products'])): ?>
                            <a href="../health-insurance-loan.php" class="product-tag">Crédit Santé</a>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mt-4">
                        <h4 style="color: #0033A0; font-size: 18px; margin-bottom: 15px;">📱 Mobile Banking</h4>
                        <p>Service disponible 24/7 via *514#</p>
                    </div>
                </div>
            </div>
            
            <!-- RIGHT COLUMN - Guichets & Paroisses -->
            <div class="col-lg-4 mb-4">
                <div class="info-card">
                    <h3>🏦 Guichets rattachés</h3>
                    <?php if(count($agency['guichets']) > 0): ?>
                        <ul class="info-list">
                            <?php foreach($agency['guichets'] as $guichet): ?>
                                <li>
                                    <i class="icon-chevron-right" style="color: #FFD700;"></i>
                                    <a href="../guichets/<?php echo strtolower(str_replace(' ', '-', $guichet)); ?>.php" style="color: #0033A0;">
                                        <?php echo $guichet; ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p>Aucun guichet rattaché</p>
                    <?php endif; ?>
                    
                    <h3 style="margin-top: 30px;">⛪ Paroisses desservies</h3>
                    <?php if(count($agency['parishes']) > 0): ?>
                        <ul class="info-list">
                            <?php foreach($agency['parishes'] as $parish): ?>
                                <li>
                                    <i class="icon-chevron-right" style="color: #FFD700;"></i>
                                    <?php echo $parish; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p>Plusieurs paroisses dans le diocèse</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- MAP SECTION -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="info-card">
                    <h3>🗺️ Localisation</h3>
                    <div class="map-placeholder">
                        <div style="text-align: center;">
                            <i class="icon-map-marker" style="font-size: 48px; color: #FFD700; display: block; margin-bottom: 15px;"></i>
                            <h5><?php echo $agency['name']; ?></h5>
                            <p><?php echo $agency['address']; ?></p>
                            <p style="color: #999;">GPS: <?php echo $agency['coordinates']; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- RELATED SERVICES & CTA                        -->
<!-- ============================================== -->

<div class="container mb-5">
    <div class="rim-card text-center p-5" style="background: linear-gradient(145deg, #F5F7FA, white);">
        <h2 class="text-rim-blue mb-4">Besoin d'assistance ?</h2>
        <p class="lead mb-4">L'équipe de <?php echo $agency['name']; ?> est à votre service</p>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="d-flex gap-3 justify-content-center">
                    <a href="../contact.php" class="btn-rim">Nous contacter</a>
                    <a href="../appointment.php?agency=<?php echo strtolower($agency['name']); ?>" class="btn-rim-outline">Prendre rendez-vous</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('../footer.php'); ?>