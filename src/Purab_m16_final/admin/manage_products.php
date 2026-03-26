<?php
session_start();
include("../db_con.php");


$products_sql = mysqli_query($con, "SELECT
    p.id_produto,
    p.nome,
    p.descricao_produto,
    p.preco,
    p.stock,
    p.status,
    c.nome_categoria,
    pi.caminho_imagem
FROM produto p
LEFT JOIN categoria c
    ON p.id_categoria = c.id_categoria
LEFT JOIN produto_imagem pi
    ON p.id_produto = pi.id_produto


 ORDER BY CAST(SUBSTRING(p.id_produto, 2) AS UNSIGNED) asc
    
    
    ;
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
                <h3 class=" mb-1 text-dark font">Gestão de Produtos</h3>
                <p class="text-muted small mb-0">Total de produtos: <span class="fw-bold red"><?= mysqli_num_rows($products_sql) ?></span></p>
            </div>
            <a href="add_product.php">
                <button class="btn rounded-pill">
                    <i class="bi bi-plus-lg me-2"></i> Novo Produto
                </button>
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr class="text-muted small text-uppercase fw-bold">
                                <th class="ps-4 py-3" style="width: 80px;">ID</th>
                                <th class="py-3" style="width: 100px;">Imagem</th>
                                <th class="py-3" style="min-width: 150px;">Nome</th>
                                <th class="py-3">Categoria</th>
                                <th class="py-3" style="min-width: 200px;">Descrição</th>
                                <th class="py-3">Preço</th>
                                <th class="py-3">Stock</th>
                                <th class="py-3">Ativo</th>
                                <th class="py-3 text-end pe-4">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($products_sql) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($products_sql)): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <span class="text-muted fw-medium small">#<?= $row['id_produto'] ?></span>
                                        </td>

                                        <td>
                                            <div class="rounded-3 overflow-hidden border shadow-sm" style="width: 60px; height: 60px;">
                                                <img src="../<?= $row['caminho_imagem'] ?>"
                                                    alt="<?= htmlspecialchars($row['nome']) ?>"
                                                    style="width:100%; height:100%; object-fit:cover;">
                                            </div>
                                        </td>

                                        <td>
                                            <div class="fw-bold text-dark"><?= $row['nome'] ?></div>
                                        </td>

                                        <td>
                                            <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3">
                                                <?= $row['nome_categoria'] ?>
                                            </span>
                                        </td>

                                        <td>
                                            <p class="text-muted small mb-0 text-truncate" style="max-width: 250px;" title="<?= htmlspecialchars($row['descricao_produto']) ?>">
                                                <?= $row['descricao_produto'] ?>
                                            </p>
                                        </td>

                                        <td>
                                            <span class="fw-bold text-success">€<?= number_format($row['preco'], 2, ',', '.') ?></span>
                                        </td>

                                        <td>
                                            <span class="fw-bold blue"><?= $row['stock'] ?></span>
                                        </td>


                                        <td>
                                            <!-- status one  -->
                                            <?php

                                            $new_status = ($row['status'] == 1) ? 0 : 1;
                                            ?>

                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" role="switch"
                                                    <?= $row['status'] == 1 ? 'checked' : '' ?>
                                                    onclick="location.href='change_status.php?table=produto&id_prod=<?= $row['id_produto'] ?>&status=<?= $new_status ?>'">
                                            </div>

                                        </td>



                                        <td class="text-end pe-4">
                                            <div class="d-flex justify-content-end gap-2">
                                                <a href="edit_product.php?update_id=<?= $row['id_produto'] ?>"
                                                    class="btn btn-sm btn-white border shadow-sm rounded-3"
                                                    title="Editar">
                                                    <i class="bi bi-pencil-square text-primary"></i>
                                                </a>

                                                
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <img src="https://cdn-icons-png.flaticon.com/512/4076/4076432.png" width="80" class="mb-3 opacity-50">
                                        <p class="text-muted">Nenhum produto encontrado na base de dados.</p>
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