<?php
session_start();
include("../db_con.php");


$sort = "c.id_cliente ASC";
$search = "";

if (isset($_GET['filtrar']) && !empty($_GET['filtrar'])) {
    $sort = $_GET['filtrar'];
}
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $_GET['search'];
}

$clientes_sql = mysqli_query($con, "SELECT 
    c.id_cliente, 
    c.nome, 
    c.apelido, 
    c.email, 
    c.telefone, 
    c.status, 
    car.id_carrinho, 
    car.data_criacao as data_inicio 
FROM cliente c
INNER JOIN carrinho car ON c.id_cliente = car.id_cliente
where c.nome like '%$search%'
ORDER BY $sort;
");
?>
<!DOCTYPE html>
<html lang="en">

<head>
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
                <h3 class=" mb-0 text-dark font">Gestão de Clientes</h3>
                <p class="text-muted small mb-0">Total de Clientes: <span class="fw-bold red"><?= mysqli_num_rows($clientes_sql) ?></span></p>

                <form action="manage_cliente.php" method="GET" class="mb-4">
    <div class="row g-2 align-items-center">
        <div class="col-auto">
            <label for="filtrar">Filtrar</label>
            <select name="filtrar" id="filtrar" class="form-select d-inline-block w-auto">
                <option value="c.id_cliente ASC">id_cliente Asc</option>
                <option value="c.nome ASC">Nome Asc</option>
                <option value="car.data_criacao DESC">Mais recentes</option>
            </select>
        </div>

        <div class="col-auto">
            <label for="search">Buscar</label>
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
                                <th class="ps-4 py-3" style="width: 80px;">id_Cliente</th>
                                <th class="py-3" style="width: 100px;">Nome</th>
                                <th class="py-3" style="min-width: 150px;">apelido</th>
                                <th class="py-3">email</th>
                                <th class="py-3">data_inicio</th>
                                <th class="py-3" >telefone</th>
                                <th class="py-3 ">Ativo</th>
                               
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($clientes_sql) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($clientes_sql)): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <span class="text-muted fw-medium small">#<?= $row['id_cliente'] ?></span>
                                        </td>


                                        <td>
                                            <div class="fw-bold text-dark"><?= $row['nome'] ?></div>
                                        </td>

                                        <td>
                                            <span class="">
                                                <?= $row['apelido'] ?>
                                            </span>
                                        </td>

                                        <td>
                                            <div class="fw-bold text-dark"><?= $row['email'] ?></div>
                                        </td>

                                        <td>
                                            <div class="fw-bold text-dark"><?= $row['data_inicio'] ?></div>
                                        </td>


                                        <td>

                                            <div class="fw-bold text-dark"><?= $row['telefone'] ?></div>
                                           
                                        </td>

                                        <td>
                                            <!-- status one  -->
                                            <?php

                                            $new_status = ($row['status'] == 1) ? 0 : 1;
                                            ?>

                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" role="switch"
                                                    <?= $row['status'] == 1 ? 'checked' : '' ?>
                                                    onclick="location.href='change_status.php?table=produto&id_cliente=<?= $row['id_cliente'] ?>&status=<?= $new_status ?>'">
                                            </div>

                                        </td>



                                       
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" class="text-center py-5">
                    <img src="https://cdn-icons-png.flaticon.com/512/4076/4076432.png" width="80" class="mb-3 opacity-50">
                    <p class="text-muted">Nenhum Clientes encontrado na base de dados.</p>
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