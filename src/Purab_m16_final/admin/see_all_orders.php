<?php
session_start();
include("../db_con.php");

// 1. Check Authentication
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$order_items = []; 
$enc = 0;


if (isset($_GET['id_encomenda'])) {
    $id_encomenda = (int)$_GET['id_encomenda']; 

 
    $sql_orders = "
 SELECT 
        ep.id_encomenda,
        ep.quantidade,
        ep.preco_unitario,
        p.nome,
        (ep.quantidade * ep.preco_unitario)*1.23 AS subtotal,

        e.data_encomenda
    FROM encomenda_produto ep
    INNER JOIN produto p ON ep.id_produto = p.id_produto
    INNER JOIN encomenda e ON ep.id_encomenda = e.id_encomenda
    WHERE ep.id_encomenda = $id_encomenda;";

    $result = mysqli_query($con, $sql_orders);
    
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $order_items[] = $row;
        }
    }
 
    $address = (!empty($order_items)) ? $order_items[0] : null;
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes da Encomenda #<?= $enc ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../style.scss">
   
</head>
<body class="bg-light">

<?php include("side-nav.php"); ?>

<main class="main-content p-4">
    <div class="container">
        <div class="mb-4">
            <a href="order.php" class="btn btn-link text-muted p-0 text-decoration-none">
                <i class="bi bi-arrow-left"></i> Voltar à lista
            </a>
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="fw-bold mt-2">Detalhes do Pedido #<?= $id_encomenda ?></h2>
                
            </div>
        </div>

     
        <div class="row">
            

            <div class="col-md-8">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr class="small text-uppercase fw-bold text-muted">
                                    <th class="ps-4 py-3">Produto</th>
                                    <th class="ps-4 py-3">data_encomenda</th>
                                    <th class="py-3">Qtd</th>
                                    <th class="py-3">Preço Unit.</th>
                                    <th class="py-3 text-end pe-4">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $total_order = 0;
                                foreach ($order_items as $item): 
                                    $total_order += $item['subtotal'];
                                ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($item['nome']) ?></div>
                                    </td>
                                      <td class="ps-4">
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($item['data_encomenda']) ?></div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border"><?= $item['quantidade'] ?>x</span>
                                    </td>
                                   

                                    <td><?= number_format($item['preco_unitario'], 2, ',', '.') ?>€</td>
                                    <td class="text-end pe-4 fw-bold">
                                        <?= number_format($item['subtotal'], 2, ',', '.') ?>€
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot class="bg-light border-top">
                                <tr>
                                    <td colspan="3" class="text-end fw-bold py-3">Total do Pedido (c/ IVA):</td>
                                    <td class="text-end pe-4  text-danger fs-5 py-3 font">
                                        <?= number_format($total_order, 2, ',', '.') ?>€
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                
                <div class="mt-4 d-flex">
                    <button class="btn rounded-pill   " onclick="window.print()">
                       <h5 class="font fw-semibold">Imprimir Fatura</h5>
                    </button>
                </div>
            </div>
        </div>



           
       
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>