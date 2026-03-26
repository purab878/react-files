<?php

session_start();
include("db_con.php");

if (!isset($_POST['payment'])) {
    header("Location: checkout.php");
    exit;
}

mysqli_begin_transaction($con);

$user_id = (int)$_SESSION['user_id'];
$cart    = (int)$_SESSION['cart'];
$metodo  = mysqli_real_escape_string($con, $_POST['payment_method']);

$is_new_user = isset($_POST['rua']);

if ($is_new_user) {
  
    $nif    = mysqli_real_escape_string($con, $_POST['nif']);
    $rua    = mysqli_real_escape_string($con, $_POST['rua']);
    $cidade = mysqli_real_escape_string($con, $_POST['cidade']);
    $postal = mysqli_real_escape_string($con, $_POST['codigo_postal']);
    $local  = mysqli_real_escape_string($con, $_POST['local']);
    $pais   = mysqli_real_escape_string($con, $_POST['pais']);

  


    $sql_cp = "INSERT  INTO codigo_postal_geral (codigo_postal, cidade, localidade, pais) 
               VALUES ('$postal', '$cidade', '$local', '$pais')";
                  mysqli_query($con, $sql_cp);

   $sql_nif = "UPDATE cliente SET nif = $nif WHERE id_cliente = $user_id";
mysqli_query($con, $sql_nif);

 
 


    // Insert into Endereco
    $sql_addr = "INSERT INTO endereco (rua, codigo_postal, id_cliente) 
                 VALUES ('$rua', '$postal', $user_id)";
    
    if (!mysqli_query($con, $sql_addr)) {
        mysqli_rollback($con);
        die("Error Scenario 1 (New Address): " . mysqli_error($con));
    }
    $id_endereco = mysqli_insert_id($con);

} else {
    // Look up  address ID 
    $sql_find = "SELECT e.id_endereco, c.nif 
        FROM endereco e 
        INNER JOIN cliente c ON e.id_cliente = c.id_cliente 
        WHERE e.id_cliente = '$user_id' 
        LIMIT 1";
    $res_find = mysqli_query($con, $sql_find);
    $addr_row = mysqli_fetch_assoc($res_find);
    
    if (!$addr_row) {
        mysqli_rollback($con);
        die("Scenario 2 Error: No existing address found for this user in the database.");
    }
    $id_endereco = $addr_row['id_endereco'];
}



$sql_total = "SELECT SUM(cp.quantidade * p.preco) AS subtotal 
              FROM carrinho_produto cp 
              INNER JOIN produto p ON cp.id_produto = p.id_produto 
              WHERE cp.id_carrinho = $cart";
$res_total = mysqli_query($con, $sql_total);
$data      = mysqli_fetch_assoc($res_total);

$subtotal = (float)$data['subtotal'];
$iva      = $subtotal * 0.23;
$total    = $subtotal + $iva;

// 2. Create Encomenda
$sql_enc = "INSERT INTO encomenda (data_encomenda, estado, id_cliente) VALUES (CURDATE(), 'Entregue', $user_id)";
mysqli_query($con, $sql_enc);
$id_encomenda = mysqli_insert_id($con);
$_SESSION['id_encomenda']=$id_encomenda;

// 3. Move items & update stock
$products_sql = "SELECT cp.id_produto, cp.quantidade, p.preco 
                 FROM carrinho_produto cp 
                 JOIN produto p ON cp.id_produto = p.id_produto 
                 WHERE cp.id_carrinho = $cart";

$res_prod = mysqli_query($con, $products_sql);

if (!$res_prod) {
    mysqli_rollback($con);
    die("Error fetching products: " . mysqli_error($con));
}

// transfer the cart/bought item to encomenda_produto
while ($row = mysqli_fetch_assoc($res_prod)) {
    $id_produto = $row['id_produto'];
    $qty = (int)$row['quantidade'];
    $preco = (float)$row['preco'];

    // INSERT into encomenda_produto 
    $sql_item = "INSERT INTO encomenda_produto (id_encomenda, id_produto, quantidade, preco_unitario) 
                 VALUES ($id_encomenda, '$id_produto', $qty, $preco)";
    
    if (!mysqli_query($con, $sql_item)) {
        mysqli_rollback($con);
        die("Error inserting order product: " . mysqli_error($con));
    }
    
    // UPDATE stock and sold count
    $sql_stock = "UPDATE produto 
                  SET stock = stock - $qty, 
                      vendido = vendido + $qty 
                  WHERE id_produto = '$id_produto'";
                  
    if (!mysqli_query($con, $sql_stock)) {
        mysqli_rollback($con);
        die("Error updating stock: " . mysqli_error($con));
    }
}

// 4. Record Payment 
mysqli_query($con, "INSERT INTO pagamento (id_encomenda, metodo, estado, valor, data_pagamento) 
                    VALUES ($id_encomenda, '$metodo', 'pago', $total, CURDATE())");

$tracking = "TK$id_encomenda";
mysqli_query($con, "INSERT INTO entrega (id_encomenda, id_endereco, estado, tracking_code) 
                    VALUES ($id_encomenda, $id_endereco, 'Entregue', '$tracking')");

// 5. Clear Cart
mysqli_query($con, "DELETE FROM carrinho_produto WHERE id_carrinho = $cart");

mysqli_commit($con);

// Success sign
$_SESSION['total'] = $subtotal;
$_SESSION['iva'] = $iva;
$payment_success_message = 1;


if (!isset($_SESSION['total']) || $_SESSION['total'] <= 0 || !isset($_SESSION['id_encomenda'])) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>

<html lang="en">



<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PREY | Checkout</title>



    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">



    <!-- AOS -->

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">



    <!-- Google Fonts -->

    <link href="https://fonts.googleapis.com/css2?family=Sigmar&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100..900&display=swap" rel="stylesheet">



    <!-- Custom CSS -->

    <link rel="stylesheet" href="style.scss">



    <!-- Icons -->

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.min.css">



</head>



<body>

    <?php

    include("navbar.php");

    ?>



    <div class="container my-5">

        <div class="text-center">

            <?php

            if ($payment_success_message == 1) {



                echo '

    <div class="text-center my-5">

        <h2 class="text-success font mb-3"> <i class="bi bi-patch-check-fill"></i>

 Pagamento realizado com sucesso!</h2>

        <p class="fs-5">Obrigado por sua compra.</p>



        <div class="d-flex justify-content-center gap-4 my-3 flex-wrap">

            <span class="badge bg-dark fs-6">Encomenda #' . $id_encomenda . '</span>

            <span class="badge bg-secondary fs-6">Tracking: TK' . $id_encomenda . '</span>

        </div>

    </div>



    <div class="card shadow-sm border-0 rounded-4 p-4 mt-4 mx-auto" style="max-width:600px;">

        <h3 class="mb-4 text-success-emphasis text-center">Detalhes do Pagamento</h3>



        <div class="list-group list-group-flush mb-3">

            <div class="list-group-item d-flex justify-content-between">

                <span>Subtotal</span>

                <strong>€' . number_format($_SESSION['total'], 2, ",", ".") . '</strong>

            </div>



            <div class="list-group-item d-flex justify-content-between">

                <span>IVA (23%)</span>

                <strong>€' . number_format($_SESSION['iva'], 2, ",", ".") . '</strong>

            </div>



            <div class="list-group-item d-flex justify-content-between fs-5">

                <strong>Total</strong>

                <strong class=" blue font">€' . number_format($total, 2, ",", ".") . '</strong>

            </div>

        </div>



        <div class="text-center">

            <p class="mb-1 text-muted">Método de Pagamento</p>

            <h5 class="fw-bold text-capitalize">' . $metodo . '</h5>

        </div>



        <div class="text-center mt-4">

            <a href="index.php" class="btn btn-danger rounded-pill w-100">

                Voltar à loja

            </a>

        </div>



        <div class="text-center mt-4">

            <a href="generate_pdf.php" target="_blank" class="btn btn-danger rounded-pill w-100">

                pdf

            </a>

        </div>

    </div>

    ';

            }





            ?>























        </div>



</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>



</html>