<?php
session_start();
include("db_con.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// USER INFO
$sql_user = "SELECT nome, email,nif FROM cliente WHERE id_cliente = $user_id";
$res_user = mysqli_query($con, $sql_user);
$user = mysqli_fetch_assoc($res_user);

// ORDER HISTORY
$sql_orders = "
SELECT DISTINCT
    e.id_encomenda,
    e.data_encomenda,
    e.estado,
    p.valor
FROM encomenda e
INNER JOIN encomenda_produto ep ON e.id_encomenda = ep.id_encomenda
LEFT JOIN pagamento p ON p.id_encomenda = e.id_encomenda
WHERE e.id_cliente = $user_id 
  AND p.valor > 0
ORDER BY e.data_encomenda DESC;
";
$res_orders = mysqli_query($con, $sql_orders);

// ADDRESS INFO
$sql_address = mysqli_query($con, "SELECT 
    e.rua, 
    e.codigo_postal, 
    cp.cidade, 
    cp.localidade, 
    cp.pais
FROM endereco e
INNER JOIN codigo_postal_geral cp ON e.codigo_postal = cp.codigo_postal
WHERE e.id_cliente = $user_id
LIMIT 1;");

$address = mysqli_fetch_assoc($sql_address);





?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PREY | Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sigmar&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.scss">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.min.css">
</head>
<body>
    <?php include("navbar.php"); ?>
    
    <div class="container my-5">
        <div class="row g-4">
            <div class="mt-4">
                <a href="all_product.php" class="btn rounded-pill text-light fw-bold bg-danger">
                    <i class="bi bi-arrow-left"></i>
                </a>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm border-0 rounded-4 p-4">
                    <h4 class="mb-3 font blue">Meu Perfil</h4>
                    
                    <?php if (isset($_SESSION['profile_change_success'])): ?>
                        <?php if ($_SESSION['profile_change_success'] === 1): ?>
                            <div class="alert alert-success py-2 small">
                                <i class="bi bi-check-circle me-1"></i> Profile atualizado!
                            </div>
                        <?php else: ?>
                            <div class="alert alert-danger py-2 small">
                                <i class="bi bi-x-circle me-1"></i> Erro ao atualizar.
                            </div>
                        <?php endif; ?>
                        <?php unset($_SESSION['profile_change_success']); ?>
                    <?php endif; ?>

                    <form method="post" action="update_profile.php">
                        <div class="mb-3">
                            <label class="form-label">Nome</label>
                            <input type="text" name="nome" class="form-control" value="<?= htmlspecialchars($user['nome']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nif</label>
                            <input type="tel" name="nif" class="form-control" pattern="\d{9}" maxlength="9" value="<?= htmlspecialchars($user['nif']) ?>" >
                        </div>
                        <button name="update_profile" class="btn rounded-pill w-100">Salvar Alterações</button>
                    </form>

                    <div class="address-section mt-4 pt-4 border-top">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3">
                                <i class="bi bi-geo-alt-fill blue fs-4"></i>
                            </div>
                            <h4 class="blue font mb-0">Endereço</h4>
                        </div>

                        <?php if (isset($_SESSION['address_change_success'])): ?>
                            <div class="alert <?= $_SESSION['address_change_success'] === 1 ? 'alert-success' : 'alert-danger' ?> py-2 small">
                                <?= $_SESSION['address_change_success'] === 1 ? 'Endereço atualizado!' : 'Erro ao atualizar.' ?>
                            </div>
                            <?php unset($_SESSION['address_change_success']); ?>
                        <?php endif; ?>

                        <?php if ($address): ?>
                            <div class="address-details ms-2">
                                <p class="mb-1 text-muted small">Rua</p>
                                <h6 class="fw-bold mb-3"><?= htmlspecialchars($address["rua"]); ?></h6>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <h6 class="fw-bold small"><?= htmlspecialchars($address["codigo_postal"]); ?></h6>
                                    </div>                                        <p class="mb-0 text-muted small">Cód. Postal</p>

                                    <div class="col-6">
                                        <p class="mb-0 text-muted small">Cidade</p>
                                        <h6 class="fw-bold small"><?= htmlspecialchars($address["cidade"]); ?></h6>
                                    </div>
                                    <div class="col-6">
                                        <p class="mb-0 text-muted small">Localidade</p>
                                        <h6 class="fw-bold small"><?= htmlspecialchars($address["localidade"]); ?></h6>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-3">
                                <button type="button" class="btn rounded-pill px-4 btn-sm w-100 border" data-bs-toggle="modal" data-bs-target="#addressModal">
                                    <i class="bi bi-pencil-square me-2"></i>Alterar Endereço
                                </button>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-2">
                                <p class="text-muted small">Nenhum endereço registado.</p>
                               
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card shadow-sm border-0 rounded-4 p-4">
                    <h4 class="mb-3 font blue">Histórico de Encomendas</h4>
                    <?php if (mysqli_num_rows($res_orders) > 0): ?>
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Id_enc</th>
                                        <th>Data</th>
                                        <th>Estado</th>
                                        <th>Total</th>
                                        <th>Ação</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($order = mysqli_fetch_assoc($res_orders)): ?>
                                        <tr>
                                            <td>#<?= $order['id_encomenda'] ?></td>
                                            <td><?= date("d/m/Y", strtotime($order['data_encomenda'])) ?></td>
                                            <td><span class="badge bg-success"><?= $order['estado'] ?></span></td>
                                            <td>€<?= number_format((float)$order['valor'], 2, ',', '.') ?></td>
                                            <td>
                                                <a href="order_details.php?id=<?= $order['id_encomenda'] ?>">
                                                    <button class="btn rounded-pill px-3 opacity-75 border">Ver</button>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">Você ainda não tem encomendas.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addressModal" tabindex="-1" aria-labelledby="addressModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-0">
                    <h5 class="modal-title font red" id="addressModalLabel"><?= $address ? 'Editar Endereço' : 'Novo Endereço' ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="update_profile.php" method="POST">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label small text-muted">Rua</label>
                                <input type="text" name="rua" class="form-control rounded-3" value="<?= $address ? htmlspecialchars($address['rua']) : '' ?>" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small text-muted">Código Postal</label>
                                <input type="text" name="postal" class="form-control   rounded-3" pattern="\d{4}-\d{3}" value="<?= $address ? htmlspecialchars($address['codigo_postal']) : '' ?>" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small text-muted">Cidade</label>
                                <input type="text" name="cidade" class="form-control rounded-3" value="<?= $address ? htmlspecialchars($address['cidade']) : '' ?>" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small text-muted">Localidade</label>
                                <input type="text" name="local" class="form-control rounded-3" value="<?= $address ? htmlspecialchars($address['localidade']) : '' ?>" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small text-muted">País</label>
                                <select name="pais" class="form-select rounded-3">
                                    <option value="Portugal" <?= ($address && $address['pais'] == 'Portugal') ? 'selected' : '' ?>>Portugal</option>
                                    <option value="Espanha" <?= ($address && $address['pais'] == 'Espanha') ? 'selected' : '' ?>>Espanha</option>
                                </select>
                            </div>
                        </div>
                        <button name="update_address" class="btn mt-3 rounded-pill w-100">Salvar Alterações</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>