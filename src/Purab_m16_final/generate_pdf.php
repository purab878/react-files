<?php

ob_start();

require_once 'vendor/autoload.php';
include('db_con.php');

use Dompdf\Dompdf;
use Dompdf\Options;

session_start();


error_reporting(0);
ini_set('display_errors', 0);

if (!isset($_SESSION['id_encomenda'])) {
    die("Erro: Sessão expirada ou encomenda não encontrada.");
}

$id_encomenda = (int) $_SESSION['id_encomenda'];


//    FETCH ORDER + CLIENT
// 
$sql_order = "
SELECT 
    e.data_encomenda,
    p.metodo,
    c.nome AS cliente_nome,
    c.nif,
    en.rua,
    cp.codigo_postal,
    cp.cidade,
    cp.pais
FROM encomenda e
JOIN pagamento p ON p.id_encomenda = e.id_encomenda
JOIN cliente c ON c.id_cliente = e.id_cliente
JOIN endereco en ON en.id_cliente = c.id_cliente
JOIN codigo_postal_geral cp ON cp.codigo_postal = en.codigo_postal
WHERE e.id_encomenda = $id_encomenda
LIMIT 1
";

$res_order = mysqli_query($con, $sql_order);
$order = mysqli_fetch_assoc($res_order);

if (!$order) {
    die("Erro: Dados da encomenda não encontrados.");
}

$data_encomenda   = date("d/m/Y H:i", strtotime($order['data_encomenda']));
$metodo_pagamento = ucfirst($order['metodo']);
$cliente_nome     = $order['cliente_nome'];
$nif              = !empty($order['nif']) ? $order['nif'] : "999999999";


$sql_items = "
SELECT 
    pr.nome,
    ep.quantidade,
    ep.preco_unitario,
    (ep.quantidade * ep.preco_unitario) AS subtotal
FROM encomenda_produto ep
JOIN produto pr ON pr.id_produto = ep.id_produto
WHERE ep.id_encomenda = $id_encomenda
";

$res_items = mysqli_query($con, $sql_items);
$items = [];
$subtotal_valor = 0;

while ($row = mysqli_fetch_assoc($res_items)) {
    $items[] = $row;
    $subtotal_valor += $row['subtotal'];
}

$iva = $subtotal_valor * 0.23;
$total = $subtotal_valor + $iva;


$html = "
<html>
<head>
<style>
    body { font-family: 'Helvetica', sans-serif; font-size: 11px; color: #333; }
    .header-table { width: 100%; border-bottom: 2px solid #8B0000; padding-bottom: 10px; margin-bottom: 20px; }
    .invoice-title { font-size: 22px; color: #8B0000; font-weight: bold; }
    .info-table { width: 100%; margin-bottom: 30px; }
    .items-table { width: 100%; border-collapse: collapse; }
    .items-table th { background-color: #8B0000; color: white; padding: 8px; text-align: left; }
    .items-table td { padding: 8px; border-bottom: 1px solid #ddd; }
    .totals-table { width: 30%; margin-left: auto; margin-top: 20px; font-size: 12px; }
    .total-row { color: #8B0000; font-weight: bold; font-size: 14px; }
    .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 9px; color: #777; }
</style>
</head>
<body>

<table class='header-table'>
    <tr>
        <td><span class='invoice-title'>FATURA</span></td>
        <td style='text-align: right;'><strong>PREY Store</strong><br>NIF: PT123456789</td>
    </tr>
</table>

<table class='info-table'>
    <tr>
        <td width='50%'>
            <strong>Dados da Encomenda:</strong><br>
            Número: #$id_encomenda<br>
            Data: $data_encomenda<br>
            Pagamento: $metodo_pagamento
        </td>
        <td>
            <strong>Faturado a:</strong><br>
            $cliente_nome<br>
            {$order['rua']}<br>
            {$order['codigo_postal']} {$order['cidade']}<br>
            NIF: $nif
        </td>
    </tr>
</table>

<table class='items-table'>
    <thead>
        <tr>
            <th>Produto</th>
            <th>Qtd</th>
            <th>Preço Unit.</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>";

foreach ($items as $item) {
    $html .= "
        <tr>
            <td>{$item['nome']}</td>
            <td>{$item['quantidade']}</td>
            <td>" . number_format($item['preco_unitario'], 2) . "€</td>
            <td>" . number_format($item['subtotal'], 2) . "€</td>
        </tr>";
}

$html .= "
    </tbody>
</table>

<table class='totals-table'>
    <tr><td>Subtotal:</td><td style='text-align:right'>" . number_format($subtotal_valor, 2) . "€</td></tr>
    <tr><td>IVA (23%):</td><td style='text-align:right'>" . number_format($iva, 2) . "€</td></tr>
    <tr class='total-row'><td>TOTAL:</td><td style='text-align:right'>" . number_format($total, 2) . "€</td></tr>
</table>

<div class='footer'>
    <p>Obrigado pela sua compra na PREY Store. Documento processado por computador.</p>
</div>

</body>
</html>";


$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

ob_end_clean();

$dompdf->stream("fatura_$id_encomenda.pdf", ["Attachment" => 0]);
exit;