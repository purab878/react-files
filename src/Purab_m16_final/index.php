<?php
session_start();
include("db_con.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<!DOCTYPE html>
<html lang="pt">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PREY! | Dumplings</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
  
  <link href="https://fonts.googleapis.com/css2?family=Sigmar&family=Roboto:wght@100..900&family=Phudu:wght@300..900&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="style.scss">

  <style>
    html, body { overflow-x: hidden; }
    
    
    section#product { background-color: #0C696E; }
    .blue { color: #0C696E; }
    .red { color: #ff4d4d; }
    .font-sigmar { font-family: 'Sigmar', cursive; }


    .logo-slider {
        padding: 40px 0;
        background: #fff;
        display: flex;
        overflow: hidden;
        border-top: 1px solid #eee;
        border-bottom: 1px solid #eee;
    }
    .logo-track {
        display: flex;
        gap: 60px;
        animation: scroll 25s linear infinite;
    }
    .logo-track img { 
        height: 60px; 
        object-fit: contain;
        
       
        transition: 0.3s;
    }
    .logo-track img:hover { filter: grayscale(0%); opacity: 1; }

    @keyframes scroll {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }

    /* Grid de Produtos */
    .product-wrapper {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
    }

    .product-item .card {
        border-radius: 25px;
        transition: all 0.3s ease;
        border: none;
        overflow: hidden;
        border: 3px solid red;
    }

    .product-item .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        
    }

    @media (max-width: 991px) {
        .product-wrapper { display: block; }
        .product-item { padding: 10px; }
        .title { font-size: 2.8rem; }
    }
  </style>
</head>

<body>

  <?php include('navbar.php'); ?>

  <section id="banner" class="pt-5 ">
    <div class="container pt-5" >
      <div class="row align-items-center">
        <div class="col-lg-6" data-aos="fade-right">
          <h1 class="title">
            A avó ligou, ela quer os seus dumplings de volta.
          </h1>
          <div class="mt-5">
            <div class="d-flex align-items-center mb-3">
              <i class="bi bi-check-circle-fill me-3 blue fs-4"></i>
              <h4 class="mb-0 fw-bold">Dumplings Chineses Autênticos</h4>
            </div>
            <div class="d-flex align-items-center mb-5">
              <i class="bi bi-check-circle-fill me-3 blue fs-4"></i>
              <h4 class="mb-0 fw-bold">Ingredientes Premium e Artesanais</h4>
            </div>
            <a href="all_product.php">
              <button class="btn rounded-pill px-5 py-3 font shadow-lg">COMPRAR AGORA</button>
            </a>
          </div>
        </div>
        <div class="col-lg-6 mt-5 mt-lg-0 text-center" data-aos="zoom-in">
          <img src="img/dumpling_banner.webp" class="img-fluid  " alt="Banner Prey">
        </div>
      </div>
    </div>

    <div class="logo-slider mt-5 pt-4">
      <div class="logo-track">
        <?php for($i=0; $i<2; $i++): ?>
          <img src="img/car1.png" alt="Dumpling Logo">
          <img src="img/car2.png" alt="Dumpling Logo">
          <img src="img/car3.png" alt="Dumpling Logo">
          <img src="img/car4.png" alt="Dumpling Logo">
          <img src="img/car5.png" alt="Dumpling Logo">
        <?php endfor; ?>
      </div>
    </div>
  </section>

  <section id="product" class="py-5">
    <div class="container py-lg-5">
      <div class="text-center mb-5" data-aos="fade-up">
        <h1 class="title text-light font ">FÁCIL, RÁPIDO, DELICIOSO.</h1>
        <p class="text-white-50 fs-5">O verdadeiro sabor asiático pronto em poucos minutos.</p>
      </div>

      <div class="product-wrapper">

        <div class="product-item">
            <div class="card h-100">
                <img src="img/home_momo.webp" class="card-img-top " alt="Potstickers">
                <div class="card-body  text-center p-4">
                    <h3 class="font-sigmar blue mb-3">Potstickers</h3>
                    <div class="text-warning mb-3">
                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                    </div>
                    <p class="text-muted">Suculentos por dentro e crocantes por fora. A combinação perfeita para qualquer refeição.</p>
                </div>
            </div>
        </div>

        <div class="product-item">
            <div class="card h-100">
                <img src="img/home-momo2.webp" class="card-img-top " alt="Noodles">
                <div class="card-body text-center p-4">
                    <h3 class="font-sigmar blue mb-3">Noodles</h3>
                    <div class="text-warning mb-3">
                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                    </div>
                    <p class="text-muted">Massa fresca com textura elástica e autêntica. Feitos para absorver todo o sabor dos molhos.</p>
                </div>
            </div>
        </div>

        <div class="product-item">
            <div class="card h-100">
                <img src="img/home-noodles.webp" class="card-img-top " alt="Dumplings">
                <div class="card-body text-center p-4">
                    <h3 class="font-sigmar blue mb-3">Dumplings</h3>
                    <div class="text-warning mb-3">
                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                    </div>
                    <p class="text-muted">Os nossos bolinhos tradicionais, cozinhados ao vapor para preservar toda a frescura dos ingredientes.</p>
                </div>
            </div>
        </div>

      </div>

      <div class="text-center mt-5" data-aos="fade-up">
          <a href="all_product.php">
              <button class="btn rounded-pill px-5 py-3 font ">
                  VER TODA A COLEÇÃO
              </button>
          </a>
      </div>
    </div>
  </section>

  <?php include('footer.php'); ?>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

  <script>
    AOS.init({ duration: 1000, once: true });

    function initLayout() {
        const wrapper = $('.product-wrapper');
        if (window.innerWidth < 992) {
            if (!wrapper.hasClass('owl-carousel')) {
                wrapper.addClass('owl-carousel').owlCarousel({
                    items: 1,
                    loop: true,
                    margin: 20,
                    dots: true,
                    autoplay: true,
                    autoplayTimeout: 4000
                });
            }
        } else {
            if (wrapper.hasClass('owl-carousel')) {
                wrapper.trigger('destroy.owl.carousel').removeClass('owl-carousel owl-loaded');
            }
        }
    }

    $(document).ready(function(){
        initLayout();
        $(window).resize(initLayout);
    });
  </script>
</body>
</html>