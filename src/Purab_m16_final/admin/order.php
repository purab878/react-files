<?php
session_start();
include("../db_con.php");


$sort = "e.data_encomenda";
$search = "1=1";


if (isset($_GET['filtrar']) && !empty($_GET['filtrar'])) {
    $sort = $_GET['filtrar'];
}
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = 'e.id_encomenda =' . (int)$_GET['search'];
}

$order_sql = mysqli_query($con, "SELECT
    e.id_cliente,
    c.nome,
    e.id_encomenda,
    e.data_encomenda,
    e.estado,

    SUM(ep.quantidade * ep.preco_unitario) * 1.23 AS total_com_iva
FROM encomenda e
LEFT JOIN cliente c ON c.id_cliente = e.id_cliente
JOIN encomenda_produto ep ON e.id_encomenda = ep.id_encomenda
WHERE $search


GROUP BY 
    e.id_encomenda, 
    e.id_cliente, 
    c.nome, 
    e.data_encomenda, 
    e.estado
   
   
    order by $sort;
   
;



  
");
if (isset($_GET['id_encomenda'])) {
    echo $_GET['id_encomenda'];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PREY | encomendas</title>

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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PREY | PRODUCTOS</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Sigmar&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100..900&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../style.scss">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.min.css">


</head>

<body>

    <?php
    include("side-nav.php");
    ?>

    <main class="main-content">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
            <div>
                <h3 class=" mb-0 text-dark font">Gestão de Encomendas</h3>
                <p class="text-muted small mb-0">Total das Encomendas: <span class="fw-bold red"><?= mysqli_num_rows($order_sql) ?></span></p>
                <?php
                if (isset($_GET['id_encomenda'])) {
                    echo $_GET['id_encomenda'];
                }
                ?>

                <form action="order.php" method="GET" class="mb-4">
                    <div class="row g-2 align-items-center">
                        <div class="col-auto">
                            <label for="filtrar">Filtrar</label>
                            <select name="filtrar" id="filtrar" class="form-select d-inline-block w-auto">
                                <!-- <option value="e.id_encomenda ASC">ID Asc</option> -->
                                <option value="c.nome ASC">Cliente Nome Asc</option>
                                <option value="e.data_encomenda DESC">Encomendas Mais recentes</option>
                            </select>
                        </div>

                        <div class="col-auto">
                            <label for="search">Buscar Id_Encomenda</label>
                            <input type="text" name="search" id="search" class="form-control d-inline-block w-auto">
                        </div>

                        <div class="col-auto">
                            <button type="submit" class="btn btn-danger rounded-pill">Filtrar</button>
                        </div>
                    </div>
                </form>
            </div>

        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr class="text-muted small text-uppercase fw-bold">
                                <th class="ps-4 py-3" style="width: 80px;">id_encomenda</th>
                                <th class="py-3" style="width: 100px;">Data_Encomenda</th>
                                <th class="py-3">Nome_Cliente</th>

                                <th class="py-3">Total</th>
                                <th class="py-3 text pe-4">Ver Mais</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($order_sql) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($order_sql)): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <span class="text-muted fw-medium small">#<?= $row['id_encomenda'] ?></span>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark"><?= date('d/m/Y', strtotime($row['data_encomenda'])) ?></div>
                                        </td>
                                        <td>
                                            <span><?= htmlspecialchars($row['nome']) ?></span>
                                        </td>

                                        <td>

                                            <div class="fw-bold text-dark"><?= number_format($row['total_com_iva'], 2, ',', '.') ?>€</div>
                                        </td>

                                        <td>
                                            <div class="fw-bold text-dark">
                                                <a class="btn rounded-pill" href="see_all_orders.php?id_encomenda=<?= $row['id_encomenda'] ?>">
                                                    <i class="bi bi-eyeglasses fs-5 text-primary"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <img src="https://cdn-icons-png.flaticon.com/512/4076/4076432.png" width="80" class="mb-3 opacity-50">
                                        <p class="text-muted">Nenhuma encomenda encontrada na base de dados.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>










    <script>
        function toggleSidebar() {
            document.getElementById('mainSidebar').classList.toggle('active');
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>





</body>

</html>