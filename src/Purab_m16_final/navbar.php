<?php
// Safe session start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("db_con.php");

$name = null;

if (isset($_SESSION["user_id"])) {

    $user_id = (int) $_SESSION["user_id"];

    $result = mysqli_query($con, "SELECT nome FROM cliente WHERE id_cliente = $user_id");

    if ($result && mysqli_num_rows($result) > 0) {
        $name = mysqli_fetch_assoc($result);
    }
}

// Cart totals
$subtotal = 0;
$iva = 0;
$total_com_iva = 0;


//    IF USER LOGGED 
if (isset($_SESSION['user_id']) && isset($_SESSION['cart'])) {

    $idCarrinho = (int)$_SESSION['cart'];

    $sql = "
        SELECT cp.quantidade, p.preco
        FROM carrinho_produto cp
        INNER JOIN produto p ON cp.id_produto = p.id_produto
        WHERE cp.id_carrinho = $idCarrinho
    ";

    $result = mysqli_query($con, $sql);

    while ($row = mysqli_fetch_assoc($result)) {
        $subtotal += (float)$row['preco'] * (int)$row['quantidade'];
    }
}


//    ELSE  LOAD FROM SESSION

elseif (!empty($_SESSION['carrinho_temp'])) {

    foreach ($_SESSION['carrinho_temp'] as $item) {
        $subtotal += (float)$item['preco'] * (int)$item['qtd'];
    }
}

$iva = $subtotal * 0.23;
$total_com_iva = $subtotal + $iva;





?>
<style>
    :root {
        --main-red: #cc0000;
    }

    .navbar .nav-link {
        color: #000000;
        font-weight: 700;
        transition: 0.2s;
    }


    /* Side bar */
    .cart-drawer {
        position: fixed;
        top: 0;
        right: -450px;
        height: 100%;
        width: 400px;
        background: #fff;
        z-index: 3000;
        padding: 25px;
        transition: 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        box-shadow: -10px 0 30px rgba(0, 0, 0, 0.2);
        display: flex;
        flex-direction: column;
    }

    .cart-drawer.open {
        right: 0;
    }

    /* Overlay */
    .cart-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        display: none;
        z-index: 2999;
    }

    .cart-overlay.active {
        display: block;
    }

    /* Cart Element */
    .cart-header {
        border-bottom: 3px solid var(--main-red);
        padding-bottom: 15px;
        margin-bottom: 20px;
    }

    .cart-item {
        display: flex;
        gap: 15px;
        padding: 15px 0;
        border-bottom: 1px solid #eee;
    }

    .cart-item img {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 10px;
    }

    .qty-box {
        display: flex;
        align-items: center;
        border: 2px solid #0C696E !important;
        border-radius: 30px;
        overflow: hidden;
    }

    .qty-btn {
        padding: 2px 10px;
        background: #f8f9fa;
        font-weight: bold;
        text-decoration: none;
        color: #333;
    }

    .qty-btn:hover {
        background: #eee;
        color: var(--main-red);
    }

    @media (max-width: 450px) {
        .cart-drawer {
            width: 100%;
            right: -100%;


        }

    }
</style>


<nav class="navbar navbar-expand-lg bg-light px-4">
    <div class="container-fluid">

        <!-- Brand -->
        <a class="navbar-brand fs-1" style="font-family:'Sigmar';color:var(--main-red)" href="index.php">
            PREY!
        </a>

        <!-- Right-side icons  -->
        <div class="d-flex align-items-center ms-auto order-lg-2">

            <!-- Cart -->
            <a href="javascript:void(0)" class="nav-link px-3 position-relative" onclick="toggleCart()">
                <i class="bi bi-cart3 fs-3"></i>

                <?php if (!empty($_SESSION['carrinho_temp']) and !isset($_SESSION['user_id'])): ?>
                    <span class="position-absolute badge rounded-pill bg-danger"
                        style="top: 2px; right: -5px; font-size: 11px;">
                        <?= array_sum(array_column($_SESSION['carrinho_temp'], 'qtd')) ?>
                    </span>
                <?php endif; ?>

                <?php if (!empty($_SESSION['cart'])): ?>
                    <span class="position-absolute badge rounded-pill bg-danger"
                        style="top: 2px; right: -5px; font-size: 11px;">
                        <?php
                        $result = mysqli_query($con, "SELECT SUM(quantidade) AS total_qtd FROM carrinho_produto WHERE id_carrinho = " . (int)$_SESSION['cart']);
                        $row = mysqli_fetch_assoc($result);
                        echo $row['total_qtd'] ?? 0;

                        ?>
                    </span>
                <?php endif; ?>




            </a>

            <!-- User -->


            <?php if (!isset($_SESSION['user_id'])): ?>

                <!-- Not logged in -->
                <a href="login.php" class="nav-link px-2">
                    <i class="bi bi-person-circle fs-3"></i>
                </a>

            <?php else: ?>

                <!-- Logged in -->
                <div class="dropdown">
                    <a class="nav-link px-2 dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-heart fs-3 red"></i>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end">
                        <li class="dropdown-header">
                            Olá, <?php echo $name['nome'] ?? 'Utilizador'; ?>


                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a class="dropdown-item" href="profile.php">
                                <i class="bi bi-person"></i> Minha Conta
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item text-danger" href="log_out.php">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a>

                        </li>
                    </ul>
                </div>

            <?php endif; ?>





















            <!-- Hamburger -->
            <button class="navbar-toggler ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>

        <!-- Collapsible menu  -->
        <div class="collapse navbar-collapse order-lg-1" id="mainNavbar">
            <ul class="navbar-nav ms-lg-auto mt-3 mt-lg-0 px-3 fs-5">
                <li class="nav-item">
                    <a class="nav-link font-phudu" href="index.php">Início</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link font-phudu" href="all_product.php">Produtos</a>
                </li>
               
            </ul>
        </div>

    </div>
</nav>



<div class="cart-overlay" id="overlay" onclick="toggleCart()"></div>

<div id="side-cart" class="cart-drawer">
    <div class="cart-header d-flex justify-content-between align-items-center">
        <h2 style="font-family:'Sigmar';color:var(--main-red)">PEDIDO</h2>
        <button class="btn-close" onclick="toggleCart()"></button>
    </div>

    <!-- danger -->
    <div class="cart-content flex-grow-1 overflow-auto">

        <?php
        $cart_items = [];


        //IF USER LOGGED IN  LOAD FROM DB 
        if (isset($_SESSION['user_id']) && isset($_SESSION['cart'])) {



            $idCarrinho = (int)$_SESSION['cart'];

            $sql = "
        SELECT 
            cp.id_produto,
            cp.quantidade AS qtd,
            p.nome,
            p.preco,
           pi.caminho_imagem AS imagem
        FROM carrinho_produto cp
        INNER JOIN produto p ON cp.id_produto = p.id_produto
        LEFT JOIN produto_imagem pi ON p.id_produto = pi.id_produto
        WHERE cp.id_carrinho = $idCarrinho
        LIMIT 100
    ";

            $result = mysqli_query($con, $sql);

            while ($row = mysqli_fetch_assoc($result)) {
                $cart_items[$row['id_produto']] = $row;
            }
        }

        //     LOAD FROM SESSION

        elseif (!empty($_SESSION['carrinho_temp'])) {

            foreach ($_SESSION['carrinho_temp'] as $id => $item) {
                $cart_items[$id] = [
                    'id_produto' => $id,
                    'nome'       => $item['nome'],
                    'preco'      => $item['preco'],
                    'qtd'        => $item['qtd'],
                    'imagem'     => $item['imagem']
                ];
            }
        }
        ?>

        <?php if (!empty($cart_items)): ?>

            <?php foreach ($cart_items as $id => $item): ?>

                <div class="cart-item d-flex gap-3 p-2 border-bottom">

                    <img src="<?= htmlspecialchars($item['imagem']); ?>"
                        alt="<?= htmlspecialchars($item['nome']); ?>"
                        style="width:70px; height:70px; object-fit:cover;">

                    <div class="flex-grow-1">

                        <h6 class="fw-bold mb-1">
                            <?= htmlspecialchars($item['nome']); ?>
                        </h6>

                        <div class="d-flex justify-content-between align-items-center">

                            <div class="qty-box border rounded-pill d-flex align-items-center">
                                <a class="qty-btn px-2 text-decoration-none"
                                    href="cart_actions.php?update_qty=minus&id=<?= $id ?>">−</a>

                                <span class="px-2 fw-bold">
                                    <?= (int)$item['qtd']; ?>
                                </span>

                                <a class="qty-btn px-2 text-decoration-none"
                                    href="cart_actions.php?update_qty=plus&id=<?= $id ?>">+</a>
                            </div>

                            <strong class="text-muted">
                                €<?= number_format((float)$item['preco'], 2, ',', '.'); ?>
                            </strong>

                            <a href="cart_actions.php?remove=<?= $id ?>" class="text-danger">
                                <i class="bi bi-trash"></i>
                            </a>

                        </div>

                    </div>

                </div>



            <?php endforeach; ?>

            <?php if (!empty($_SESSION["no_stock"])): ?>
                <div class="alert alert-danger mt-3">
                    <?= $_SESSION["no_stock"] ?>
                </div>
            <?php

                unset($_SESSION["no_stock"]);
            endif;
            ?>



        <?php else: ?>

            <div class="text-center mt-5 text-muted">
                <i class="bi bi-basket2 fs-1"></i>
                <p class="mt-3">Seu carrinho está vazio!</p>
            </div>

        <?php endif; ?>

        <?php
        if (isset($_SESSION["error_message"])) {
            echo '<div class="container mt-3">
            <div class="alert alert-danger" role="alert">'
                . $_SESSION["error_message"] .
                '</div></div>';
            unset($_SESSION["error_message"]);
        }
        ?>

    </div>





    <div class="border-top pt-3">
        <div class="d-flex justify-content-between">
            <span>Subtotal</span>
            <strong>€<?= number_format($subtotal, 2, ',', '.') ?></strong>
        </div>

        <div class="d-flex justify-content-between">
            <span>IVA (23%)</span>
            <strong>€<?= number_format($iva, 2, ',', '.') ?></strong>
        </div>

        <div class="d-flex justify-content-between fs-5 mt-2">
            <span>Total</span>
            <p class=" red " style="font-family:'Sigmar' !important;">€<?= number_format($total_com_iva, 2, ',', '.') ?></p>
        </div>
        <a href="checkout.php">

            <button class="btn rounded-pill w-100" type="submit" name="finalize_order">
                FINALIZAR COMPRA
            </button>
        </a>
    </div>
</div>
<script>
    function toggleCart() {
        document.getElementById('side-cart').classList.toggle('open');
        document.getElementById('overlay').classList.toggle('active');
    }
</script>