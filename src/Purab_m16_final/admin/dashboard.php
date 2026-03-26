<?php
session_start();
include("../db_con.php");


if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

$admin_name = $_SESSION["admin_name"];


$total_sql = mysqli_query($con, "SELECT 
    (SELECT COUNT(*) FROM pagamento WHERE estado = 'paid') AS total_sales,
    (SELECT COUNT(*) FROM produto) AS total_products,
    (SELECT COUNT(*) FROM cliente) AS total_cliente,
    (SELECT sum(valor) FROM pagamento ) AS total_rev");
$total = mysqli_fetch_assoc($total_sql);

// most popular product

$popular_product_sql = mysqli_query($con, "
    SELECT nome, vendido 
    FROM produto
    ORDER BY vendido DESC
    LIMIT 4
");

// most recent users
$recent_users_sql = mysqli_query($con, "
    SELECT cl.nome, cl.email, c.data_criacao
    FROM cliente cl
    JOIN carrinho c ON cl.id_cliente = c.id_cliente
    ORDER BY c.data_criacao DESC
    LIMIT 3
");



// sales chart data
$sales_sql = mysqli_query($con, "
    SELECT 
        DATE_FORMAT(data_pagamento, '%Y-%m') AS month,
        COUNT(*) AS total
    FROM pagamento
    WHERE estado = 'paid'
    GROUP BY month
    ORDER BY month ASC
");

//stock warning
$stock_sql = mysqli_query($con, "SELECT id_produto,stock,nome from produto 
order by stock asc limit 4;
 ");



// cleinete per month data for chat
$clients_sql = mysqli_query($con, "
    SELECT 
        DATE_FORMAT(data_criacao, '%Y-%m') AS month,
        COUNT(DISTINCT id_cliente) AS total
    FROM carrinho
    GROUP BY month
    ORDER BY month ASC
");



// chart datas

$sales_labels = [];
$sales_data   = [];

while ($row = mysqli_fetch_assoc($sales_sql)) {
    $sales_labels[] = $row['month'];
    $sales_data[]   = $row['total'];
}

$clients_labels = [];
$clients_data   = [];

while ($row = mysqli_fetch_assoc($clients_sql)) {
    $clients_labels[] = $row['month'];
    $clients_data[]   = $row['total'];
}







?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PREY! | Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../style.scss">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Sigmar&display=swap" rel="stylesheet">

<style></style>
</head>


<body>
    
<?php
include("side-nav.php");
?>

    <main class="main-content">

       

        <div class="row g-4">
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div>
                        <p class="text-muted mb-1 small text-uppercase fw-bold">Vendas</p>
                        <h2 class="mb-0 fw-bold"><?= $total['total_sales'] ?></h2>
                    </div>
                    <div class="stat-icon bg-danger-subtle text-danger">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div>
                        <p class="text-muted mb-1 small text-uppercase fw-bold">Products</p>
                        <h2 class="mb-0 fw-bold"><?= $total['total_products'] ?></h2>
                    </div>
                    <div class="stat-icon bg-primary-subtle text-primary">
                        <i class="bi bi-box"></i>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div>
                        <p class="text-muted mb-1 small text-uppercase fw-bold">Clients</p>
                        <h2 class="mb-0 fw-bold"><?= $total['total_cliente'] ?></h2>
                    </div>
                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div>
                        <p class="text-muted mb-1 small text-uppercase fw-bold">Rendimentos </p>
                        <h2 class="mb-0 fw-bold red">€ <?= $total['total_rev'] ?></h2>
                    </div>
                    <div class="stat-icon bg-warning-subtle text-warning">
                        <i class="bi bi-currency-euro"></i>
                    </div>
                </div>
            </div>

        </div>

 <div class="row g-4 mt-2">
    <div class="col-lg-6 col-12">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold blue mb-0">Melhores Vendidos</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr class="small text-uppercase text-muted">
                                <th>Produto</th>
                                <th class="text-end">Vendas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($popular_product_sql)): ?>
                            <tr>
                                <td class="fw-semibold"><?= $row['nome'] ?></td>
                                <td class="text-end"><span class="badge bg-success-subtle text-success rounded-pill"><?= $row['vendido'] ?> vendidos</span></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    

    <div class="col-lg-6 col-12">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold blue mb-0">Clientes Recentes</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr class="small text-uppercase text-muted">
                                <th>Cliente</th>
                                <th>Data</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($recent_users_sql)): ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?= $row['nome'] ?></div>
                                    <div class="small text-muted" style="font-size: 0.75rem;"><?= $row['email'] ?></div>
                                </td>
                                <td class="small text-muted">
                                    <?= date('d M, Y', strtotime($row['data_criacao'])) ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


     <div class="col-lg-6 col-12">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold blue mb-0">Stocks mais baixos</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr class="small text-uppercase text-muted">
                                <th>Nome Produtos</th>
                                <th>Stock</th>
                                <th>Atualizar Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($stock_sql)): ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?= $row['nome'] ?></div>
                                    
                                </td>
                                <td class="small text-muted">
                                    <div class="fw-semibold blue"><?= $row['stock'] ?> und</div>
                                </td>

                                <td class="small text-muted">
                                    <a href="edit_product.php?update_id=<?= $row['id_produto'] ?>" 
                                           class="btn rounded-pill  border bg-danger-subtle" 
                                           title="Editar">
                                            Atualizar 
                                        </a>
                                   
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    <div class="col-lg-6 col-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <h5 class="fw-bold blue mb-4">Resumo de vendidos</h5>
                <canvas id="salesChart" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-6 col-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <h5 class="fw-bold blue mb-4">Novo Clientes</h5>
                <canvas id="clientsChart" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>
</div>






        <div class="mt-5  border-dashed border rounded-4 text-center text-muted">

        </div>

    </main>

    <script>
        function toggleSidebar() {
            document.getElementById('mainSidebar').classList.toggle('active');
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // chart sales config
    const salesCtx = document.getElementById('salesChart').getContext('2d');
    new Chart(salesCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($sales_labels); ?>,
            datasets: [{
                label: 'Monthly Sales',
                data: <?php echo json_encode($sales_data); ?>,
                borderColor: '#cc0000',
                backgroundColor: 'rgba(204, 0, 0, 0.1)',
                fill: true,
                tension: 0.4,
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { display: false } },
                x: { grid: { display: false } }
            }
        }
    });

    // chart of clientes
    const clientsCtx = document.getElementById('clientsChart').getContext('2d');
    new Chart(clientsCtx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($clients_labels); ?>,
            datasets: [{
                label: 'New Clients',
                data: <?php echo json_encode($clients_data); ?>,
                backgroundColor: '#1b7a6f',
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { display: false } },
                x: { grid: { display: false } }
            }
        }
    });
</script>



</body>
</html>