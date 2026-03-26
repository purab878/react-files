<?php

use FontLib\Table\Type\post;
session_start();
include('db_con.php');

if (isset($_POST['add_to_cart']) && isset($_POST['id_produto'])) {

    $id_produto = mysqli_real_escape_string($con, $_POST['id_produto']);

    $quantity = isset($_POST["quantity"]) ? (int) $_POST["quantity"] : 1;


    $sql = "SELECT 
         
            p.nome,
            p.preco,
            p.stock,
            pi.caminho_imagem
        FROM produto p
        LEFT JOIN produto_imagem pi ON p.id_produto = pi.id_produto
        WHERE p.id_produto = '$id_produto';
";
    $result = mysqli_query($con, $sql);
    $produto = mysqli_fetch_assoc($result);



    if (!$produto) {
        die("Produto não encontrado.");
    }

    // Check stock
    if ($quantity > $produto['stock']) {
        $_SESSION["error_message"] = "Quantidade excede estoque.";
        header("Location: all_product.php");
        exit();
    }

    //  LOGGED IN DATABASE
    if (isset($_SESSION['user_id']) && isset($_SESSION['cart'])) {

        $idCarrinho = (int) $_SESSION['cart'];

        $sql = "
            INSERT INTO carrinho_produto (id_carrinho, id_produto, quantidade)
            VALUES ($idCarrinho, '$id_produto', $quantity)
            ON DUPLICATE KEY UPDATE
            quantidade = quantidade + VALUES(quantidade)
        ";

        if (!mysqli_query($con, $sql)) {
            die("Erro DB: " . mysqli_error($con));
        } else {
            header("all_product.php");
        }

    }

    // TEMP SESSION
    else {

        if (!isset($_SESSION['carrinho_temp'])) {
            $_SESSION['carrinho_temp'] = [];
        }

        if (isset($_SESSION['carrinho_temp'][$id_produto])) {

            $_SESSION['carrinho_temp'][$id_produto]['qtd'] += $quantity;

        } else {

            $_SESSION['carrinho_temp'][$id_produto] = [
                'nome' => $produto['nome'],  // FIXED
                'imagem' => $produto['caminho_imagem'],  // FIXED
                'preco' => $produto['preco'],
                'qtd' => $quantity
            ];
        }
    }





    header("Location: all_product.php?added=true");
    exit();
}


?>