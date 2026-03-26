<?php
session_start();
include("db_con.php");



// UPDATE QUANTITY
if (isset($_GET['update_qty'], $_GET['id'])) {

    $id = mysqli_real_escape_string($con, $_GET['id']);
    $action = $_GET['update_qty'];

    // Get stock
    $sql = "SELECT stock FROM produto WHERE id_produto='$id' LIMIT 1";
    $result = mysqli_query($con, $sql);
    $produto = mysqli_fetch_assoc($result);

    if (!$produto) {
        header("Location: all_product.php");
        exit;
    }

    $stock = (int)$produto['stock'];

   
    // LOGGED USER
   
    if (isset($_SESSION['user_id']) && isset($_SESSION['cart'])) {

        $idCarrinho = (int)$_SESSION['cart'];

        $sql = "SELECT quantidade 
                FROM carrinho_produto 
                WHERE id_carrinho = $idCarrinho 
                AND id_produto = '$id' 
                LIMIT 1";

        $result = mysqli_query($con, $sql);
        $item = mysqli_fetch_assoc($result);

        if ($item) {

            $current_qtd = (int)$item['quantidade'];

            if ($action === 'plus' || $action === 'plus_c') {

                if ($current_qtd < $stock) {
                    mysqli_query($con, "
                        UPDATE carrinho_produto 
                        SET quantidade = quantidade + 1
                        WHERE id_carrinho = $idCarrinho 
                        AND id_produto = '$id'
                    ");
                     $_SESSION["no_stock"] = '';
                    

                    
                }
                else {
                    $_SESSION["no_stock"] = 'Não Temos Stock';
                }

            } elseif ($action === 'minus' || $action === 'minus_c') {

                if ($current_qtd > 1) {
                    mysqli_query($con, "
                        UPDATE carrinho_produto 
                        SET quantidade = quantidade - 1
                        WHERE id_carrinho = $idCarrinho 
                        AND id_produto = '$id'
                    ");
                    
                  

                } else {
                    mysqli_query($con, "
                        DELETE FROM carrinho_produto 
                        WHERE id_carrinho = $idCarrinho 
                        AND id_produto = '$id'
                    ");
                   
                   


                   
                }
                 $_SESSION["no_stock"] = '';
                  
            }

        }
    }

   
    // GUEST USER (TEMP CART)
   
    else {

        if (isset($_SESSION['carrinho_temp'][$id])) {

            if ($action === 'plus') {

                if ($_SESSION['carrinho_temp'][$id]['qtd'] < $stock) {
                    $_SESSION['carrinho_temp'][$id]['qtd']++;
                }

            } elseif ($action === 'minus') {

                $_SESSION['carrinho_temp'][$id]['qtd']--;

                if ($_SESSION['carrinho_temp'][$id]['qtd'] <= 0) {
                    unset($_SESSION['carrinho_temp'][$id]);
                }
            }
        }
    }

   
    // REDIRECT FOR BOTH
   
    if ($action === 'plus_c' || $action === 'minus_c') {
        header("Location: checkout.php");
    } else {
        header("Location: all_product.php");
    }

    exit();
}



//    REMOVE PRODUCT

if (isset($_GET['remove'])) {

    $id = mysqli_real_escape_string($con, $_GET['remove']);

    /* Logged user → delete from DB */
    if (isset($_SESSION['user_id']) && isset($_SESSION['cart'])) {

        $idCarrinho = (int)$_SESSION['cart'];

        mysqli_query($con, "
            DELETE FROM carrinho_produto 
            WHERE id_carrinho = $idCarrinho 
            AND id_produto = '$id'
        ");

    } 
   
    else {
        unset($_SESSION['carrinho_temp'][$id]);
    }

    header("Location: all_product.php?added=true");
    exit;
}
?>
