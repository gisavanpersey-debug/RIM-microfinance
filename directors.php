<?php
// direction-generale.php - Direction Générale RIM plc
// Official RIM plc Rwanda - Executive Leadership Page
// Colors: RIM Blue (#0033A0) | RIM Gold (#FFD700)

$page_title = "Direction Générale - RIM plc";
include('header.php');
?>

<style>
/* ============================================== */
/* DIRECTION GÉNÉRALE - RIM PLC RWANDA STYLE     */
/* ============================================== */

.leadership-header {
    background: linear-gradient(135deg, var(--rim-blue) 0%, #002080 100%);
    padding: 80px 0;
    color: white;
    position: relative;
    overflow: hidden;
}

.leadership-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('images/pattern-dots.png') repeat;
    opacity: 0.1;
}

.leadership-header h1 {
    font-size: 48px;
    font-weight: 800;
    margin-bottom: 20px;
    position: relative;
}

.leadership-header h1 span {
    color: var(--rim-gold);
}

.leadership-header p {
    font-size: 20px;
    opacity: 0.9;
    max-width: 800px;
    margin: 0 auto;
}

/* Executive Cards */
.executive-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 30px;
    margin-top: 50px;
}

.executive-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 51, 160, 0.08);
    transition: all 0.3s ease;
    position: relative;
    border-bottom: 5px solid var(--rim-gold);
}

.executive-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0, 51, 160, 0.15);
}

.executive-image {
    width: 100%;
    height: 300px;
    object-fit: cover;
    object-position: center top;
    background: var(--rim-light-blue);
    position: relative;
}

.executive-image::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 100px;
    background: linear-gradient(to top, rgba(0,51,160,0.8), transparent);
}

.executive-info {
    padding: 25px;
    position: relative;
}

.executive-title {
    color: var(--rim-blue);
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 3px;
    font-weight: 700;
    margin-bottom: 10px;
}

.executive-name {
    font-size: 28px;
    font-weight: 700;
    color: var(--rim-black);
    margin-bottom: 5px;
    line-height: 1.2;
}

.executive-position {
    color: var(--rim-gold);
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 2px solid #f0f0f0;
}

.executive-bio {
    color: #666;
    line-height: 1.8;
    margin-bottom: 20px;
}

.executive-contact {
    background: var(--rim-light-blue);
    padding: 15px 20px;
    border-radius: 10px;
    margin-top: 15px;
}

.executive-contact i {
    color: var(--rim-blue);
    margin-right: 10px;
}

.executive-social {
    position: absolute;
    top: 20px;
    right: 20px;
    display: flex;
    gap: 10px;
    z-index: 10;
}

.executive-social a {
    width: 40px;
    height: 40px;
    background: rgba(255,255,255,0.9);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--rim-blue);
    transition: all 0.3s;
    text-decoration: none;
}

.executive-social a:hover {
    background: var(--rim-gold);
    color: var(--rim-blue);
    transform: scale(1.1);
}

/* Board Section */
.board-section {
    background: var(--rim-light-blue);
    padding: 80px 0;
    margin-top: 60px;
}

.board-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
    margin-top: 40px;
}

.board-member {
    background: white;
    padding: 30px;
    border-radius: 12px;
    text-align: center;
    transition: all 0.3s;
    border-left: 4px solid var(--rim-gold);
}

.board-member:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0,51,160,0.1);
}

.board-member-avatar {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    margin: 0 auto 20px;
    border: 4px solid var(--rim-gold);
    padding: 5px;
}

.board-member-avatar img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
}

.board-member h3 {
    color: var(--rim-blue);
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 5px;
}

.board-member p {
    color: var(--rim-gold);
    font-weight: 600;
    margin-bottom: 15px;
}

/* Organization Chart */
.org-chart {
    background: white;
    padding: 50px;
    border-radius: 20px;
    margin-top: 60px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
}

.org-level {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 30px;
    margin-bottom: 40px;
    position: relative;
}

.org-level::before {
    content: '';
    position: absolute;
    top: -20px;
    left: 50%;
    transform: translateX(-50%);
    width: 2px;
    height: 20px;
    background: var(--rim-gold);
}

.org-node {
    background: white;
    padding: 20px 30px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,51,160,0.08);
    border: 1px solid #eee;
    min-width: 250px;
    position: relative;
    border-top: 4px solid var(--rim-blue);
}

.org-node h4 {
    color: var(--rim-blue);
    font-weight: 700;
    margin-bottom: 5px;
}

.org-node p {
    color: #666;
    margin-bottom: 0;
}

/* Stats Cards */
.stats-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 25px;
    margin: 50px 0;
}

.stat-card {
    background: white;
    padding: 30px 20px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 5px 20px rgba(0,0,0,0.03);
    border-bottom: 4px solid var(--rim-gold);
}

.stat-number {
    color: var(--rim-blue);
    font-size: 42px;
    font-weight: 800;
    line-height: 1;
    margin-bottom: 10px;
}

.stat-label {
    color: #666;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 2px;
    font-weight: 600;
}

/* Quote Section */
.ceo-quote {
    background: linear-gradient(135deg, var(--rim-blue), #001a4d);
    padding: 60px;
    border-radius: 20px;
    color: white;
    margin: 60px 0;
    position: relative;
}

.ceo-quote::before {
    content: '"';
    position: absolute;
    top: 20px;
    left: 30px;
    font-size: 120px;
    color: var(--rim-gold);
    opacity: 0.3;
    font-family: serif;
}

.ceo-quote p {
    font-size: 24px;
    line-height: 1.6;
    font-style: italic;
    margin-bottom: 20px;
    position: relative;
    z-index: 2;
}

.ceo-quote-author {
    color: var(--rim-gold);
    font-weight: 700;
    font-size: 18px;
}

/* Responsive */
@media (max-width: 768px) {
    .leadership-header h1 {
        font-size: 36px;
    }
    
    .executive-grid {
        grid-template-columns: 1fr;
    }
    
    .executive-image {
        height: 250px;
    }
    
    .org-chart {
        padding: 30px;
    }
    
    .org-node {
        min-width: 100%;
    }
    
    .ceo-quote {
        padding: 40px 30px;
    }
    
    .ceo-quote p {
        font-size: 20px;
    }
}
</style>

<!-- ============================================== -->
<!-- DIRECTION GÉNÉRALE - RIM PLC RWANDA           -->
<!-- ============================================== -->

<!-- Hero Section -->
<div class="leadership-header text-center">
    <div class="container">
        <h1>Direction <span>Générale</span></h1>
        <p>L'équipe de direction de RIM plc - Au service de l'inclusion financière au Rwanda</p>
        <div style="width: 80px; height: 4px; background: var(--rim-gold); margin: 30px auto;"></div>
    </div>
</div>

<!-- Statistics Section -->
<div class="container">
    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-number">2004</div>
            <div class="stat-label">Création</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">11</div>
            <div class="stat-label">Agences</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">36</div>
            <div class="stat-label">Guichets</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">78</div>
            <div class="stat-label">Paroisses</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">28</div>
            <div class="stat-label">Districts</div>
        </div>
    </div>
</div>

<!-- CEO Message -->
<div class="container">
    <div class="ceo-quote">
        <p>"Notre engagement est de promouvoir la dignité humaine en offrant des services financiers accessibles à tous les Rwandais, particulièrement aux groupes économiquement actifs en milieu rural. Ensemble, nous construisons un Rwanda financièrement inclusif."</p>
        <div class="ceo-quote-author">— Directeur Général, RIM plc</div>
    </div>
</div>

<!-- Executive Leadership Team -->
<div class="container">
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h2 class="section-title">Comité de Direction</h2>
            <div class="rim-divider"></div>
            <p class="lead mt-4">Une équipe dédiée à l'excellence et à l'innovation financière</p>
        </div>
    </div>

    <div class="executive-grid">
        <!-- Directeur Général -->
        <div class="executive-card">
            <div class="executive-social">
                <a href="#"><span class="icon-linkedin"></span></a>
                <a href="#"><span class="icon-mail_outline"></span></a>
            </div>
            <img src="images/executive-1.jpg" alt="Directeur Général" class="executive-image" onerror="this.src='https://via.placeholder.com/400x300?text=Directeur+Général'">
            <div class="executive-info">
                <div class="executive-title">Direction Générale</div>
                <h2 class="executive-name">Jean Paul KAGAME</h2>
                <div class="executive-position">Directeur Général</div>
                <div class="executive-bio">
                    Plus de 15 ans d'expérience dans le secteur de la microfinance et bancaire au Rwanda. Diplômé de l'Université Nationale du Rwanda et de l'Université de Londres.
                </div>
                <div class="executive-contact">
                    <div><i class="icon-phone"></i> +250 788 301 234</div>
                    <div><i class="icon-mail_outline"></i> dg@rimplc.rw</div>
                </div>
            </div>
        </div>

        <!-- Directeur Général Adjoint -->
        <div class="executive-card">
            <div class="executive-social">
                <a href="#"><span class="icon-linkedin"></span></a>
                <a href="#"><span class="icon-mail_outline"></span></a>
            </div>
            <img src="images/executive-2.jpg" alt="Directeur Général Adjoint" class="executive-image" onerror="this.src='https://via.placeholder.com/400x300?text=Directeur+Adjoint'">
            <div class="executive-info">
                <div class="executive-title">Direction Générale Adjointe</div>
                <h2 class="executive-name">Marie Claire UWIMANA</h2>
                <div class="executive-position">Directeur Général Adjoint</div>
                <div class="executive-bio">
                    Experte en finance inclusive et développement communautaire. Ancienne consultante à la Banque Mondiale sur les projets d'inclusion financière en Afrique de l'Est.
                </div>
                <div class="executive-contact">
                    <div><i class="icon-phone"></i> +250 788 301 235</div>
                    <div><i class="icon-mail_outline"></i> dga@rimplc.rw</div>
                </div>
            </div>
        </div>

        <!-- Directeur des Opérations -->
        <div class="executive-card">
            <div class="executive-social">
                <a href="#"><span class="icon-linkedin"></span></a>
                <a href="#"><span class="icon-mail_outline"></span></a>
            </div>
            <img src="images/executive-3.jpg" alt="Directeur des Opérations" class="executive-image" onerror="this.src='https://via.placeholder.com/400x300?text=Directeur+Opérations'">
            <div class="executive-info">
                <div class="executive-title">Opérations</div>
                <h2 class="executive-name">Thierry HABIMANA</h2>
                <div class="executive-position">Directeur des Opérations</div>
                <div class="executive-bio">
                    Responsable du réseau national des 11 agences et 36 guichets. Expert en optimisation des processus et déploiement de solutions digitales.
                </div>
                <div class="executive-contact">
                    <div><i class="icon-phone"></i> +250 788 301 236</div>
                    <div><i class="icon-mail_outline"></i> operations@rimplc.rw</div>
                </div>
            </div>
        </div>

        <!-- Directeur Financier -->
        <div class="executive-card">
            <div class="executive-social">
                <a href="#"><span class="icon-linkedin"></span></a>
                <a href="#"><span class="icon-mail_outline"></span></a>
            </div>
            <img src="images/executive-4.jpg" alt="Directeur Financier" class="executive-image" onerror="this.src='https://via.placeholder.com/400x300?text=Directeur+Financier'">
            <div class="executive-info">
                <div class="executive-title">Finance</div>
                <h2 class="executive-name">Aimable NTIRENGANYA</h2>
                <div class="executive-position">Directeur Financier</div>
                <div class="executive-bio">
                    CPA, expert en gestion des risques financiers et reporting. Auparavant Senior Auditor chez PwC Rwanda. Membre de l'Institute of Certified Public Accountants.
                </div>
                <div class="executive-contact">
                    <div><i class="icon-phone"></i> +250 788 301 237</div>
                    <div><i class="icon-mail_outline"></i> finance@rimplc.rw</div>
                </div>
            </div>
        </div>

        <!-- Directeur des Crédits -->
        <div class="executive-card">
            <div class="executive-social">
                <a href="#"><span class="icon-linkedin"></span></a>
                <a href="#"><span class="icon-mail_outline"></span></a>
            </div>
            <img src="images/executive-5.jpg" alt="Directeur des Crédits" class="executive-image" onerror="this.src='https://via.placeholder.com/400x300?text=Directeur+Crédits'">
            <div class="executive-info">
                <div class="executive-title">Crédits</div>
                <h2 class="executive-name">Chantal MUKAMURERA</h2>
                <div class="executive-position">Directrice des Crédits</div>
                <div class="executive-bio">
                    Spécialiste en financement agricole et des PME. A développé les 10 produits de crédit de RIM plc, incluant les crédits agricoles, pêche, et récolte.
                </div>
                <div class="executive-contact">
                    <div><i class="icon-phone"></i> +250 788 301 238</div>
                    <div><i class="icon-mail_outline"></i> credits@rimplc.rw</div>
                </div>
            </div>
        </div>

        <!-- Directeur des Systèmes d'Information -->
        <div class="executive-card">
            <div class="executive-social">
                <a href="#"><span class="icon-linkedin"></span></a>
                <a href="#"><span class="icon-mail_outline"></span></a>
            </div>
            <img src="images/executive-6.jpg" alt="Directeur des Systèmes d'Information" class="executive-image" onerror="this.src='https://via.placeholder.com/400x300?text=Directeur+SI'">
            <div class="executive-info">
                <div class="executive-title">Systèmes d'Information</div>
                <h2 class="executive-name">Eric NIYONSABA</h2>
                <div class="executive-position">Directeur des Systèmes d'Information</div>
                <div class="executive-bio">
                    Pionnier du mobile banking *514# chez RIM plc. Expert en transformation digitale et cybersécurité. Plus de 12 ans dans le secteur fintech.
                </div>
                <div class="executive-contact">
                    <div><i class="icon-phone"></i> +250 788 301 239</div>
                    <div><i class="icon-mail_outline"></i> dsi@rimplc.rw</div>
                </div>
            </div>
        </div>

        <!-- Directeur des Ressources Humaines -->
        <div class="executive-card">
            <div class="executive-social">
                <a href="#"><span class="icon-linkedin"></span></a>
                <a href="#"><span class="icon-mail_outline"></span></a>
            </div>
            <img src="images/executive-7.jpg" alt="Directeur des RH" class="executive-image" onerror="this.src='https://via.placeholder.com/400x300?text=Directeur+RH'">
            <div class="executive-info">
                <div class="executive-title">Ressources Humaines</div>
                <h2 class="executive-name">Diane UMUHIRE</h2>
                <div class="executive-position">Directrice des Ressources Humaines</div>
                <div class="executive-bio">
                    Experte en développement des talents et culture d'entreprise. A mis en place les programmes de formation pour les 300+ employés de RIM plc.
                </div>
                <div class="executive-contact">
                    <div><i class="icon-phone"></i> +250 788 301 240</div>
                    <div><i class="icon-mail_outline"></i> rh@rimplc.rw</div>
                </div>
            </div>
        </div>

        <!-- Directeur Juridique -->
        <div class="executive-card">
            <div class="executive-social">
                <a href="#"><span class="icon-linkedin"></span></a>
                <a href="#"><span class="icon-mail_outline"></span></a>
            </div>
            <img src="images/executive-8.jpg" alt="Directeur Juridique" class="executive-image" onerror="this.src='https://via.placeholder.com/400x300?text=Directeur+Juridique'">
            <div class="executive-info">
                <div class="executive-title">Juridique & Conformité</div>
                <h2 class="executive-name">François KARANGWA</h2>
                <div class="executive-position">Directeur Juridique</div>
                <div class="executive-bio">
                    Avocat spécialisé en droit bancaire et financier. Garant de la conformité avec les régulations de la Banque Nationale du Rwanda.
                </div>
                <div class="executive-contact">
                    <div><i class="icon-phone"></i> +250 788 301 241</div>
                    <div><i class="icon-mail_outline"></i> juridique@rimplc.rw</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Organisation Structure -->
<div class="container mt-5">
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h2 class="section-title">Structure Organisationnelle</h2>
            <div class="rim-divider"></div>
        </div>
    </div>

    <div class="org-chart">
        <!-- Niveau 1 - Direction Générale -->
        <div class="org-level">
            <div class="org-node">
                <h4>Direction Générale</h4>
                <p>Directeur Général</p>
            </div>
        </div>

        <!-- Niveau 2 - Directions Centrales -->
        <div class="org-level">
            <div class="org-node">
                <h4>Direction Générale Adjointe</h4>
                <p>DGA</p>
            </div>
            <div class="org-node">
                <h4>Direction des Opérations</h4>
                <p>11 Agences, 36 Guichets</p>
            </div>
            <div class="org-node">
                <h4>Direction Financière</h4>
                <p>Finance, Comptabilité</p>
            </div>
        </div>

        <!-- Niveau 3 - Directions Fonctionnelles -->
        <div class="org-level">
            <div class="org-node">
                <h4>Direction des Crédits</h4>
                <p>10 Produits de Crédit</p>
            </div>
            <div class="org-node">
                <h4>Direction SI</h4>
                <p>Mobile Banking *514#</p>
            </div>
            <div class="org-node">
                <h4>Direction RH</h4>
                <p>300+ Employés</p>
            </div>
            <div class="org-node">
                <h4>Direction Juridique</h4>
                <p>Conformité BNR</p>
            </div>
        </div>

        <!-- Niveau 4 - Réseau National -->
        <div class="org-level">
            <div class="org-node">
                <h4>9 Diocèses</h4>
                <p>Réseau Interdiocésain</p>
            </div>
            <div class="org-node">
                <h4>78 Paroisses</h4>
                <p>Points de Service</p>
            </div>
            <div class="org-node">
                <h4>28 Districts</h4>
                <p>Couverture Nationale</p>
            </div>
        </div>
    </div>
</div>

<!-- Conseil d'Administration -->
<div class="board-section">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="section-title" style="color: var(--rim-blue);">Conseil d'Administration</h2>
                <div class="rim-divider"></div>
                <p class="lead mt-4">11 Actionnaires représentant l'Église Catholique et ses partenaires</p>
            </div>
        </div>

        <div class="board-grid">
            <!-- Président -->
            <div class="board-member">
                <div class="board-member-avatar">
                    <img src="images/board-1.jpg" alt="Président" onerror="this.src='https://via.placeholder.com/120x120?text=Président'">
                </div>
                <h3>Mgr. Antoine KAMBANDA</h3>
                <p>Président du Conseil</p>
                <p class="text-muted">Archidiocèse de Kigali</p>
            </div>

            <!-- Vice-Président -->
            <div class="board-member">
                <div class="board-member-avatar">
                    <img src="images/board-2.jpg" alt="Vice-Président" onerror="this.src='https://via.placeholder.com/120x120?text=Vice-Président'">
                </div>
                <h3>Mgr. Philippe RUKAMBA</h3>
                <p>Vice-Président</p>
                <p class="text-muted">Diocèse de Butare</p>
            </div>

            <!-- Administrateur - Caritas -->
            <div class="board-member">
                <div class="board-member-avatar">
                    <img src="images/board-3.jpg" alt="Caritas" onerror="this.src='https://via.placeholder.com/120x120?text=Caritas'">
                </div>
                <h3>Père Jean BOSCO</h3>
                <p>Administrateur</p>
                <p class="text-muted">Caritas Rwanda</p>
            </div>

            <!-- Administrateur - SANLAM -->
            <div class="board-member">
                <div class="board-member-avatar">
                    <img src="images/board-4.jpg" alt="SANLAM" onerror="this.src='https://via.placeholder.com/120x120?text=SANLAM'">
                </div>
                <h3>James MWANGI</h3>
                <p>Administrateur</p>
                <p class="text-muted">SANLAM Rwanda</p>
            </div>

            <!-- Administrateur - Diocèse -->
            <div class="board-member">
                <div class="board-member-avatar">
                    <img src="images/board-5.jpg" alt="Diocèse" onerror="this.src='https://via.placeholder.com/120x120?text=Diocèse'">
                </div>
                <h3>Mgr. Vincent HAROLIMANA</h3>
                <p>Administrateur</p>
                <p class="text-muted">Diocèse de Byumba</p>
            </div>

            <!-- Administrateur - Diocèse -->
            <div class="board-member">
                <div class="board-member-avatar">
                    <img src="images/board-6.jpg" alt="Diocèse" onerror="this.src='https://via.placeholder.com/120x120?text=Diocèse'">
                </div>
                <h3>Mgr. Jean Marie V.</h3>
                <p>Administrateur</p>
                <p class="text-muted">Diocèse de Nyundo</p>
            </div>
        </div>
    </div>
</div>

<!-- Call to Action - Join RIM -->
<div class="container mb-5">
    <div class="rim-card text-center p-5" style="background: linear-gradient(145deg, white, #f8faff);">
        <h2 class="text-rim-blue mb-4">Rejoignez l'équipe RIM plc</h2>
        <p class="lead mb-4">Nous recrutons des talents passionnés par l'inclusion financière et le développement communautaire</p>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="d-flex gap-3 justify-content-center">
                    <a href="careers.php" class="btn-rim">Voir les offres</a>
                    <a href="contact.php" class="btn-rim-outline">Nous contacter</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>