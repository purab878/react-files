<?php
session_start();
include("db_con.php");


if (!isset($_GET['id_produto'])) {
    header("Location: all_product.php");
    exit();
}

$id_produto = mysqli_real_escape_string($con, $_GET['id_produto']);

$sql = "
SELECT p.id_produto, p.stock, p.nome, p.preco, p.descricao_produto, pi.caminho_imagem
FROM produto p
LEFT JOIN produto_imagem pi ON p.id_produto = pi.id_produto
WHERE p.id_produto = '$id_produto'
LIMIT 1
";

$result = mysqli_query($con, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    header("Location: all_product.php");
    exit();
}

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PREY! | <?= htmlspecialchars($row['nome']); ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.scss">
    <link href="https://fonts.googleapis.com/css2?family=Sigmar&family=Phudu:wght@300..900&family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --prey-mint: #D4FFD0;
            --prey-teal: #0C696E;
            --prey-red: #ff0000;
        }

        body {
            background-color: var(--prey-mint);
            font-family: 'Roboto', sans-serif;
            color: #333;
            overflow-x: hidden;
        }

        .font-sigmar { font-family: 'Sigmar', serif; }
        
      
        .image-showcase {
            background: white;
            border-radius: 40px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.05);
            min-height: 500px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: sticky;
            top: 20px;
        }

        .product-main-img {
            max-height: 450px;
            object-fit: contain;
            filter: drop-shadow(0 15px 30px rgba(0,0,0,0.1));
            transition: transform 0.5s ease;
        }

        .image-showcase:hover .product-main-img {
            transform: scale(1.05) rotate(2deg);
        }

        .badge-status {
            font-size: 0.75rem;
            padding: 6px 15px;
            border-radius: 50px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 900;
        }

        .price-hero {
            font-size: 3rem;
            color: var(--prey-red);
            line-height: 1;
        }

        .qty-container {
            background: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(10px);
            border: 2px solid white;
            border-radius: 100px;
            padding: 8px;
            display: flex;
            align-items: center;
            width: fit-content;
        }

        .qty-circle-btn {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            border: none;
            background: white;
            color: var(--prey-teal);
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        .qty-circle-btn:hover {
            background: var(--prey-teal);
            color: white;
        }

        .qty-val {
            width: 60px;
            text-align: center;
            font-weight: 900;
            font-size: 1.2rem;
            border: none;
            background: transparent;
        }

      
       
        .btn-add-main:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(12, 105, 110, 0.4);
            color: var(--prey-mint);
        }

        .btn-disabled {
            background: #bebebe;
            box-shadow: none;
            cursor: not-allowed;
        }

        .breadcrumb-item + .breadcrumb-item::before { content: "•"; color: #817f7f; }
    </style>
</head>

<body>

   <nav class="navbar navbar-expand-lg bg-light px-5">



        <div class="container-fluid">

            <a class="navbar-brand fs-1" href="index.php">PREY!</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">

                <div class="navbar-nav ms-auto fs-5 align-items-center">

                    <a class="nav-link px-4" href="#">Home</a>









                </div>

            </div>

        </div>

    </nav>

    <div class="container py-5">
        <div class="row g-5">
            
            <div class="col-lg-6" data-aos="fade-right">
                <div class="image-showcase">
                    <img src="<?= htmlspecialchars($row['caminho_imagem']); ?>" 
                         alt="<?= htmlspecialchars($row['nome']); ?>" 
                         class="img-fluid product-main-img">
                </div>
            </div>

            <div class="col-lg-6" data-aos="fade-left">
                <div class="ps-lg-4">
                    
                    <nav aria-label="breadcrumb" class="mb-4">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="all_product.php" class="text-decoration-none text-muted">Todos os Produtos</a></li>
                            <li class="breadcrumb-item active font-sigmar" aria-current="page" style="color: var(--prey-teal);"><?= htmlspecialchars($row['nome']); ?></li>
                        </ol>
                    </nav>

                    <div class="mb-3">
                        <?php if ($row['stock'] <= 0): ?>
                            <span class="badge-status bg-danger text-white">Esgotado</span>
                        <?php else: ?>
                            <span class="badge-status bg-white text-success shadow-sm">✓ Em Stock</span>
                        <?php endif; ?>
                    </div>

                    <h1 class="display-3 font mb-3 red "><?= htmlspecialchars($row['nome']); ?></h1>
                    
                    <p class="fs-4 text-muted mb-4 fw-light" style="line-height: 1.6;">
                        <?= htmlspecialchars($row['descricao_produto']); ?>
                    </p>

                    <div class="d-flex align-items-center gap-4 mb-5">
                        <div class="price-hero blue font">
                            €<span id="unitPrice"><?= number_format($row['preco'], 2, '.', ''); ?></span>
                        </div>
                         </div>

                    <form action="add-to-cart.php" method="POST">
                        <input type="hidden" name="id_produto" value="<?= $row['id_produto'] ?>">
                        <input type="hidden" name="nome_produto" value="<?= $row['nome']; ?>">
                        <input type="hidden" name="caminho_imagem" value="<?= htmlspecialchars($row['caminho_imagem']); ?>">
                        <input type="hidden" name="preco" value="<?= $row['preco']; ?>">

                        <div class="d-flex flex-column gap-4">
                            
                            <div>
                                <label class="fw-bold mb-2 small text-uppercase">Selecionar Quantidade</label>
                                <div class="qty-container">
                                    <button type="button" class="qty-circle-btn" onclick="updateQty(-1)"><i class="bi bi-dash"></i></button>
                                    <input type="number" min="1" value="1" name="quantity" id="qtyInput" class="qty-val" readonly>
                                    <button type="button" class="qty-circle-btn" onclick="updateQty(1)"><i class="bi bi-plus"></i></button>
                                </div>
                            </div>

                            <div class="mt-2">
                                <?php if ($row['stock'] <= 0): ?>
                                    <button class="btn btn-soldout w-100 rounded-pill font-sigmar py-2" disabled>ESGOTADO</button>
                                <?php else: ?>
                                    <button type="submit" name="add_to_cart" class="btn rounded-pill w-100 font">
                                        ADICIONAR AO CARRINHO — €<span id="btnTotal"><?= number_format($row['preco'], 2, ',', '.'); ?></span>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>

                    <div class="row mt-5 pt-4 border-top g-4 text-center">
                        <div class="col-4">
                            <i class="bi bi-shield-check fs-2" style="color: var(--prey-teal);"></i>
                            <p class="small fw-bold mt-2">Pagamento Seguro</p>
                        </div>
                        <div class="col-4">
                            <i class="bi bi-truck fs-2" style="color: var(--prey-teal);"></i>
                            <p class="small fw-bold mt-2">Envio Rápido</p>
                        </div>
                        <div class="col-4">
                            <i class="bi bi-award fs-2" style="color: var(--prey-teal);"></i>
                            <p class="small fw-bold mt-2">Qualidade Premium</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });

        const price = parseFloat(document.getElementById('unitPrice').innerText);

        function updateQty(amount) {
            const input = document.getElementById('qtyInput');
            const btnTotal = document.getElementById('btnTotal');
            
            let current = parseInt(input.value);
            current += amount;
            
            if (current < 1) current = 1;
            
            input.value = current;
            
            // Update total on button
            let total = (current * price).toFixed(2).replace('.', ',');
            btnTotal.innerText = total;
        }
    </script>
</body>
</html>