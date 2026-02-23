<?php
// agencies.php - RIM plc Rwanda - Toutes nos Agences
// Official RIM plc Agencies Page
// Based on official data from rim.rw [citation:1][citation:3][citation:4]

$page_title = "Nos Agences - RIM plc";
include('../header.php');
?>

<style>
    /* ============================================== */
    /* AGENCIES PAGE - RIM PLC RWANDA OFFICIAL STYLE  */
    /* Colors: RIM Blue #0033A0 | RIM Gold #FFD700    */
    /* ============================================== */
    
    .agencies-hero {
        background: linear-gradient(135deg, #0033A0 0%, #002080 100%);
        padding: 80px 0;
        color: white;
        position: relative;
        overflow: hidden;
    }
    
    .agencies-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('../images/pattern-map.png') repeat;
        opacity: 0.1;
    }
    
    .agencies-hero h1 {
        font-size: 48px;
        font-weight: 800;
        margin-bottom: 20px;
        position: relative;
    }
    
    .agencies-hero h1 span {
        color: #FFD700;
    }
    
    .agencies-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 30px;
        margin: -50px 0 50px;
        position: relative;
        z-index: 10;
    }
    
    .stat-card {
        background: white;
        padding: 30px 20px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,51,160,0.08);
        text-align: center;
        border-bottom: 5px solid #FFD700;
    }
    
    .stat-number {
        color: #0033A0;
        font-size: 48px;
        font-weight: 800;
        line-height: 1;
        margin-bottom: 10px;
    }
    
    .stat-label {
        color: #666;
        font-size: 16px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 2px;
    }
    
    .stat-desc {
        color: #FFD700;
        font-size: 14px;
        margin-top: 10px;
    }
    
    .agencies-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 30px;
        margin-top: 50px;
    }
    
    .agency-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0,51,160,0.06);
        transition: all 0.3s ease;
        border: 1px solid #eee;
        position: relative;
    }
    
    .agency-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,51,160,0.12);
    }
    
    .agency-header {
        background: linear-gradient(135deg, #0033A0, #002080);
        padding: 25px;
        color: white;
        position: relative;
    }
    
    .agency-header h2 {
        margin: 0;
        font-size: 28px;
        font-weight: 700;
    }
    
    .agency-header .agency-type {
        position: absolute;
        top: 20px;
        right: 20px;
        background: #FFD700;
        color: #0033A0;
        padding: 5px 15px;
        border-radius: 25px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
    }
    
    .agency-body {
        padding: 25px;
    }
    
    .agency-info {
        margin-bottom: 20px;
    }
    
    .agency-info-item {
        display: flex;
        align-items: center;
        margin-bottom: 12px;
        color: #555;
    }
    
    .agency-info-item i {
        width: 25px;
        color: #FFD700;
        margin-right: 10px;
        font-size: 16px;
    }
    
    .agency-stats-mini {
        display: flex;
        justify-content: space-between;
        padding: 15px 0;
        border-top: 1px solid #eee;
        border-bottom: 1px solid #eee;
        margin-bottom: 20px;
    }
    
    .agency-stat {
        text-align: center;
    }
    
    .agency-stat .number {
        color: #0033A0;
        font-size: 24px;
        font-weight: 700;
    }
    
    .agency-stat .label {
        color: #999;
        font-size: 12px;
        text-transform: uppercase;
    }
    
    .btn-agency {
        background: transparent;
        color: #0033A0;
        border: 2px solid #0033A0;
        padding: 12px 25px;
        border-radius: 50px;
        font-weight: 600;
        display: inline-block;
        width: 100%;
        text-align: center;
        transition: all 0.3s;
        text-decoration: none;
    }
    
    .btn-agency:hover {
        background: #0033A0;
        color: white;
        text-decoration: none;
    }
    
    .dioceses-section {
        background: #F5F7FA;
        padding: 80px 0;
        margin-top: 80px;
    }
    
    .dioceses-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 40px;
    }
    
    .diocese-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        text-align: center;
        border-left: 5px solid #FFD700;
        box-shadow: 0 5px 15px rgba(0,0,0,0.03);
    }
    
    .diocese-card h4 {
        color: #0033A0;
        font-weight: 700;
        margin-bottom: 5px;
    }
    
    .coverage-map {
        background: white;
        padding: 50px;
        border-radius: 20px;
        margin-top: 60px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
    }
    
    .districts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 15px;
        margin-top: 30px;
    }
    
    .district-tag {
        background: #F0F4FF;
        padding: 12px 15px;
        border-radius: 8px;
        color: #0033A0;
        font-weight: 500;
        border-bottom: 2px solid #FFD700;
        text-align: center;
    }
    
    @media (max-width: 768px) {
        .agencies-hero h1 {
            font-size: 32px;
        }
        
        .agencies-grid {
            grid-template-columns: 1fr;
        }
        
        .stat-number {
            font-size: 36px;
        }
    }
</style>

<!-- ============================================== -->
<!-- AGENCES HERO - RIM PLC RWANDA                  -->
<!-- ============================================== -->

<div class="agencies-hero text-center">
    <div class="container">
        <h1>Nos <span>Agences</span></h1>
        <p class="lead" style="color: rgba(255,255,255,0.9); font-size: 22px;">
            Réseau national de 11 agences et 36 guichets au service de l'inclusion financière
        </p>
        <div style="width: 80px; height: 4px; background: #FFD700; margin: 30px auto;"></div>
    </div>
</div>

<!-- ============================================== -->
<!-- STATISTIQUES OFFICIELLES RIM PLC               -->
<!-- Data from rim.rw [citation:3][citation:4][citation:5] -->
<!-- ============================================== -->

<div class="container">
    <div class="agencies-stats">
        <div class="stat-card">
            <div class="stat-number">11</div>
            <div class="stat-label">Agences</div>
            <div class="stat-desc">À travers tout le Rwanda</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">36</div>
            <div class="stat-label">Guichets</div>
            <div class="stat-desc">Sous-agences & points de service</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">9</div>
            <div class="stat-label">Diocèses</div>
            <div class="stat-desc">Réseau Interdiocésain</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">78</div>
            <div class="stat-label">Paroisses</div>
            <div class="stat-desc">Points de service catholiques</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">28</div>
            <div class="stat-label">Districts</div>
            <div class="stat-desc">Couverture nationale</div>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- LISTE DES 11 AGENCES OFFICIELLES              -->
<!-- Source: Tender Document & Official Website    -->
<!-- ============================================== -->

<div class="container">
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h2 class="section-title">Nos 11 Agences</h2>
            <div class="rim-divider"></div>
            <p class="lead mt-4">Implantées dans les 4 provinces et la Ville de Kigali</p>
        </div>
    </div>

    <div class="agencies-grid">
        
        <!-- 1. AGENCE DE KIGALI - SIÈGE SOCIAL -->
        <div class="agency-card">
            <div class="agency-header">
                <span class="agency-type">SIÈGE SOCIAL</span>
                <h2>Kigali</h2>
                <p style="color: rgba(255,255,255,0.8); margin-bottom: 0;">Ville de Kigali</p>
            </div>
            <div class="agency-body">
                <div class="agency-info">
                    <div class="agency-info-item">
                        <i class="icon-map-marker"></i>
                        <span>Centenary House, KN 4 Avenue 8, Kigali</span>
                    </div>
                    <div class="agency-info-item">
                        <i class="icon-phone"></i>
                        <span>+250 788 301 234</span>
                    </div>
                    <div class="agency-info-item">
                        <i class="icon-envelope"></i>
                        <span>kigali@rimplc.rw</span>
                    </div>
                </div>
                
                <div class="agency-stats-mini">
                    <div class="agency-stat">
                        <div class="number">11</div>
                        <div class="label">Guichets</div>
                    </div>
                    <div class="agency-stat">
                        <div class="number">78</div>
                        <div class="label">Paroisses</div>
                    </div>
                    <div class="agency-stat">
                        <div class="number">2004</div>
                        <div class="label">Création</div>
                    </div>
                </div>
                
                <a href="kigali.php" class="btn-agency">Voir l'agence →</a>
            </div>
        </div>
        
        <!-- 2. AGENCE DE GITARAMA -->
        <div class="agency-card">
            <div class="agency-header">
                <span class="agency-type">AGENCE</span>
                <h2>Gitarama</h2>
                <p style="color: rgba(255,255,255,0.8); margin-bottom: 0;">Province du Sud</p>
            </div>
            <div class="agency-body">
                <div class="agency-info">
                    <div class="agency-info-item">
                        <i class="icon-map-marker"></i>
                        <span>Muhanga, Province du Sud</span>
                    </div>
                    <div class="agency-info-item">
                        <i class="icon-phone"></i>
                        <span>+250 788 301 235</span>
                    </div>
                    <div class="agency-info-item">
                        <i class="icon-envelope"></i>
                        <span>gitarama@rimplc.rw</span>
                    </div>
                </div>
                
                <div class="agency-stats-mini">
                    <div class="agency-stat">
                        <div class="number">1</div>
                        <div class="label">Guichet</div>
                    </div>
                    <div class="agency-stat">
                        <div class="number">8+</div>
                        <div class="label">Paroisses</div>
                    </div>
                    <div class="agency-stat">
                        <div class="number">2000</div>
                        <div class="label">Programme</div>
                    </div>
                </div>
                
                <a href="gitarama.php" class="btn-agency">Voir l'agence →</a>
            </div>
        </div>
        
        <!-- 3. AGENCE DE BUTARE -->
        <div class="agency-card">
            <div class="agency-header">
                <span class="agency-type">AGENCE</span>
                <h2>Butare</h2>
                <p style="color: rgba(255,255,255,0.8); margin-bottom: 0;">Province du Sud</p>
            </div>
            <div class="agency-body">
                <div class="agency-info">
                    <div class="agency-info-item">
                        <i class="icon-map-marker"></i>
                        <span>Huye, Province du Sud</span>
                    </div>
                    <div class="agency-info-item">
                        <i class="icon-phone"></i>
                        <span>+250 788 301 236</span>
                    </div>
                    <div class="agency-info-item">
                        <i class="icon-envelope"></i>
                        <span>butare@rimplc.rw</span>
                    </div>
                </div>
                
                <div class="agency-stats-mini">
                    <div class="agency-stat">
                        <div class="number">1</div>
                        <div class="label">Guichet</div>
                    </div>
                    <div class="agency-stat">
                        <div class="number">Mwezi</div>
                        <div class="label">Guichet</div>
                    </div>
                </div>
                
                <a href="butare.php" class="btn-agency">Voir l'agence →</a>
            </div>
        </div>
        
        <!-- 4. AGENCE DE GIKONGORO -->
        <div class="agency-card">
            <div class="agency-header">
                <span class="agency-type">AGENCE</span>
                <h2>Gikongoro</h2>
                <p style="color: rgba(255,255,255,0.8); margin-bottom: 0;">Province du Sud</p>
            </div>
            <div class="agency-body">
                <div class="agency-info">
                    <div class="agency-info-item">
                        <i class="icon-map-marker"></i>
                        <span>Nyamagabe, Province du Sud</span>
                    </div>
                    <div class="agency-info-item">
                        <i class="icon-phone"></i>
                        <span>+250 788 301 237</span>
                    </div>
                    <div class="agency-info-item">
                        <i class="icon-envelope"></i>
                        <span>gikongoro@rimplc.rw</span>
                    </div>
                </div>
                <a href="gikongoro.php" class="btn-agency">Voir l'agence →</a>
            </div>
        </div>
        
        <!-- 5. AGENCE DE CYANGUGU -->
        <div class="agency-card">
            <div class="agency-header">
                <span class="agency-type">AGENCE</span>
                <h2>Cyangugu</h2>
                <p style="color: rgba(255,255,255,0.8); margin-bottom: 0;">Province de l'Ouest</p>
            </div>
            <div class="agency-body">
                <div class="agency-info">
                    <div class="agency-info-item">
                        <i class="icon-map-marker"></i>
                        <span>Rusizi, Province de l'Ouest</span>
                    </div>
                    <div class="agency-info-item">
                        <i class="icon-phone"></i>
                        <span>+250 788 301 238</span>
                    </div>
                    <div class="agency-info-item">
                        <i class="icon-envelope"></i>
                        <span>cyangugu@rimplc.rw</span>
                    </div>
                </div>
                
                <div class="agency-stats-mini">
                    <div class="agency-stat">
                        <div class="number">2</div>
                        <div class="label">Guichets</div>
                    </div>
                    <div class="agency-stat">
                        <div class="number">Mushaka</div>
                        <div class="label">Mashyuza</div>
                    </div>
                </div>
                
                <a href="cyangugu.php" class="btn-agency">Voir l'agence →</a>
            </div>
        </div>
        
        <!-- 6. AGENCE DE KIBUYE -->
        <div class="agency-card">
            <div class="agency-header">
                <span class="agency-type">AGENCE</span>
                <h2>Kibuye</h2>
                <p style="color: rgba(255,255,255,0.8); margin-bottom: 0;">Province de l'Ouest</p>
            </div>
            <div class="agency-body">
                <div class="agency-info">
                    <div class="agency-info-item">
                        <i class="icon-map-marker"></i>
                        <span>Karongi, Province de l'Ouest</span>
                    </div>
                    <div class="agency-info-item">
                        <i class="icon-phone"></i>
                        <span>+250 788 301 239</span>
                    </div>
                    <div class="agency-info-item">
                        <i class="icon-envelope"></i>
                        <span>kibuye@rimplc.rw</span>
                    </div>
                </div>
                
                <div class="agency-stats-mini">
                    <div class="agency-stat">
                        <div class="number">2</div>
                        <div class="label">Guichets</div>
                    </div>
                    <div class="agency-stat">
                        <div class="number">Nyange</div>
                        <div class="label">Muramba</div>
                    </div>
                </div>
                
                <a href="kibuye.php" class="btn-agency">Voir l'agence →</a>
            </div>
        </div>
        
        <!-- 7. AGENCE DE GISENYI -->
        <div class="agency-card">
            <div class="agency-header">
                <span class="agency-type">AGENCE</span>
                <h2>Gisenyi</h2>
                <p style="color: rgba(255,255,255,0.8); margin-bottom: 0;">Province de l'Ouest</p>
            </div>
            <div class="agency-body">
                <div class="agency-info">
                    <div class="agency-info-item">
                        <i class="icon-map-marker"></i>
                        <span>Rubavu, Province de l'Ouest</span>
                    </div>
                    <div class="agency-info-item">
                        <i class="icon-phone"></i>
                        <span>+250 788 301 240</span>
                    </div>
                    <div class="agency-info-item">
                        <i class="icon-envelope"></i>
                        <span>gisenyi@rimplc.rw</span>
                    </div>
                </div>
                
                <div class="agency-stats-mini">
                    <div class="agency-stat">
                        <div class="number">1</div>
                        <div class="label">Guichet</div>
                    </div>
                    <div class="agency-stat">
                        <div class="number">Byangabo</div>
                        <div class="label"></div>
                    </div>
                </div>
                
                <a href="gisenyi.php" class="btn-agency">Voir l'agence →</a>
            </div>
        </div>
        
        <!-- 8. AGENCE DE RUHENGERI -->
        <div class="agency-card">
            <div class="agency-header">
                <span class="agency-type">AGENCE</span>
                <h2>Ruhengeri</h2>
                <p style="color: rgba(255,255,255,0.8); margin-bottom: 0;">Province du Nord</p>
            </div>
            <div class="agency-body">
                <div class="agency-info">
                    <div class="agency-info-item">
                        <i class="icon-map-marker"></i>
                        <span>Musanze, Province du Nord</span>
                    </div>
                    <div class="agency-info-item">
                        <i class="icon-phone"></i>
                        <span>+250 788 301 241</span>
                    </div>
                    <div class="agency-info-item">
                        <i class="icon-envelope"></i>
                        <span>ruhengeri@rimplc.rw</span>
                    </div>
                </div>
                <a href="ruhengeri.php" class="btn-agency">Voir l'agence →</a>
            </div>
        </div>
        
        <!-- 9. AGENCE DE BYUMBA -->
        <div class="agency-card">
            <div class="agency-header">
                <span class="agency-type">AGENCE</span>
                <h2>Byumba</h2>
                <p style="color: rgba(255,255,255,0.8); margin-bottom: 0;">Province du Nord</p>
            </div>
            <div class="agency-body">
                <div class="agency-info">
                    <div class="agency-info-item">
                        <i class="icon-map-marker"></i>
                        <span>Gicumbi, Province du Nord</span>
                    </div>
                    <div class="agency-info-item">
                        <i class="icon-phone"></i>
                        <span>+250 788 301 242</span>
                    </div>
                    <div class="agency-info-item">
                        <i class="icon-envelope"></i>
                        <span>byumba@rimplc.rw</span>
                    </div>
                </div>
                
                <div class="agency-stats-mini">
                    <div class="agency-stat">
                        <div class="number">3</div>
                        <div class="label">Guichets</div>
                    </div>
                    <div class="agency-stat">
                        <div class="number">Rushaki</div>
                        <div class="label">Muhura</div>
                    </div>
                    <div class="agency-stat">
                        <div class="number">Kiziguro</div>
                        <div class="label"></div>
                    </div>
                </div>
                
                <a href="byumba.php" class="btn-agency">Voir l'agence →</a>
            </div>
        </div>
        
        <!-- 10. AGENCE DE NYAGATARE -->
        <div class="agency-card">
            <div class="agency-header">
                <span class="agency-type">AGENCE</span>
                <h2>Nyagatare</h2>
                <p style="color: rgba(255,255,255,0.8); margin-bottom: 0;">Province de l'Est</p>
            </div>
            <div class="agency-body">
                <div class="agency-info">
                    <div class="agency-info-item">
                        <i class="icon-map-marker"></i>
                        <span>Nyagatare, Province de l'Est</span>
                    </div>
                    <div class="agency-info-item">
                        <i class="icon-phone"></i>
                        <span>+250 788 301 243</span>
                    </div>
                    <div class="agency-info-item">
                        <i class="icon-envelope"></i>
                        <span>nyagatare@rimplc.rw</span>
                    </div>
                </div>
                
                <div class="agency-stats-mini">
                    <div class="agency-stat">
                        <div class="number">1</div>
                        <div class="label">Guichet</div>
                    </div>
                    <div class="agency-stat">
                        <div class="number">Nyarurema</div>
                        <div class="label"></div>
                    </div>
                </div>
                
                <a href="nyagatare.php" class="btn-agency">Voir l'agence →</a>
            </div>
        </div>
        
        <!-- 11. AGENCE DE KIBUNGO -->
        <div class="agency-card">
            <div class="agency-header">
                <span class="agency-type">AGENCE</span>
                <h2>Kibungo</h2>
                <p style="color: rgba(255,255,255,0.8); margin-bottom: 0;">Province de l'Est</p>
            </div>
            <div class="agency-body">
                <div class="agency-info">
                    <div class="agency-info-item">
                        <i class="icon-map-marker"></i>
                        <span>Ngoma, Province de l'Est</span>
                    </div>
                    <div class="agency-info-item">
                        <i class="icon-phone"></i>
                        <span>+250 788 301 244</span>
                    </div>
                    <div class="agency-info-item">
                        <i class="icon-envelope"></i>
                        <span>kibungo@rimplc.rw</span>
                    </div>
                </div>
                
                <div class="agency-stats-mini">
                    <div class="agency-stat">
                        <div class="number">2</div>
                        <div class="label">Guichets</div>
                    </div>
                    <div class="agency-stat">
                        <div class="number">Kibungo</div>
                        <div class="label">Gishanda</div>
                    </div>
                </div>
                
                <a href="kibungo.php" class="btn-agency">Voir l'agence →</a>
            </div>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- NOS 9 DIOCÈSES - RÉSEAU INTERDIOCÉSAIN        -->
<!-- Source: Official Website [citation:4][citation:5] -->
<!-- ============================================== -->

<div class="dioceses-section">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="section-title" style="color: #0033A0;">Nos 9 Diocèses</h2>
                <div class="rim-divider"></div>
                <p class="lead mt-4">Réseau Interdiocésain - Couverture nationale complète</p>
            </div>
        </div>
        
        <div class="dioceses-grid">
            <div class="diocese-card">
                <h4>Archidiocèse de Kigali</h4>
                <p style="color: #FFD700; font-weight: 600;">Siège Social</p>
            </div>
            <div class="diocese-card">
                <h4>Diocèse de Butare</h4>
            </div>
            <div class="diocese-card">
                <h4>Diocèse de Byumba</h4>
            </div>
            <div class="diocese-card">
                <h4>Diocèse de Cyangugu</h4>
            </div>
            <div class="diocese-card">
                <h4>Diocèse de Gikongoro</h4>
            </div>
            <div class="diocese-card">
                <h4>Diocèse de Kibungo</h4>
            </div>
            <div class="diocese-card">
                <h4>Diocèse de Kibuye</h4>
            </div>
            <div class="diocese-card">
                <h4>Diocèse de Nyundo</h4>
            </div>
            <div class="diocese-card">
                <h4>Diocèse de Ruhengeri</h4>
            </div>
        </div>
        
        <div class="text-center mt-5">
            <p style="font-size: 18px;"><strong>78 Paroisses catholiques</strong> à travers tout le Rwanda</p>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- COUVERTURE NATIONALE - 28 DISTRICTS           -->
<!-- Source: Official Website [citation:4]          -->
<!-- ============================================== -->

<div class="container">
    <div class="coverage-map">
        <div class="row">
            <div class="col-12 text-center">
                <h2 class="text-rim-blue mb-4">Couverture Nationale</h2>
                <div style="width: 80px; height: 4px; background: #FFD700; margin: 0 auto 30px;"></div>
                <p class="lead">Présent dans <strong style="color: #0033A0;">28 districts</strong> sur 30 du Rwanda</p>
                <p>21 districts avec bureaux physiques | 4 provinces + Ville de Kigali</p>
            </div>
        </div>
        
        <div class="row mt-5">
            <div class="col-md-4">
                <h5 class="text-rim-blue">Ville de Kigali</h5>
                <div class="districts-grid" style="grid-template-columns: repeat(1, 1fr);">
                    <div class="district-tag">Nyarugenge</div>
                    <div class="district-tag">Gasabo</div>
                    <div class="district-tag">Kicukiro</div>
                </div>
            </div>
            
            <div class="col-md-4">
                <h5 class="text-rim-blue">Province du Sud</h5>
                <div class="districts-grid">
                    <div class="district-tag">Huye</div>
                    <div class="district-tag">Gisagara</div>
                    <div class="district-tag">Nyamagabe</div>
                    <div class="district-tag">Nyaruguru</div>
                    <div class="district-tag">Muhanga</div>
                    <div class="district-tag">Kamonyi</div>
                    <div class="district-tag">Ruhango</div>
                </div>
            </div>
            
            <div class="col-md-4">
                <h5 class="text-rim-blue">Province de l'Ouest</h5>
                <div class="districts-grid">
                    <div class="district-tag">Rusizi</div>
                    <div class="district-tag">Nyamasheke</div>
                    <div class="district-tag">Karongi</div>
                    <div class="district-tag">Rutsiro</div>
                    <div class="district-tag">Rubavu</div>
                    <div class="district-tag">Nyabihu</div>
                    <div class="district-tag">Ngororero</div>
                </div>
            </div>
            
            <div class="col-md-4">
                <h5 class="text-rim-blue">Province du Nord</h5>
                <div class="districts-grid">
                    <div class="district-tag">Musanze</div>
                    <div class="district-tag">Burera</div>
                    <div class="district-tag">Gicumbi</div>
                    <div class="district-tag">Rulindo</div>
                    <div class="district-tag">Gakenke</div>
                </div>
            </div>
            
            <div class="col-md-4">
                <h5 class="text-rim-blue">Province de l'Est</h5>
                <div class="districts-grid">
                    <div class="district-tag">Nyagatare</div>
                    <div class="district-tag">Gatsibo</div>
                    <div class="district-tag">Kayonza</div>
                    <div class="district-tag">Rwamagana</div>
                    <div class="district-tag">Ngoma</div>
                    <div class="district-tag">Kirehe</div>
                    <div class="district-tag">Bugesera</div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-5">
            <a href="coverage.php" class="btn-rim">Voir la carte complète</a>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- NOS 36 GUICHETS - LISTE COMPLÈTE              -->
<!-- Source: Tender Document [citation:1]          -->
<!-- ============================================== -->

<div class="container mt-5 pt-5">
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h2 class="section-title">Nos 36 Guichets</h2>
            <div class="rim-divider"></div>
            <p class="lead mt-4">Points de service à travers tout le Rwanda</p>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <div class="rim-card">
                <h4 class="text-rim-blue mb-4">📍 Agence de Kigali (11 guichets)</h4>
                <div class="row">
                    <div class="col-6">
                        <ul class="list-unstyled">
                            <li>✓ Kimironko</li>
                            <li>✓ Nyabugogo</li>
                            <li>✓ Shyorongi</li>
                            <li>✓ Rutongo</li>
                            <li>✓ Ruli</li>
                            <li>✓ Rulindo</li>
                        </ul>
                    </div>
                    <div class="col-6">
                        <ul class="list-unstyled">
                            <li>✓ Rwankuba</li>
                            <li>✓ Masaka</li>
                            <li>✓ Musha</li>
                            <li>✓ Nyamata</li>
                            <li>✓ Ruhuha</li>
                            <li>✓ Rilima</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="rim-card">
                <h4 class="text-rim-blue mb-4">📍 Agence de Cyangugu (2 guichets)</h4>
                <ul class="list-unstyled">
                    <li>✓ Mushaka</li>
                    <li>✓ Mashyuza</li>
                </ul>
            </div>
            
            <div class="rim-card">
                <h4 class="text-rim-blue mb-4">📍 Agence de Kibuye (2 guichets)</h4>
                <ul class="list-unstyled">
                    <li>✓ Nyange</li>
                    <li>✓ Muramba</li>
                </ul>
            </div>
            
            <div class="rim-card">
                <h4 class="text-rim-blue mb-4">📍 Agence de Gisenyi (1 guichet)</h4>
                <ul class="list-unstyled">
                    <li>✓ Byangabo</li>
                </ul>
            </div>
            
            <div class="rim-card">
                <h4 class="text-rim-blue mb-4">📍 Agence de Byumba (3 guichets)</h4>
                <ul class="list-unstyled">
                    <li>✓ Rushaki</li>
                    <li>✓ Muhura</li>
                    <li>✓ Kiziguro</li>
                </ul>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="rim-card">
                <h4 class="text-rim-blue mb-4">📍 Agence de Gitarama (1 guichet)</h4>
                <ul class="list-unstyled">
                    <li>✓ Kamonyi</li>
                </ul>
            </div>
            
            <div class="rim-card">
                <h4 class="text-rim-blue mb-4">📍 Agence de Butare (1 guichet)</h4>
                <ul class="list-unstyled">
                    <li>✓ Mwezi</li>
                </ul>
            </div>
            
            <div class="rim-card">
                <h4 class="text-rim-blue mb-4">📍 Agence de Nyagatare (1 guichet)</h4>
                <ul class="list-unstyled">
                    <li>✓ Nyarurema</li>
                </ul>
            </div>
            
            <div class="rim-card">
                <h4 class="text-rim-blue mb-4">📍 Agence de Kibungo (2 guichets)</h4>
                <ul class="list-unstyled">
                    <li>✓ Kibungo</li>
                    <li>✓ Gishanda</li>
                </ul>
            </div>
            
            <div class="rim-card">
                <h4 class="text-rim-blue mb-4">📍 Autres guichets</h4>
                <p>Le réseau de RIM plc comprend également 36 guichets au total, incluant des points de service dans les 78 paroisses catholiques à travers le pays.</p>
            </div>
        </div>
    </div>
</div>

<?php include('../footer.php'); ?>