<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PREY! - Footer</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        .custom-footer {
            background-color: #8B0000; /* Dark Red Clássico */
            color: #f8f9fa; /* Off-white para leitura confortável */
            font-family: 'Roboto', sans-serif;
            border-top: 3px solid #660000;
        }
        
        .footer-brand {
            font-family: 'Sigmar', cursive; /* Mantendo a tua fonte original */
            font-size: 2.5rem;
            color: #ffffff;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .footer-description {
            color: #e9ecef;
            opacity: 0.9;
            font-size: 0.95rem;
            line-height: 1.6;
        }
        
        .footer-nav a {
            color: #f8f9fa;
            text-decoration: none;
            transition: 0.3s;
            display: block;
            margin-bottom: 10px;
            opacity: 0.8;
        }
        
        .footer-nav a:hover {
            color: #ffd700; /* Dourado para o hover no fundo vermelho */
            opacity: 1;
            padding-left: 8px;
        }

        .social-links a {
            font-size: 1.3rem;
            color: #ffffff;
            background: rgba(255, 255, 255, 0.1);
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: 0.3s;
            margin-right: 10px;
        }

        .social-links a:hover {
            background: #ffffff;
            color: #8B0000;
            transform: translateY(-5px);
        }

        .contact-item {
            color: #f8f9fa;
            margin-bottom: 12px;
        }

        .accent-color {
            color: #ffffff; /* Dourado para ícones e títulos */
        }

        hr.footer-divider {
            border-top: 1px solid rgba(255, 255, 255, 0.15);
        }

        .copyright {
            font-size: 0.85rem;
            opacity: 0.7;
        }

        .footer-legal-link {
            color: #f8f9fa;
            text-decoration: none;
            font-size: 0.85rem;
            opacity: 0.7;
            margin-left: 15px;
        }

        .footer-legal-link:hover {
            opacity: 1;
            color: #ffffff;
        }
    </style>
</head>
<body>

<footer class="custom-footer py-5">
    <div class="container">
        <div class="row gy-5">
            
            <div class="col-lg-5 col-md-12 text-center text-lg-start">
                <h2 class="footer-brand mb-3">PREY!</h2>
                <p class="footer-description pe-lg-5 mb-4">
                    Sediados em Almada, trazemos a autenticidade dos dumplings tradicionais para a era digital. Qualidade artesanal com a precisão que o seu paladar exige.
                </p>
                <div class="social-links">
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-tiktok"></i></a>
                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                    <a href="#"><i class="bi bi-facebook"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 text-center text-lg-start">
                <h6 class="text-uppercase fw-bold mb-4 accent-color">Explorar</h6>
                <ul class="list-unstyled footer-nav">
                    <li><a href="index.php">Início</a></li>
                    <li><a href="all_product.php">Produtos</a></li>
                    <li><a href="checkout.php">Finalizar Pedido</a></li>
                    <li><a href="profile.php">Área de Cliente</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-6 text-center text-lg-start">
                <h6 class="text-uppercase fw-bold mb-4 accent-color">Contactos</h6>
                <div class="contact-info">
                    <p class="contact-item">
                        <i class="bi bi-geo-alt-fill me-2 accent-color"></i> Almada, Portugal
                    </p>
                    <p class="contact-item">
                        <i class="bi bi-telephone-fill me-2 accent-color"></i> +351 912 345 678
                    </p>
                    <p class="contact-item">
                        <i class="bi bi-envelope-fill me-2 accent-color"></i> suporte@prey.pt
                    </p>
                </div>
            </div>

        </div>

        <hr class="footer-divider my-5">
        
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="copyright mb-0">
                    &copy; 2026 <span class="fw-bold">PREY!</span> — Handcrafted in Portugal.
                </p>
            </div>
            <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                <a href="#" class="footer-legal-link">Política de Privacidade</a>
                <a href="#" class="footer-legal-link">Termos de Uso</a>
            </div>
        </div>
    </div>
</footer>

</body>
</html>