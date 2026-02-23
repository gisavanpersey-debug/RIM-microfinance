<!doctype html>
<html lang="en">
  <head>
    <title>Finances &mdash; RIM microfinance</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">
    <link rel="stylesheet" href="fonts/icomoon/style.css">
    <link rel="icon" href="images/logo.png">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/jquery-ui.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">

    <link rel="stylesheet" href="css/jquery.fancybox.min.css">

    <link rel="stylesheet" href="css/bootstrap-datepicker.css">

    <link rel="stylesheet" href="fonts/flaticon/font/flaticon.css">

    <link rel="stylesheet" href="css/aos.css">

    <link rel="stylesheet" href="css/style.css">
    
  </head>
  <style>
    .load{
      position: fixed;
      top:0;
      left:0;
      font-family: 'Open Sans', sans-serif;
      background: #0033A0; /* RIM plc Blue */
      height: 100vh;
      width: 100%;
      z-index: 99999999;
      display: flex;
      justify-content: center;
      align-items: center;
      overflow: hidden;
    }
    .load.acti{
      display:none;
    }
            .loading-container {
            text-align: center;
            animation: fadeIn 1s ease-in;
        }
        
        /* RIM Logo Animation */
        .rim-logo {
            margin-bottom: 30px;
        }
        
        .rim-logo h1 {
            color: #FFD700; /* Yellow */
            font-size: 48px;
            font-weight: 800;
            letter-spacing: 5px;
            text-shadow: 3px 3px 0 rgba(0,0,0,0.2);
            animation: pulse 2s infinite;
        }
        
        .rim-logo span {
            color: #FFFFFF;
            font-size: 24px;
            display: block;
            margin-top: 10px;
            letter-spacing: 8px;
        }
        
        /* Dotted Loader Animation */
        .dotted-loader {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin: 40px 0;
        }
        
        .dot {
            width: 20px;
            height: 20px;
            background: #FFD700; /* Yellow */
            border-radius: 50%;
            animation: bounce 1.4s infinite ease-in-out both;
        }
        
        .dot-1 { animation-delay: -0.32s; }
        .dot-2 { animation-delay: -0.16s; }
        .dot-3 { animation-delay: 0s; }
        .dot-4 { animation-delay: 0.16s; }
        .dot-5 { animation-delay: 0.32s; }
        
        /* Progress Bar */
        .progress-container {
            width: 300px;
            margin: 30px auto;
        }
        
        .progress-bar {
            width: 100%;
            height: 4px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            overflow: hidden;
            position: relative;
        }
        
        .progress-fill {
            position: absolute;
            width: 0%;
            height: 100%;
            background: #FFD700;
            animation: progress 2.5s ease-in-out forwards;
            border-radius: 10px;
        }

        .time{
  color: rgb(0, 0, 0);
    display: flex;
  align-items: center;
  gap: 1rem;
}

#clock{
  font-size: 1.3em;
  font-weight: bold;
  color: rgb(0, 0, 0);
}
  
        
        /* Loading Text */
        .loading-text {
            color: #FFD700;
            font-size: 18px;
            margin-top: 20px;
            text-transform: uppercase;
            letter-spacing: 4px;
            animation: pulse 1.5s infinite;
        }
        
        .slogan {
            color: #FFFFFF;
            font-size: 14px;
            margin-top: 20px;
            opacity: 0.9;
            font-style: italic;
        }
        
        /* Mission Statement */
        .mission {
            color: #FFD700;
            font-size: 12px;
            margin-top: 40px;
            max-width: 500px;
            padding: 0 20px;
            border-top: 1px solid rgba(255, 215, 0, 0.3);
            padding-top: 20px;
        }
        
        /* Animations */
        @keyframes bounce {
            0%, 80%, 100% { 
                transform: scale(0);
                opacity: 0.5;
            }
            40% { 
                transform: scale(1);
                opacity: 1;
                background: #FFD700;
                box-shadow: 0 0 15px #FFD700;
            }
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes progress {
            0% { width: 0%; }
            20% { width: 20%; }
            40% { width: 40%; }
            60% { width: 60%; }
            80% { width: 80%; }
            100% { width: 100%; }
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .rim-logo h1 { font-size: 36px; }
            .rim-logo span { font-size: 18px; }
            .dot { width: 15px; height: 15px; }
        }
        
        /* Additional Decorative Elements */
        .dots-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }
        
        .dots-background::before,
        .dots-background::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(circle, #FFD700 1px, transparent 1px);
            background-size: 50px 50px;
            opacity: 0.1;
        }
        
        .dots-background::after {
            background-size: 30px 30px;
            opacity: 0.05;
        }
  </style>
  <body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">
  <div class="load" id="load">
        <div class="loading-container">
        <div class="rim-logo">
          <img src="images/logo1.png" alt="">
            <h1>RIM plc.</h1>
            <span>MICROFINANCE</span>
        </div>
        
        <div class="dotted-loader">
            <div class="dot dot-1"></div>
            <div class="dot dot-2"></div>
            <div class="dot dot-3"></div>
            <div class="dot dot-4"></div>
            <div class="dot dot-5"></div>
        </div>
        
        <div class="progress-container">
            <div class="progress-bar">
                <div class="progress-fill"></div>
            </div>
        </div>
        
        <div class="loading-text">
            Empowering Communities
        </div>
        
        <div class="slogan">
            Enhancing Human Dignity Through Financial Inclusion
        </div>
        
        <div class="mission">
            "To enhance human dignity by helping people save money and access loans that improve their lives"
        </div>
    </div>
  </div>


  <div class="site-wrap">

    <div class="site-mobile-menu site-navbar-target">
      <div class="site-mobile-menu-header">
        <div class="site-mobile-menu-close mt-3">
          <span class="icon-close2 js-menu-toggle"></span>
        </div>
      </div>
      <div class="site-mobile-menu-body"></div>
    </div>
    <script>
              document.addEventListener("DOMContentLoaded", function () {

        function updateClock() {
            const now = new Date();

            const day = now.toLocaleDateString("en-US", { weekday: "long" });

            const h = String(now.getHours()).padStart(2, "0");
            const m = String(now.getMinutes()).padStart(2, "0");
            const s = String(now.getSeconds()).padStart(2, "0");

            document.getElementById("clock").innerText =
                day + " - " + h + ":" + m + ":" + s;
        }

        updateClock();                 // show immediately
        setInterval(updateClock, 1000); // update every second

    });
    </script>
<header  id="head">
  <div class="time">
    <div id="clock" style="color: #ffffff;"></div>
  </div>
      <div class="li">
              <!-- Social Media -->
      <li class="social"><a href="#" class="nav-link"><span class="icon-facebook"></span></a></li>
      <li class="social"><a href="#" class="nav-link"><span class="icon-twitter"></span></a></li>
      <li class="social"><a href="#" class="nav-link"><span class="icon-linkedin"></span></a></li>
      <li class="social"><a href="#" class="nav-link"><span class="icon-youtube"></span></a></li>

      </div>
</header>
<header class="site-navbar js-sticky-header site-navbar-target" role="banner">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-6 col-xl-2">
                <h1 class="mb-0 site-logo">  
                    <a href="index.php" class="h2 mb-0" style="display=flex;">
                      <img src="images/logo1.png" id="mylogo" alt="">
                        <!-- RIM plc<span class="text-primary">.</span> -->
                    </a>
                </h1>
            </div>
            
            <div class="col-12 col-md-10 d-none d-xl-block">
                <nav class="site-navigation position-relative text-right" role="navigation">
                    <ul class="site-menu main-menu js-clone-nav mr-auto d-none d-lg-block">
                        <!-- Main Navigation Items - RIM plc Official -->
                        <li class="active"><a href="#home-section" class="nav-link">Accueil</a></li>
                        
                        <li class="has-children">
                            <a href="#about-section" class="nav-link">À Propos</a>
                            <ul class="dropdown">
                                <li><a href="#history-section" class="nav-link">Notre Histoire</a></li>
                                <li><a href="#mission-vision-section" class="nav-link">Mission & Vision</a></li>
                                <li><a href="#team-section" class="nav-link">Équipe</a></li>
                                <li><a href="#board-section" class="nav-link">Conseil d'Administration</a></li>
                                <li><a href="#partners-section" class="nav-link">Partenaires</a></li>
                                <li><a href="#network-section" class="nav-link">Réseau Interdiocésain</a></li>
                            </ul>
                        </li>
                        
                        <li class="has-children">
                            <a href="#products-section" class="nav-link">Produits & Services</a>
                            <ul class="dropdown">
                                <li class="has-children">
                                    <a href="#savings-section">Épargne</a>
                                    <ul class="dropdown">
                                        <li><a href="#regular-savings">Compte Épargne Régulier</a></li>
                                        <li><a href="#fixed-savings">Épargne à Terme</a></li>
                                        <li><a href="#youth-savings">Compte Jeune</a></li>
                                        <li><a href="#group-savings">Épargne de Groupe</a></li>
                                    </ul>
                                </li>
                                <li class="has-children">
                                    <a href="#loans-section">Crédits</a>
                                    <ul class="dropdown">
                                        <li><a href="#agriculture-loan">Crédit Agricole</a></li>
                                        <li><a href="#business-loan">Crédit Commercial</a></li>
                                        <li><a href="#education-loan">Crédit Éducation</a></li>
                                        <li><a href="#housing-loan">Crédit Logement</a></li>
                                        <li><a href="#equipment-loan">Crédit Équipement</a></li>
                                        <li><a href="#salary-loan">Crédit sur Salaire</a></li>
                                    </ul>
                                </li>
                                <li><a href="#mobile-banking">Mobile Banking (*514#)</a></li>
                                <li><a href="#insurance">Assurance Santé</a></li>
                                <li><a href="#money-transfer">Transfert d'Argent</a></li>
                            </ul>
                        </li>
                        
                        <li class="has-children">
                            <a href="#branches-section" class="nav-link">Succursales</a>
                            <ul class="dropdown">
                                <li><a href="directors.php">Kigali (Siège)</a></li>
                                <li class="has-children">
                                    <a href="#dioceses">Diocèses</a>
                                    <ul class="dropdown">
                                        <li><a href="#kigali-diocese">Archidiocèse de Kigali</a></li>
                                        <li><a href="#butare">Diocèse de Butare</a></li>
                                        <li><a href="#byumba">Diocèse de Byumba</a></li>
                                        <li><a href="#cyangugu">Diocèse de Cyangugu</a></li>
                                        <li><a href="#gikongoro">Diocèse de Gikongoro</a></li>
                                        <li><a href="#kibungo">Diocèse de Kibungo</a></li>
                                        <li><a href="#kibuye">Diocèse de Kibuye</a></li>
                                        <li><a href="#nyundo">Diocèse de Nyundo</a></li>
                                        <li><a href="#ruhengeri">Diocèse de Ruhengeri</a></li>
                                    </ul>
                                </li>
                                <li class="has-children">
                                    <a href="#agence">AGENCE</a>
                                    <ul class="dropdown">
                                        <li><a href="#">AGENCE de Kigali</a></li>
                                        <li><a href="#butare">AGENCE de Gitarama</a></li>
                                        <li><a href="#byumba">AGENCE de Butare</a></li>
                                        <li><a href="#">AGENCE de Gikongoro</a></li>
                                        <li><a href="#gikongoro">AGENCE de Gisenyi</a></li>
                                        <li><a href="#kibungo">AGENCE de Ruhengeri</a></li>
                                        <li><a href="#kibuye"> de Byumba</a></li>
                                        <li><a href="#nyundo">AGENCE de Nyagatare</a></li>
                                        <li><a href="#ruhengeri">AGENCE de kibungo</a></li>
                                        <li><a href="agencies/cyangugu.php">AGENCE de cyangugu</a></li>
                                    </ul>
                                </li>
                                <li><a href="#branches-map">Carte des Succursales</a></li>
                            </ul>
                        </li>
                        
                        <li class="has-children">
                            <a href="#media-section" class="nav-link">Médias</a>
                            <ul class="dropdown">
                                <li><a href="#gallery-section">Galerie</a></li>
                                <li><a href="#videos">Vidéos</a></li>
                                <li><a href="#publications">Publications</a></li>
                                <li><a href="#press-releases">Communiqués</a></li>
                                <li><a href="#blog-section">Blog</a></li>
                            </ul>
                        </li>
                        
                        <!-- <li><a href="#impact-section" class="nav-link">Impact Social</a></li>
                        <li><a href="#faq-section" class="nav-link">FAQ</a></li> -->
                        <li><a href="#contact-section" class="nav-link">Contact</a></li>
                        
                        <!-- Language Switcher -->
                               <li class="has-children">
          <a href="#language" class="nav-link"><span class="icon-globe"></span> FR</a>
          <ul class="dropdown">
              <li><a href="#fr">Français</a></li>
              <li><a href="#en">English</a></li>
              <li><a href="#kin">Kinyarwanda</a></li>
          </ul>
      </li>
                    </ul>
                </nav>
            </div>
            
            <div class="col-6 d-inline-block d-xl-none ml-md-0 py-3" style="position: relative; top: 3px;">
                <a href="#" class="site-menu-toggle js-menu-toggle float-right">
                    <span class="icon-menu h3"></span>
                </a>
            </div>
        </div>
    </div>
</header>

  
     
    <div class="site-blocks-cover overlay" style="background-image: url(images/centenery.jpg);" data-aos="fade" id="home-section">

      <div class="container">
        <div class="row align-items-center justify-content-center">

          
          <div class="col-md-10 mt-lg-5 text-center">
            <div class="single-text owl-carousel">
              <div class="slide">
                <h1 class="text-uppercase" data-aos="fade-up">Banking Solutions</h1>
                <p class="mb-5 desc"  data-aos="fade-up" data-aos-delay="100">To enhance human dignity by helping people save money and access loans that improve their lives</p>
                <div data-aos="fade-up" data-aos-delay="100">
                  <a href="#" target="_blank" class="btn  btn-primary mr-2 mb-2">Get In Touch</a>
                </div>
              </div>

              <div class="slide">
                <h1 class="text-uppercase" data-aos="fade-up">Financing Solutions</h1>
                <p class="mb-5 desc" data-aos="fade-up" data-aos-delay="100">RIM Plc offers financial products and services including:Youth accounts,Agriculture,
                  Entrepreneurial activities,Education fees and health insurance payments,Equipment purchases,Building or renovating homes.
                </p>
                <div data-aos="fade-up" data-aos-delay="100">
                  <a href="#" target="_blank" class="btn  btn-primary mr-2 mb-2">Get In Touch</a>
                </div>
              </div>

              <div class="slide">
                <h1 class="text-uppercase" data-aos="fade-up">Savings Accounts</h1>
                <p class="mb-5 desc" data-aos="fade-up" data-aos-delay="100">Regular savings accounts
         Fixed-term savingsYouth accounts (often with no account fees)Loans</p>
                <div data-aos="fade-up" data-aos-delay="100">
                  <a href="#" target="_blank" class="btn  btn-primary mr-2 mb-2">Get In Touch</a>
                </div>
              </div>

            </div>
          </div>
            
        </div>
      </div>

      <a href="#next" class="mouse smoothscroll">
        <span class="mouse-icon">
          <span class="mouse-wheel"></span>
        </span>
      </a>
    </div>  


    <div class="site-section cta-big-image" id="about-section">
      <div class="container">
        <div class="row mb-5 justify-content-center">
          <div class="col-md-8 text-center">
            <h2 class="section-title mb-3" data-aos="fade-up" data-aos-delay="">About Us</h2>
            <p class="lead" data-aos="fade-up" data-aos-delay="100">The Catholic Church in Rwanda, committed to ensuring the holistic development of humanity through development structures, decided to focus its efforts on the microfinance sector. Within this framework, the nine Catholic dioceses of Rwanda, Caritas Rwanda, and SAHAM Ltd established the Interdiocesan Microfinance Network (RIM Ltd) with the mission of enhancing human dignity.
 In November 2000, the successful experience of this project led to the creation of a microfinance program called NKUNGANIRE. At the same time, following the Nkunganire model, other programs were launched in the seven other dioceses: Gitarama, Butare, Gikongoro, Nyundo, Ruhengeri, Byumba, and Kibungo.</p>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-6 mb-5" data-aos="fade-up" data-aos-delay="">
            <figure class="circle-bg">
            <img src="images/img_2.jpg" alt="Free Website Template by Free-Template.co" class="img-fluid">
            </figure>
          </div>
          <div class="col-lg-5 ml-auto" data-aos="fade-up" data-aos-delay="100">
            
            <h3 class="text-black mb-4">We Solve Your Financial Problem</h3>

            <p>Regular savings accountsFixed-term savingsYouth accounts (often with no account fees)Loans</p>

            <p>RIM may also help clients without enough collateral by supporting group guarantees or working with partners like the Business Development Fund (BDF) to secure loan guarantees.</p>
            
          </div>
        </div>    
        
      </div>  
    </div>

    <div class="site-section" id="next">
      <div class="container">
        <div class="row mb-5">
          <div class="col-md-4 text-center" data-aos="fade-up" data-aos-delay="">
            <img src="images/flaticon-svg/svg/001-wallet.svg" alt="Free Website Template by Free-Template.co" class="img-fluid w-25 mb-4">
            <h3 class="card-title">Money Savings</h3>
            <p>Regular savings accountsFixed-term savingsYouth accounts (often with no account fees)</p>
          </div>
          <div class="col-md-4 text-center" data-aos="fade-up" data-aos-delay="100">
            <img src="images/flaticon-svg/svg/004-cart.svg" alt="Free Website Template by Free-Template.co" class="img-fluid w-25 mb-4">
            <h3 class="card-title">Online Shoppings</h3>
            <p>RIM plc helps you to to withdraw money from your account so that you can perform online shopping you can use Mobile Banking press *514# .</p>
          </div>
          <div class="col-md-4 text-center" data-aos="fade-up" data-aos-delay="200">
            <img src="images/flaticon-svg/svg/006-credit-card.svg" alt="Free Website Template by Free-Template.co" class="img-fluid w-25 mb-4">
            <h3 class="card-title">Credit / Debit Cards</h3>
            <p>RIM plc offer you cards for paying every where you go. </p>
          </div>

        </div>

        <div class="row">
          <div class="col-lg-6 mb-5" data-aos="fade-up" data-aos-delay="">
            <figure class="circle-bg">
            <img src="images/about_2.jpg" alt="Free Website Template by Free-Template.co" class="img-fluid">
            </figure>
          </div>
          <div class="col-lg-5 ml-auto" data-aos="fade-up" data-aos-delay="100">
            <div class="mb-4">
              <h3 class="h3 mb-4 text-black">Banking Solutions Is Our Priority</h3>
              <p>RIM Plc is not a regular bank, but a microfinance institution, which means it focuses on financial inclusion — helping people and small businesses who might not be served by big banks get access to savings and loans they need for livelihood improvement and business growth.</p>
              
            </div>
              
            <div class="mb-4">
              <ul class="list-unstyled ul-check success">
                <li>Savings and credit groups</li>
                <li>Small businesses and cooperatives</li>
                <li>Rural farmers and traders</li>
              </ul>
              
            </div>

            
            
            
          </div>
        </div>
      </div>
    </div>

    

    
    <section class="site-section border-bottom" id="team-section">
      <div class="container">
        <div class="row mb-5 justify-content-center">
          <div class="col-md-8 text-center">
            <h2 class="section-title mb-3" data-aos="fade-up" data-aos-delay="">Meet Team</h2>
            <p class="lead" data-aos="fade-up" data-aos-delay="100">A small river named Duden flows by their place and supplies it with the necessary regelialia.</p>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="">
            <div class="team-member">
              <figure>
                <ul class="social">
                  <li><a href="#"><span class="icon-facebook"></span></a></li>
                  <li><a href="#"><span class="icon-twitter"></span></a></li>
                  <li><a href="#"><span class="icon-linkedin"></span></a></li>
                  <li><a href="#"><span class="icon-instagram"></span></a></li>
                </ul>
                <img src="images/gisa.jpg" alt="Image" class="img-fluid">
              </figure>
              <div class="p-3">
                <h3>GISA Van persie</h3>
                <span class="position">Accountant</span>
              </div>
            </div>
          </div>

          <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="100">
            <div class="team-member">
              <figure>
                <ul class="social">
                  <li><a href="#"><span class="icon-facebook"></span></a></li>
                  <li><a href="#"><span class="icon-twitter"></span></a></li>
                  <li><a href="#"><span class="icon-linkedin"></span></a></li>
                  <li><a href="#"><span class="icon-instagram"></span></a></li>
                </ul>
                <img src="images/person_2.jpg" alt="Image" class="img-fluid">
              </figure>
              <div class="p-3">
                <h3>UMUHOZA Queen</h3>
                <span class="position">Bank Teller</span>
              </div>
            </div>
          </div>

          <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="200">
            <div class="team-member">
              <figure>
                <ul class="social">
                  <li><a href="#"><span class="icon-facebook"></span></a></li>
                  <li><a href="#"><span class="icon-twitter"></span></a></li>
                  <li><a href="#"><span class="icon-linkedin"></span></a></li>
                  <li><a href="#"><span class="icon-instagram"></span></a></li>
                </ul>
                <img src="IMG_20250814_225522_020.webp" alt="Image" class="img-fluid">
              </figure>
              <div class="p-3">
                <h3>Ishimwe cedrick</h3>
                <span class="position">Bank Teller</span>
              </div>
            </div>
          </div>

          
          
        </div>
      </div>
    </section>

    <section class="site-section" id="gallery-section" data-aos="fade">
      

      <div class="container">

        <div class="row mb-3">
          <div class="col-12 text-center">
            <h2 class="section-title mb-3">Gallery</h2>
          </div>
        </div>

        
        
        <div id="posts" class="row no-gutter">
          <div class="item web col-sm-6 col-md-4 col-lg-4 col-xl-3 mb-4">
            <a href="images/logo.png" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/logo.png">
            </a>
          </div>
          <div class="item web col-sm-6 col-md-4 col-lg-4 col-xl-3 mb-4">
            <a href="images/flyer.png" class="item-wrap fancybox" data-fancybox="gallery2">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/flyer.png">
            </a>
          </div>

          <div class="item brand col-sm-6 col-md-4 col-lg-4 col-xl-3 mb-4">
            <a href="images/centenery.jpg" class="item-wrap fancybox" data-fancybox="gallery2">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/centenery.jpg">
            </a>
          </div>

          <div class="item design col-sm-6 col-md-4 col-lg-4 col-xl-3 mb-4">

            <a href="images/head2.jpg" class="item-wrap fancybox" data-fancybox="gallery2">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/head2.jpg">
            </a>

          </div>

          <div class="item web col-sm-6 col-md-4 col-lg-4 col-xl-3 mb-4">
            <a href="images/img_1.jpg" class="item-wrap fancybox" data-fancybox="gallery2">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/img_1.jpg">
            </a>
          </div>

          <div class="item brand col-sm-6 col-md-4 col-lg-4 col-xl-3 mb-4">
            <a href="images/hero_2.jpg" class="item-wrap fancybox" data-fancybox="gallery2">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/hero_2.jpg">
            </a>
          </div>

          <div class="item web col-sm-6 col-md-4 col-lg-4 col-xl-3 mb-4">
            <a href="images/about_2.jpg" class="item-wrap fancybox" data-fancybox="gallery2">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/about_2.jpg">
            </a>
          </div>

          <div class="item design col-sm-6 col-md-4 col-lg-4 col-xl-3 mb-4">
            <a href="images/img_3.jpg" class="item-wrap fancybox" data-fancybox="gallery2">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/img_3.jpg">
            </a>
          </div>

          <div class="item web col-sm-6 col-md-4 col-lg-4 col-xl-3 mb-4">
            <a href="images/img_4.jpg" class="item-wrap fancybox" data-fancybox="gallery2">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/img_4.jpg">
            </a>
          </div>

          <div class="item design col-sm-6 col-md-4 col-lg-4 col-xl-3 mb-4">
            <a href="images/img_5.jpg" class="item-wrap fancybox" data-fancybox="gallery2">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/img_5.jpg">
            </a>
          </div>

          <div class="item brand col-sm-6 col-md-4 col-lg-4 col-xl-3 mb-4">
            <a href="images/img_1.jpg" class="item-wrap fancybox" data-fancybox="gallery2">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/img_1.jpg">
            </a>
          </div>

          <div class="item design col-sm-6 col-md-4 col-lg-4 col-xl-3 mb-4">
            <a href="images/img_2.jpg" class="item-wrap fancybox" data-fancybox="gallery2">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/img_2.jpg">
            </a>
          </div>

          
        </div>
      </div>

    </section>


    <section class="site-section">
      <div class="container">

        <div class="row mb-5 justify-content-center">
          <div class="col-md-7 text-center">
            <h2 class="section-title mb-3" data-aos="fade-up" data-aos-delay="">How It Works</h2>
            <p class="lead" data-aos="fade-up" data-aos-delay="100">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Voluptas fugiat molestiae eligendi repudiandae error?</p>
          </div>
        </div>
        
        <div class="row align-items-lg-center" >
          <div class="col-lg-6 mb-5" data-aos="fade-up" data-aos-delay="">

            <div class="owl-carousel slide-one-item-alt">
              <img src="images/flyer.png" alt="Image" class="img-fluid">
              <img src="images/img_2.jpg" alt="Image" class="img-fluid">
              <img src="images/img_3.jpg" alt="Image" class="img-fluid">
            </div>
            <div class="custom-direction">
              <a href="#" class="custom-prev"><span><span class="icon-keyboard_backspace"></span></span></a><a href="#" class="custom-next"><span><span class="icon-keyboard_backspace"></span></span></a>
            </div>

          </div>
          <div class="col-lg-5 ml-auto" data-aos="fade-up" data-aos-delay="100">
            
            <div class="owl-carousel slide-one-item-alt-text">
              <div>
                <h2 class="section-title mb-3">01. Online Applications</h2>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Cumque nisi, deserunt necessitatibus odio magnam nihil illum
                  neque voluptas?</p>

                <p><a href="#" class="btn btn-primary mr-2 mb-2">Learn More</a></p>
              </div>
              <div>
                <h2 class="section-title mb-3">02. Get an approval</h2>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Cumque nisi, deserunt necessitatibus odio magnam nihil illum neque voluptas?</p>
                <p><a href="#" class="btn btn-primary mr-2 mb-2">Learn More</a></p>
              </div>
              <div>
                <h2 class="section-title mb-3">03. Card delivery</h2>
                <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Inventore sapiente labore eius ullam? Iusto?</p>

                <p><a href="#" class="btn btn-primary mr-2 mb-2">Learn More</a></p>
              </div>
              
            </div>
            
          </div>
        </div>
      </div>
    </section>

    
    

    <section class="site-section border-bottom bg-light" id="services-section">
      <div class="container">
        <div class="row mb-5">
          <div class="col-12 text-center" data-aos="fade">
            <h2 class="section-title mb-3">Our Services</h2>
          </div>
        </div>
        <div class="row align-items-stretch">
          <div class="col-md-6 col-lg-4 mb-4 mb-lg-4" data-aos="fade-up">
            <div class="unit-4">
              <div class="unit-4-icon">
                <img src="images/flaticon-svg/svg/001-wallet.svg" alt="Free Website Template by Free-Template.co" class="img-fluid w-25 mb-4">
              </div>
              <div>
                <h3>LOAN products</h3>
                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ratione animi tempora sint hic quod!</p>
                <p><a href="#">Learn More</a></p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 mb-4 mb-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="unit-4">
              <div class="unit-4-icon">
                <img src="images/flaticon-svg/svg/006-credit-card.svg" alt="Free Website Template by Free-Template.co" class="img-fluid w-25 mb-4">
              </div>
              <div>
                <h3>Credit Card</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Asperiores nemo beatae minus incidunt voluptates?</p>
                <p><a href="#">Learn More</a></p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 mb-4 mb-lg-4" data-aos="fade-up" data-aos-delay="200">
            <div class="unit-4">
              <div class="unit-4-icon">
                <img src="images/flaticon-svg/svg/002-rich.svg" alt="Free Website Template by Free-Template.co" class="img-fluid w-25 mb-4">
              </div>
              <div>
                <h3>savings</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolores optio veritatis aperiam consequuntur qui.</p>
                <p><a href="#">Learn More</a></p>
              </div>
            </div>
          </div>


          <div class="col-md-6 col-lg-4 mb-4 mb-lg-4" data-aos="fade-up" data-aos-delay="">
            <div class="unit-4">
              <div class="unit-4-icon">
                <img src="images/flaticon-svg/svg/003-notes.svg" alt="Free Website Template by Free-Template.co" class="img-fluid w-25 mb-4">
              </div>
              <div>
                <h3>Insurance</h3>
                <p> Precision Engineering, Precision Protection
At RIM plc, we understand that your machinery and capital assets are the backbone of your operations. Our insurance solutions are engineered with the same rigor as our manufacturing processes. We don't just offer generic policies; we offer bespoke risk transfer mechanisms designed to minimize downtime and protect your balance sheet.</p>
                <p><a href="#">Learn More</a></p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 mb-4 mb-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="unit-4">
              <div class="unit-4-icon">
                <img src="images/flaticon-svg/svg/004-cart.svg" alt="Free Website Template by Free-Template.co" class="img-fluid w-25 mb-4">
              </div>
              <div>
                <h3>Financial Investment</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Cumque odio voluptatibus repellat hic officia quibusdam!</p>
                <p><a href="#">Learn More</a></p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 mb-4 mb-lg-4" data-aos="fade-up" data-aos-delay="200">
            <div class="unit-4">
              <div class="unit-4-icon">
                <img src="images/flaticon-svg/svg/005-megaphone.svg" alt="Free Website Template by Free-Template.co" class="img-fluid w-25 mb-4">
              </div>
              <div>
                <h3>Financial Management</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. In, iusto eaque velit saepe nobis ipsa?</p>
                <p><a href="#">Learn More</a></p>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <section class="site-section testimonial-wrap" id="testimonials-section" data-aos="fade">
      <div class="container">
        <div class="row mb-5">
          <div class="col-12 text-center">
            <h2 class="section-title mb-3">Happy Customers</h2>
          </div>
        </div>
      </div>
      <div class="slide-one-item home-slider owl-carousel">
          <div>
            <div class="testimonial">
              
              <blockquote class="mb-5">
                <p>&ldquo;Lorem ipsum dolor sit, amet consectetur adipisicing elit. Deleniti tenetur ad perspiciatis quam atque eius quia suscipit repudiandae animi voluptatem.&rdquo;</p>
              </blockquote>

              <figure class="mb-4 d-flex align-items-center justify-content-center">
                <div><img src="images/person_1.jpg" alt="Image" class="w-50 img-fluid mb-3"></div>
                <p>SAFARI Bright</p>
              </figure>
            </div>
          </div>
          <div>
            <div class="testimonial">

              <blockquote class="mb-5">
                <p>&ldquo;Lorem ipsum, dolor sit amet consectetur adipisicing elit. Voluptates exercitationem ut totam distinctio magnam quisquam, unde iure. Labore!.&rdquo;</p>
              </blockquote>
              <figure class="mb-4 d-flex align-items-center justify-content-center">
                <div><img src="images/person_2.jpg" alt="Image" class="w-50 img-fluid mb-3"></div>
                <p>CYIZA Benjamin</p>
              </figure>
              
            </div>
          </div>

          <div>
            <div class="testimonial">

              <blockquote class="mb-5">
                <p>&ldquo;Lorem ipsum dolor sit amet consectetur adipisicing elit. Maxime eligendi odio nihil officia quasi nostrum, ipsa est? Culpa, ullam dolorem!&rdquo;</p>
              </blockquote>
              <figure class="mb-4 d-flex align-items-center justify-content-center">
                <div><img src="images/person_3.jpg" alt="Image" class="w-50 img-fluid mb-3"></div>
                <p>BANANAWE MUGISHA Arsene</p>
              </figure>

              
            </div>
          </div>

          <div>
            <div class="testimonial">

              <blockquote class="mb-5">
                <p>&ldquo;Lorem ipsum dolor sit amet consectetur adipisicing elit. Nihil veniam tempora beatae animi in sapiente quos maiores ex aut.&rdquo;</p>
              </blockquote>
              <figure class="mb-4 d-flex align-items-center justify-content-center">
                <div><img src="images/person_1.jpg" alt="Image" class="w-50 img-fluid mb-3"></div>
                <p>MUKUNZI Clever</p>
              </figure>

            </div>
          </div>

        </div>
    </section>

    <section class="site-section bg-light" id="pricing-section">
      <div class="container">
        <div class="row mb-5">
          <div class="col-12 text-center" data-aos="fade-up">
            <h2 class="section-title mb-3">Pricing</h2>
          </div>
        </div>
        <div class="row mb-5">
          <div class="col-md-6 mb-4 mb-lg-0 col-lg-4" data-aos="fade-up" data-aos-delay="">
            <div class="pricing">
              <h3 class="text-center text-black">Basic</h3>
              <div class="price text-center mb-4 ">
                <span><span>$47</span> / year</span>
              </div>
              <ul class="list-unstyled ul-check success mb-5">
                
                <li>Officia quaerat eaque neque</li>
                <li>Possimus aut consequuntur incidunt</li>
                <li class="remove">Lorem ipsum dolor sit amet</li>
                <li class="remove">Consectetur adipisicing elit</li>
                <li class="remove">Dolorum esse odio quas architecto sint</li>
              </ul>
              <p class="text-center">
                <a href="#" class="btn btn-secondary">Buy Now</a>
              </p>
            </div>
          </div>

          <div class="col-md-6 mb-4 mb-lg-0 col-lg-4 pricing-popular" data-aos="fade-up" data-aos-delay="100">
            <div class="pricing">
              <h3 class="text-center text-black">Premium</h3>
              <div class="price text-center mb-4 ">
                <span><span>$200</span> / year</span>
              </div>
              <ul class="list-unstyled ul-check success mb-5">
                
                <li>Officia quaerat eaque neque</li>
                <li>Possimus aut consequuntur incidunt</li>
                <li>Lorem ipsum dolor sit amet</li>
                <li>Consectetur adipisicing elit</li>
                <li class="remove">Dolorum esse odio quas architecto sint</li>
              </ul>
              <p class="text-center">
                <a href="#" class="btn btn-primary">Buy Now</a>
              </p>
            </div>
          </div>

          <div class="col-md-6 mb-4 mb-lg-0 col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <div class="pricing">
              <h3 class="text-center text-black">Professional</h3>
              <div class="price text-center mb-4 ">
                <span><span>$750</span> / year</span>
              </div>
              <ul class="list-unstyled ul-check success mb-5">
                
                <li>Officia quaerat eaque neque</li>
                <li>Possimus aut consequuntur incidunt</li>
                <li>Lorem ipsum dolor sit amet</li>
                <li>Consectetur adipisicing elit</li>
                <li>Dolorum esse odio quas architecto sint</li>
              </ul>
              <p class="text-center">
                <a href="#" class="btn btn-secondary">Buy Now</a>
              </p>
            </div>
          </div>
        </div>
        
        <div class="row site-section" id="faq-section">
          <div class="col-12 text-center" data-aos="fade">
            <h2 class="section-title">Frequently Ask Questions</h2>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-6">
            
            <div class="mb-5" data-aos="fade-up" data-aos-delay="100">
            <h3 class="text-black h4 mb-4">🏦 What is RIM Plc?</h3>
            <p>RIM Plc stands for Réseau Interdiocésain de Microfinance PLC.
It is a microfinance institution in Rwanda that provides financial services like savings and loans to individuals and groups, especially low-income people and small businesses.</p>
            </div>
            
            <div class="mb-5" data-aos="fade-up" data-aos-delay="100">
              <h3 class="text-black h4 mb-4">📅 History & Origin</h3>
              <p>Founded: May 6, 2004.

              Created by: The Catholic Church of Rwanda, with support from organizations like Caritas Rwanda and SAHAM Ltd.

              The idea grew out of earlier community microfinance efforts like the Poverty Lending Pilot Project and the NKUNGANIRE program.

              Licensed by the National Bank of Rwanda to operate as a deposit-taking microfinance institution.

              Originally it was a public limited company, but later became a private company limited by shares under Rwandan commercial law.</p>
            </div>

            <div class="mb-5" data-aos="fade-up" data-aos-delay="100">
            <h3 class="text-black h4 mb-4">🌍 Where It Operates</h3>
            <p>RIM Plc’s head office is in Kigali (Centenary House, KN 4 Avenue 8).

It has branches and sub-branches throughout Rwanda — covering all 9 Catholic dioceses and many districts in the country.

It operates across the country’s 4 provinces and Kigali city, serving both rural and urban clients.</p>
            </div>
            
            <div class="mb-5" data-aos="fade-up" data-aos-delay="100">
              <h3 class="text-black h4 mb-4">🎯 Mission & Vision</h3>
              <p>Mission: To enhance human dignity by helping people save money and access loans that improve their lives.

It works especially with economically active poor groups, supporting poverty reduction, entrepreneurship, and economic development.

Vision: To become one of the most efficient and widely-networked microfinance institutions in Rwanda.</p>
            </div>
          </div>
          <div class="col-lg-6">

            <div class="mb-5" data-aos="fade-up" data-aos-delay="100">
              <h3 class="text-black h4 mb-4">💰 What Services RIM Plc Offers</h3>
              <p>RIM Plc offers financial products and services including:

Savings

Regular savings accounts

Fixed-term savings

Youth accounts (often with no account fees)

Loans

Loans for:

Agriculture (farming, livestock, crops)

Business / trading

On-salary loans for workers

Entrepreneurial activities

Education fees and health insurance payments

Equipment purchases

Building or renovating homes

RIM may also help clients without enough collateral by supporting group guarantees or working with partners like the Business Development Fund (BDF) to secure loan guarantees.</p>
            </div>
            
            <div class="mb-5" data-aos="fade-up" data-aos-delay="100">
              <h3 class="text-black h4 mb-4">👥 Who Can Use RIM Plc</h3>
              <p>Its services are designed for a wide range of people, including:

Individuals

Savings and credit groups

Small businesses and cooperatives

Rural farmers and traders

People who may not qualify for traditional bank loans</p>
            </div>

            <div class="mb-5" data-aos="fade-up" data-aos-delay="100">
            <h3 class="text-black h4 mb-4">📊 Some Additional Facts</h3>
            <p></p>
            </div>
            
            <div class="mb-5" data-aos="fade-up" data-aos-delay="100">
              <h3 class="text-black h4 mb-4">What available is refund period?</h3>
              <p>RIM has many branches and service points across Rwanda — about 11 main branches and dozens of sub-branches.

Customers include hundreds of thousands of people (the exact number can change each year).

RIM has been recognized for good financial management in industry awards.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="site-section" id="about-section">
      <div class="container">

        <div class="row">
          <div class="col-lg-6 mb-5" data-aos="fade-up" data-aos-delay="">
            <figure class="circle-bg">
            <img src="images/img_4.jpg" alt="Free Website Template by Free-Template.co" class="img-fluid">
            </figure>
          </div>
          <div class="col-lg-5 ml-auto" data-aos="fade-up" data-aos-delay="100">
            

            <div class="row">

              
              
              <div class="col-12 mb-4" data-aos="fade-up" data-aos-delay="">
                <div class="unit-4 d-flex">
                  <div class="unit-4-icon mr-4 mb-3"><span class="text-primary flaticon-head"></span></div>
                  <div>
                    <h3>Bank Loan</h3>
                    <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
                    <p class="mb-0"><a href="#">Learn More</a></p>
                  </div>
                </div>
              </div>
              <div class="col-12 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="unit-4 d-flex">
                  <div class="unit-4-icon mr-4 mb-3"><span class="text-primary flaticon-smartphone"></span></div>
                  <div>
                    <h3>Banking Consulation </h3>
                    <p>Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean.</p>
                    <p class="mb-0"><a href="#">Learn More</a></p>
                  </div>
                </div>
              </div>
            </div>


            
          </div>
        </div>

        
      </div>
    </section>
  
    
    

    <section class="site-section" id="blog-section">
      <div class="container">
        <div class="row mb-5">
          <div class="col-12 text-center" data-aos="fade">
            <h2 class="section-title mb-3">Our Blog</h2>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 col-lg-4 mb-4 mb-lg-4" data-aos="fade-up" data-aos-delay="">
            <div class="h-entry">
              <a href="single.html">
                <img src="images/img_1.jpg" alt="Image" class="img-fluid">
              </a>
              <h2 class="font-size-regular"><a href="#">Banking is good for business? Why?</a></h2>
              <div class="meta mb-4">Ham Brook <span class="mx-2">&bullet;</span> Jan 18, 2019<span class="mx-2">&bullet;</span> <a href="#">News</a></div>
              <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Natus eligendi nobis ea maiores sapiente veritatis reprehenderit suscipit quaerat rerum voluptatibus a eius.</p>
              <p><a href="#">Continue Reading...</a></p>
            </div> 
          </div>
          <div class="col-md-6 col-lg-4 mb-4 mb-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="h-entry">
              <a href="single.html">
                <img src="images/img_4.jpg" alt="Image" class="img-fluid">
              </a>
              <h2 class="font-size-regular"><a href="#">Banking is good for business? Why?</a></h2>
              <div class="meta mb-4">James Phelps <span class="mx-2">&bullet;</span> Jan 18, 2019<span class="mx-2">&bullet;</span> <a href="#">News</a></div>
              <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Natus eligendi nobis ea maiores sapiente veritatis reprehenderit suscipit quaerat rerum voluptatibus a eius.</p>
              <p><a href="#">Continue Reading...</a></p>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 mb-4 mb-lg-4" data-aos="fade-up" data-aos-delay="200">
            <div class="h-entry">
              <a href="single.html">
                <img src="images/img_3.jpg" alt="Image" class="img-fluid">
              </a>
              <h2 class="font-size-regular"><a href="#">Banking is good for business? Why?</a></h2>
              <div class="meta mb-4">James Phelps <span class="mx-2">&bullet;</span> Jan 18, 2019<span class="mx-2">&bullet;</span> <a href="#">News</a></div>
              <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Natus eligendi nobis ea maiores sapiente veritatis reprehenderit suscipit quaerat rerum voluptatibus a eius.</p>
              <p><a href="#">Continue Reading...</a></p>
            </div> 
          </div>
          
        </div>
      </div>
    </section>

   


    <section class="site-section bg-light" id="contact-section" data-aos="fade">
      <div class="container">
        <div class="row mb-5">
          <div class="col-12 text-center">
            <h2 class="section-title mb-3">Contact Us</h2>
          </div>
        </div>
        <div class="row mb-5">
          


          <div class="col-md-4 text-center">
            <p class="mb-4">
              <span class="icon-room d-block h2 text-primary"></span>
              <span> Kigali (Centenary House, KN 4 Avenue 8)</span>
            </p>
          </div>
          <div class="col-md-4 text-center">
            <p class="mb-4">
              <span class="icon-phone d-block h2 text-primary"></span>
              <a href="#"> +250 780 423 542 • +250 788 301 234</a>
            </p>
          </div>
          <div class="col-md-4 text-center">
            <p class="mb-0">
              <span class="icon-mail_outline d-block h2 text-primary"></span>
              <a href="#">info@rimplc.rw</a>
            </p>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12 mb-5">

            

            <form action="process_contact.php" method="POST" class="p-5 bg-white">
              
              <h2 class="h4 text-black mb-5">Contact Form</h2> 

              <div class="row form-group">
                <div class="col-md-6 mb-3 mb-md-0">
                  <label class="text-black" for="fname">First Name</label>
                  <input type="text" id="fname" class="form-control">
                </div>
                <div class="col-md-6">
                  <label class="text-black" for="lname">Last Name</label>
                  <input type="text" id="lname" class="form-control">
                </div>
              </div>

              <div class="row form-group">
                
                <div class="col-md-12">
                  <label class="text-black" for="email">Email</label> 
                  <input type="email" id="email" class="form-control">
                </div>
              </div>

              <div class="row form-group">
                
                <div class="col-md-12">
                  <label class="text-black" for="subject">Subject</label> 
                  <input type="subject" id="subject" class="form-control">
                </div>
              </div>

              <div class="row form-group">
                <div class="col-md-12">
                  <label class="text-black" for="message">Message</label> 
                  <textarea name="message" id="message" cols="30" rows="7" class="form-control" placeholder="Write your notes or questions here..."></textarea>
                </div>
              </div>

              <div class="row form-group">
                <div class="col-md-12">
                  <input type="submit" value="Send Message" class="btn btn-primary btn-md text-white">
                </div>
              </div>

  
            </form>
          </div>
          
        </div>
      </div>
    </section>

    
    <footer class="site-footer">
      <div class="container">
        <div class="row">
          <div class="col-md-9">
            <div class="row">
              <div class="col-md-5">
                <h2 class="footer-heading mb-4">About Us</h2>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Neque facere laudantium magnam voluptatum autem. Amet aliquid nesciunt veritatis aliquam.</p>
              </div>
              <div class="col-md-3 ml-auto">
                <h2 class="footer-heading mb-4">Quick Links</h2>
                <ul class="list-unstyled">
                  <li><a href="#about-section" class="smoothscroll">Terms</a></li>
                  <li><a href="#about-section" class="smoothscroll">Policy</a></li>
                  <li><a href="#about-section" class="smoothscroll">About Us</a></li>
                  <li><a href="#services-section" class="smoothscroll">Services</a></li>
                  <li><a href="#testimonials-section" class="smoothscroll">Testimonials</a></li>
                  <li><a href="#contact-section" class="smoothscroll">Contact Us</a></li>
                </ul>
              </div>
              <div class="col-md-3 footer-social">
                <h2 class="footer-heading mb-4">Follow Us</h2>
                <a href="#" class="pl-0 pr-3"><span class="icon-facebook"></span></a>
                <a href="#" class="pl-3 pr-3"><span class="icon-twitter"></span></a>
                <a href="#" class="pl-3 pr-3"><span class="icon-instagram"></span></a>
                <a href="#" class="pl-3 pr-3"><span class="icon-linkedin"></span></a>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <h2 class="footer-heading mb-4">Subscribe Newsletter</h2>
            <form action="process_newsletter.php" method="post" class="footer-subscribe">
              <div class="input-group mb-3">
                <input type="text" class="form-control border-secondary text-white bg-transparent" placeholder="Enter Email" aria-label="Enter Email" aria-describedby="button-addon2">
                <div class="input-group-append">
                  <button class="btn btn-primary text-black" type="button" id="button-addon2">Send</button>
                </div>
              </div>
            </form>
          </div>
        </div>
        <div class="row pt-5 mt-5 text-center">
          <div class="col-md-12">
            <div class="border-top pt-5">
              <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
              <p>Copyright &copy;
                <script>document.write(new Date().getFullYear());</script> All rights reserved | This template is made
                with <i class="icon-heart-o" aria-hidden="true"></i> by <a href="https://colorlib.com" target="_blank">gisatechnologies</a>
              </p>
              <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
        
            </div>
          </div>
          
        </div>
      </div>
    </footer>

  </div> <!-- .site-wrap -->

  <!-- Micro AI Chatbot -->
<div id="ai-chatbot" class="ai-chatbot">
    <div class="ai-chatbot-header">
        <h6><i class="icon-bank mr-2"></i> RIM Ltd Micro AI Assistant</h6>
        <button class="ai-close-btn" id="ai-close-btn">×</button>
    </div>
    <div class="ai-chatbot-body" id="ai-chat-body">
        <div class="ai-message ai-bot-message">
            <strong>Welcome to RIM Ltd's AI Assistant! 🤝</strong><br><br>
            I'm here to provide information about Rwanda's Interdiocesan Microfinance Network.<br><br>
            I can help you with:<br>
            • RIM Ltd's history and establishment<br>
            • Microfinance services and products<br>
            • Catholic Church's role in microfinance<br>
            • NKUNGANIRE program and expansion<br>
            • Financial inclusion initiatives<br><br>
            What would you like to know about RIM Ltd?
        </div>
    </div>
    <div class="ai-chatbot-footer">
        <input type="text" id="ai-user-input" placeholder="Ask about RIM Ltd history, services, microfinance...">
        <button id="ai-send-btn"><i class="icon-send"></i></button>
    </div>
</div>

<button id="ai-chat-toggle" class="ai-chat-toggle">
    <span class="icon-chat"></span>
</button>

  <script src="js/jquery-3.3.1.min.js"></script>
  <script src="load.js"></script>
  <script src="js/jquery-ui.js"></script>
  <script src="js/popper.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/owl.carousel.min.js"></script>
  <script src="js/jquery.countdown.min.js"></script>
  <script src="js/jquery.easing.1.3.js"></script>
  <script src="js/aos.js"></script>
  <script src="js/jquery.fancybox.min.js"></script>
  <script src="js/jquery.sticky.js"></script>
  <script src="js/isotope.pkgd.min.js"></script>

  
  <script src="js/main.js"></script>
<script>
// AI Chatbot Functionality
document.addEventListener('DOMContentLoaded', function() {
    const chatToggle = document.getElementById('ai-chat-toggle');
    const aiChatbot = document.getElementById('ai-chatbot');
    const closeBtn = document.getElementById('ai-close-btn');
    const sendBtn = document.getElementById('ai-send-btn');
    const userInput = document.getElementById('ai-user-input');
    const chatBody = document.getElementById('ai-chat-body');
    
    // Toggle chat
    chatToggle.addEventListener('click', function() {
        aiChatbot.classList.toggle('active');
        if (aiChatbot.classList.contains('active')) {
            userInput.focus();
        }
    });
    
    closeBtn.addEventListener('click', function() {
        aiChatbot.classList.remove('active');
    });
    
    // Send message
    function sendMessage() {
        const message = userInput.value.trim();
        if (message === '') return;
        
        // Add user message
        const userMessageDiv = document.createElement('div');
        userMessageDiv.className = 'ai-message ai-user-message';
        userMessageDiv.textContent = message;
        chatBody.appendChild(userMessageDiv);
        userInput.value = '';
        
        // Scroll to bottom
        chatBody.scrollTop = chatBody.scrollHeight;
        
        // Send to AI
        fetch('ai/chat.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ message: message })
        })
        .then(response => response.json())
        .then(data => {
            const botMessageDiv = document.createElement('div');
            botMessageDiv.className = 'ai-message ai-bot-message';
            botMessageDiv.textContent = data.response;
            chatBody.appendChild(botMessageDiv);
            chatBody.scrollTop = chatBody.scrollHeight;
        })
        .catch(error => {
            console.error('Error:', error);
            const errorMessage = document.createElement('div');
            errorMessage.className = 'ai-message ai-bot-message';
            errorMessage.textContent = 'Sorry, I encountered an error. Please try again.';
            chatBody.appendChild(errorMessage);
            chatBody.scrollTop = chatBody.scrollHeight;
        });
    }
    
    sendBtn.addEventListener('click', sendMessage);
    
    userInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            sendMessage();
        }
    });
    
    // Auto-hide alerts
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.display = 'none';
        }, 5000);
    });
});
// In your existing JavaScript, update the response handling:

// Add after your existing JavaScript
document.querySelectorAll('.tag').forEach(tag => {
    tag.addEventListener('click', function() {
        const question = this.getAttribute('data-question');
        userInput.value = question;
        userInput.focus();
        // Optionally auto-send
        // sendMessage();
    });
});
</script>
  
  </body>
</html>