<?php
session_start();
include('db_con.php'); 

$sort_sql = "c.nome_categoria, p.nome"; 
$filter_sql = "1=1"; 

if (!empty($_POST['sort'])) {
    if ($_POST['sort'] == 'preco-asc') $sort_sql = "p.preco ASC";
    if ($_POST['sort'] == 'preco-desc') $sort_sql = "p.preco DESC";
    if ($_POST['sort'] == 'nome-za') $sort_sql = "p.nome DESC";
    if ($_POST['sort'] == 'nome-az') $sort_sql = "p.nome ASC";
}

if (!empty($_POST['cat'])) {
    $id_list = "'" . implode("','", $_POST['cat']) . "'";
    $filter_sql = "c.id_categoria IN ($id_list)";
}

$sql = "SELECT p.id_produto, c.nome_categoria, p.nome, p.stock, p.descricao_produto, p.preco, pi.caminho_imagem
        FROM produto p
        LEFT JOIN produto_imagem pi ON p.id_produto = pi.id_produto
        LEFT JOIN categoria c ON p.id_categoria = c.id_categoria
        WHERE $filter_sql AND p.status=1 AND c.status=1
        ORDER BY $sort_sql";

$result = mysqli_query($con, $sql);
$products_by_category = [];
while ($row = mysqli_fetch_assoc($result)) {
    $category = $row['nome_categoria'];
    $products_by_category[$category][] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PREY | PRODUCTOS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="style.scss">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sigmar&family=Roboto:wght@300;400;700;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --prey-mint: #D4FFD0;
            --prey-teal: #0C696E;
            --prey-red: #ff0000;
        }

        body {
            background-color: var(--prey-mint) !important;
            font-family: 'Roboto', sans-serif;
            overflow-x: hidden;
        }

        .font-sigmar { font-family: "Sigmar", serif !important; }

        .product-card {
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(12px);
            border: 3px solid var(--prey-red);
            border-radius: 30px;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .product-card:hover {
            transform: translateY(-12px);
            background: rgba(255, 255, 255, 1);
            box-shadow: 0 25px 50px rgba(12, 105, 110, 0.15);
        }

        .img-wrapper {
            border-radius: 24px;
            margin: 8px;
            height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }

        .card-img-top {
            max-height: 180px;
            width: auto;
            object-fit: contain;
            transition: transform 0.6s ease;
        }

        .product-card:hover .card-img-top {
            transform: scale(1.1) rotate(3deg);
        }

        .card-content {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .category-title {
            color: var(--prey-teal);
            font-size: 3rem;
            margin-bottom: 40px;
            position: relative;
            display: inline-block;
        }

        .category-title::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 50%;
            height: 6px;
            background: var(--prey-red);
            border-radius: 100px;
        }

        .price-tag {
            color: var(--prey-red);
            font-size: 1.4rem;
        }

        .product-name {
            color: var(--prey-teal);
            font-weight: 900;
        }

        .line-divider {
            border-top: 3px dashed var(--prey-teal);
            opacity: 0.1;
            margin: 60px 0;
        }

        .mt-auto-custom {
            margin-top: auto;
        }
    </style>
</head>

<body>

    <?php include 'navbar.php'; ?>

    <div class="w-100 overflow-hidden" data-aos="zoom-out" data-aos-duration="1000">
        <img class="img-fluid w-100 d-block shadow" src="https://eatmila.com/cdn/shop/files/all-desktop.png?v=1768555604" alt="Hero">
    </div>

    <div class="container my-5">
        <div class="row align-items-end mb-5">
            <div class="col-lg-7" data-aos="fade-up">
                <h1 class="font-sigmar display-4 mb-2">Todos os Produtos</h1>
                <h5 class="opacity-75 font-sigmar">Junte-se a mais de 10.000 clientes satisfeitos!</h5>
            </div>
            <div class="col-lg-5 text-lg-end" data-aos="fade-up" data-aos-delay="200">
                <button class="btn rounded-pill px-4 py-2 font shadow-sm" type="button" data-bs-toggle="collapse" data-bs-target="#filterArea">
                    <i class="bi bi-sliders me-2"></i> Filtrar e Ordenar
                </button>
            </div>
        </div>

        <div class="collapse mb-5" id="filterArea">
            <form action="all_product.php" method="POST" class="bg-white p-4 rounded-5 border-0 shadow-lg">
                <div class="row g-4">
                    <div class="col-md-6 border-end">
                        <h5 class="font-sigmar mb-3" style="color: var(--prey-teal);">Ordenar</h5>
                        <div class="d-flex gap-3 flex-wrap">
                            <input type="radio" class="btn-check" name="sort" value="preco-asc" id="pAsc">
                            <label class="btn btn-outline-secondary rounded-pill btn-sm px-3" for="pAsc">Menor Preço</label>
                            <input type="radio" class="btn-check" name="sort" value="preco-desc" id="pDesc">
                            <label class="btn btn-outline-secondary rounded-pill btn-sm px-3" for="pDesc">Maior Preço</label>
                            <input type="radio" class="btn-check" name="sort" value="nome-az" id="nAZ" checked>
                            <label class="btn btn-outline-secondary rounded-pill btn-sm px-3" for="nAZ">Nome A-Z</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h5 class="font-sigmar mb-3" style="color: var(--prey-teal);">Categorias</h5>
                        <div class="d-flex gap-2 flex-wrap">
                            <?php 
                            $cat_res = mysqli_query($con, "SELECT id_categoria, nome_categoria FROM categoria WHERE status=1");
                            while($c = mysqli_fetch_assoc($cat_res)): ?>
                                <input type="checkbox" class="btn-check" name="cat[]" value="<?= $c['id_categoria'] ?>" id="cat<?= $c['id_categoria'] ?>">
                                <label class="btn btn-outline-primary rounded-pill btn-sm px-3" for="cat<?= $c['id_categoria'] ?>"><?= $c['nome_categoria'] ?></label>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-dark rounded-pill px-5">Aplicar Filtros</button>
                    <a href="all_product.php" class="btn btn-link text-muted ms-2 text-decoration-none font small">Limpar</a>
                </div>
            </form>
        </div>

        <?php foreach ($products_by_category as $category_name => $products): ?>
            <div class="category-block mb-5">
                <h2 class="font-sigmar category-title" data-aos="fade-right"><?= $category_name ?></h2>
                <div class="row g-4">
                    <?php foreach ($products as $product): ?>
                        <div class="col-xl-3 col-lg-4 col-md-6 d-flex" data-aos="fade-up">
                            <div class="product-card w-100 p-2">
                                <div class="img-wrapper">
                                    <a href="product_detail.php?id_produto=<?= $product['id_produto'] ?>">
                                        <img src="<?= $product['caminho_imagem'] ?>" class="card-img-top" alt="<?= $product['nome'] ?>">
                                    </a>
                                </div>
                                <div class="card-content">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="price-tag font font-sigmar">€<?= $product['preco'] ?></span>
                                    </div>
                                    <h4 class="product-name font fs-5 mb-2"><?= $product['nome'] ?></h4>
                                    <p class=" text-secondary mb-4 opacity-100"><?= $product['descricao_produto'] ?></p>
                                    <div class="mt-auto-custom">
                                        <form action="add-to-cart.php" method="POST">
                                            <input type="hidden" name="id_produto" value="<?= $product['id_produto'] ?>">
                                            <input type="hidden" name="nome_produto" value="<?= $product['nome'] ?>">
                                            <input type="hidden" name="caminho_imagem" value="<?= $product['caminho_imagem'] ?>">
                                            <input type="hidden" name="preco" value="<?= $product['preco'] ?>">
                                            <?php if ($product['stock'] <= 0): ?>
                                                <button class="btn btn-soldout w-100 rounded-pill font-sigmar py-2" disabled>ESGOTADO</button>
                                            <?php else: ?>
                                                <button class="btn w-100 rounded-pill font py-2 shadow-sm" type="submit" name="add_to_cart">ADICIONAR</button>
                                            <?php endif; ?>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="line-divider"></div>
        <?php endforeach; ?>
    </div>

    <?php include('footer.php'); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({duration: 800, once: true, easing: 'ease-out-back'});</script>
</body>
</html>