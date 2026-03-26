<?php
session_start();
include("../db_con.php");


$sort = "id_admin asc";
$search = "";

if (isset($_GET['filtrar']) && !empty($_GET['filtrar'])) {
    $sort = $_GET['filtrar'];
}
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $_GET['search'];
}

$admin_sql = mysqli_query(
    $con,
    "SELECT * FROM admin 
    
     where nome LIKE '%$search%'
     ORDER BY $sort"
);
if (!$admin_sql) {
    die("SQL ERROR: " . mysqli_error($con));
}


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
                <h3 class=" mb-0 text-dark font">Gestão de admins</h3>
                <p class="text-muted small mb-0">Total de admins: <span class="fw-bold red"><?= mysqli_num_rows($admin_sql) ?></span></p>

                <form action="manage_admin.php" method="GET" class="mb-4">
    <div class="row g-2 align-items-center">
        <div class="col-auto">
            <label for="filtrar">Filtrar</label>
            <select name="filtrar" id="filtrar" class="form-select d-inline-block w-auto">
                <option value="id_admin asc">ID Asc</option>
                <option value="nome asc">Nome Asc</option>
                <option value="id_admin DESC">Mais recentes</option>
            </select>
        </div>

        <div class="col-auto">
            <label for="search">Buscar</label>
            <input type="text" name="search" id="search" class="form-control d-inline-block w-auto">
        </div>

        <div class="col-auto">
            <button type="submit" class="btn  rounded-pill">Filtrar</button>
        </div>
    </div>
</form>
            </div>
             <a href="add_admin.php">
                <button class="btn rounded-pill">
                    <i class="bi bi-plus-lg me-2"></i> Novo Admin
                </button>
            </a>

        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr class="text-muted small text-uppercase fw-bold">
                                <th class="ps-4 py-3" style="width: 80px;">id_admin</th>
                                <th class="py-3" style="width: 100px;">Nome</th>
                                <th class="py-3" style="min-width: 150px;">email</th>
                                <th class="py-3" style="min-width: 150px;">Função</th>
                                <th class="py-3">data_criacao</th>
                                <th class="py-3 ">Ativo</th>
                        
                               
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($admin_sql) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($admin_sql)): ?>
                                    <tr>
                                        <td class="ps-4" >
                                            <span class="text-muted fw-medium small">#<?= $row['id_admin'] ?></span>
                                        </td>


                                        <td>
                                            <div class="fw-bold text-dark"><?= $row['nome'] ?></div>
                                        </td>

                                        

                                        <td>
                                            <div class="fw-bold text-dark"><?= $row['email'] ?></div>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark"><?= $row['role'] ?></div>
                                        </td>

                                        <td>
                                            <div class="fw-bold text-dark"><?= $row['data_criacao'] ?></div>
                                        </td>


                                 

                                        <td>
                                            <!-- status one  -->
                                            <?php

                                            $new_status = ($row['status'] == 1) ? 0 : 1;
                                            ?>

                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" role="switch"
                                                    <?= $row['status'] == 1 ? 'checked' : '' ?>
                                                    onclick="location.href='change_status.php?table=produto&id_admin=<?= $row['id_admin'] ?>&status=<?= $new_status ?>'">
                                            </div>

                                        </td>



             
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" class="text-center py-5">
                    <img src="https://cdn-icons-png.flaticon.com/512/4076/4076432.png" width="80" class="mb-3 opacity-50">
                    <p class="text-muted">Nenhum Admin encontrado na base de dados.</p>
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