<?php
session_start();
include('db_con.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = mysqli_real_escape_string($con, $_SESSION['user_id']);
$cart_id = isset($_SESSION['cart']) ? mysqli_real_escape_string($con, $_SESSION['cart']) : null;

$subtotal = 0;
$carrinho_produtos = [];

if ($cart_id) {
    $sql = "SELECT cp.id_produto, cp.quantidade AS qtd, p.nome, p.preco, pi.caminho_imagem AS imagem
            FROM carrinho_produto cp
            INNER JOIN produto p ON cp.id_produto = p.id_produto
            LEFT JOIN produto_imagem pi ON p.id_produto = pi.id_produto
            WHERE cp.id_carrinho = '$cart_id'";
    
    $result = mysqli_query($con, $sql);
    
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $carrinho_produtos[] = $row;
            $subtotal += (float)$row['preco'] * (int)$row['qtd'];
        }
    }
    $_SESSION['subtotal'] = $subtotal;
}

$address_query = "
    SELECT 
        e.rua, 
        e.codigo_postal, 
        cp.cidade, 
        cp.localidade, 
        cp.pais,
        c.nif
    FROM endereco e
    INNER JOIN codigo_postal_geral cp ON e.codigo_postal = cp.codigo_postal
    INNER JOIN cliente c ON e.id_cliente = c.id_cliente
    WHERE e.id_cliente = '$user_id' 
    LIMIT 1";

$address_result = mysqli_query($con, $address_query);
$address_data = mysqli_fetch_assoc($address_result);
$has_address = ($address_data) ? true : false;

?>

<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PREY! | Finalizar Compra</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Sigmar&family=Roboto:wght@100..900&family=Phudu:wght@300..900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.scss">
  
  <style>
      .payment-methods .form-check {
          padding: 1rem;
          border: 1px solid #eee;
          border-radius: 12px;
          margin-bottom: 10px;
          transition: 0.3s;
      }
      .payment-methods .form-check:has(input:checked) {
          border-color: #000;
          background-color: #f8f9fa;
      }
      input:invalid { border-color: #dc3545; }
  </style>
</head>
<body class="bg-light">

<?php include("navbar.php"); ?>

<div class="container my-5">
    <div class="row g-4">
        
        <div class="col-lg-5 order-1 order-lg-2">
            <div class="card shadow-sm border-0 rounded-4 p-4 sticky-lg-top" style="top:100px;">
                <h4 class="mb-4 font red">Resumo do Pedido</h4>
                
                <div class="cart-items mb-4" style="max-height: 400px; overflow-y: auto;">
                    <?php if (empty($carrinho_produtos)): ?>
                        <p class="text-muted">O seu carrinho está vazio.</p>
                    <?php else: ?>
                        <?php foreach ($carrinho_produtos as $item): ?>
                        <div class="d-flex gap-3 align-items-center mb-3">
                            <img src="<?= htmlspecialchars($item['imagem'] ?? 'default.jpg'); ?>" 
                                 style="width:70px;height:70px;object-fit:cover;border-radius:15px;">
                            
                            <div class="flex-grow-1">
                                <h6 class="mb-1 fw-bold"><?= htmlspecialchars($item['nome']); ?></h6>
                                <div class="qty-box border rounded-pill d-flex align-items-center px-2 py-1" style="width: fit-content;">
                                    <a class="text-decoration-none me-2" href="cart_actions.php?update_qty=minus_c&id=<?= $item['id_produto'] ?>">
                                        <i class="bi <?= ($item['qtd'] <= 1) ? 'bi-trash text-danger' : 'bi-dash text-dark' ?>"></i>
                                    </a>
                                    <span class="small fw-bold px-1"><?= $item['qtd']; ?></span>
                                    <a class="text-decoration-none ms-2 text-dark" href="cart_actions.php?update_qty=plus_c&id=<?= $item['id_produto'] ?>">+</a>
                                </div>
                            </div>
                            <div class="text-end">
                                <span class="font blue d-block fw-bold">€<?= number_format($item['preco'] * $item['qtd'], 2, ',', '.'); ?></span>
                                <small class="text-muted">€<?= number_format($item['preco'], 2, ',', '.'); ?> cada</small>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="border-top pt-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-bold">€<?= number_format($subtotal, 2, ',', '.') ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">IVA (23%)</span>
                        <span class="fw-bold">€<?= number_format($subtotal * 0.23, 2, ',', '.') ?></span>
                    </div>
                    <div class="d-flex justify-content-between mt-3 pt-3 border-top">
                        <h5 class="font mb-0">Total</h5>
                        <h5 class="font red mb-0">€<?= number_format($subtotal * 1.23, 2, ',', '.') ?></h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7 order-2 order-lg-1">
            <form action="fatura.php" method="POST" id="checkoutForm">
                
                <div class="card shadow-sm border-0 rounded-4 mb-4 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="font blue mb-0">1. Detalhes de Envio</h4>
                        <?php if($has_address): ?>
                            <a href="profile.php" class="btn btn-sm btn-outline-secondary rounded-pill">Editar Perfil</a>
                        <?php endif; ?>
                    </div>

                    <?php if (!$has_address): ?>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-bold">NIF</label>
                            <input type="text" name="nif" class="form-control rounded-3" placeholder="Contribuinte" pattern="\d{9}" maxlength="9" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Morada (Rua)</label>
                            <input type="text" name="rua" class="form-control rounded-3" placeholder="Nome da rua e número" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Código Postal</label>
                            <input type="text" name="codigo_postal" class="form-control rounded-3" placeholder="0000-000" pattern="\d{4}-\d{3}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Cidade</label>
                            <input type="text" name="cidade" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Localidade</label>
                            <input type="text" name="local" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">País</label>
                            <select name="pais" class="form-select rounded-3">
                                <option value="Portugal">Portugal</option>
                                <option value="Espanha">Espanha</option>
                            </select>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="bg-light p-3 rounded-4 border-start border-5 border-danger">
                        <p class="mb-1"><i class="bi bi-person-vcard blue me-2"></i><strong>NIF:</strong> <?= htmlspecialchars($address_data['nif']) ?></p>
                        <p class="mb-1"><i class="bi bi-geo-alt-fill blue me-2"></i><?= htmlspecialchars($address_data['rua']) ?></p>
                        <p class="mb-1"><i class="bi bi-pin-map-fill blue me-2"></i><?= htmlspecialchars($address_data['localidade']) ?></p>
                        <p class="mb-1"><i class="bi bi-mailbox blue me-2"></i><?= htmlspecialchars($address_data['codigo_postal']) ?> 
                        <?= htmlspecialchars($address_data['cidade']) ?></p>
                        <p class="mb-0"><i class="bi bi-globe blue me-2"></i><?= htmlspecialchars($address_data['pais']) ?></p>
                  
                        <input type="hidden" name="existing_address" value="1">
                    </div>
                    <?php endif; ?>
                </div>

                <div class="card shadow-sm border-0 rounded-4 p-4">
                    <h4 class="mb-4 font blue">2. Método de Pagamento</h4>
                    
                    <div class="payment-methods">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" value="credit_card" id="cardPay" checked onclick="toggleCardFields(true)">
                            <label class="form-check-label d-flex justify-content-between align-items-center w-100 ps-2" for="cardPay">
                                <span class="fw-bold">Cartão de Crédito/Débito</span>
                                <span><i class="bi bi-credit-card fs-5"></i></span>
                            </label>
                        </div>

                        <div id="cardDetails" class="row g-3 mb-4 ps-4 pe-2 pt-2">
                            <div class="col-12">
                                <input type="text" name="card_number" id="cardNum" class="form-control rounded-3" placeholder="Número do Cartão" pattern="\d{16}">
                            </div>
                            <div class="col-6">
                                <input type="text" name="expiry" id="cardExp" class="form-control rounded-3" placeholder="MM/AA" pattern="\d{2}/\d{2}">
                            </div>
                            <div class="col-6">
                                <input type="text" name="cvv" id="cardCvv" class="form-control rounded-3" placeholder="CVV" pattern="\d{3}">
                            </div>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" value="paypal" id="paypalPay" onclick="toggleCardFields(false)">
                            <label class="form-check-label d-flex justify-content-between align-items-center w-100 ps-2" for="paypalPay">
                                <span class="fw-bold">PayPal</span>
                                <span><i class="bi bi-paypal fs-5 red"></i></span>
                            </label>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="radio" name="payment_method" value="mbway" id="mbwayPay" onclick="toggleCardFields(false)">
                            <label class="form-check-label d-flex justify-content-between align-items-center w-100 ps-2" for="mbwayPay">
                                <span class="fw-bold">MB Way</span>
                                <span class="badge bg-primary rounded-pill">Apenas PT</span>
                            </label>
                        </div>
                    </div>

                    <button type="submit" name="payment" class="btn btn-lg w-100 rounded-pill font mt-2 py-3">
                        Confirmar e Pagar €<?= number_format($subtotal * 1.23, 2, ',', '.') ?>
                    </button>
                    
                    <p class="text-center text-muted small mt-3">
                        <i class="bi bi-lock-fill"></i> Checkout Seguro e Encriptado
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>
  <?php include('footer.php'); ?>


<script>
    function toggleCardFields(show) {
        const details = document.getElementById('cardDetails');
        const inputs = details.querySelectorAll('input');
        
        if (show) {
            details.style.display = 'flex';
            inputs.forEach(i => i.setAttribute('required', ''));
        } else {
            details.style.display = 'none';
            inputs.forEach(i => {
                i.removeAttribute('required');
                i.value = '';
            });
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        toggleCardFields(document.getElementById('cardPay').checked);
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>