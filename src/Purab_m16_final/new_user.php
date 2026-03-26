<?php
session_start();
include("db_con.php");

use FontLib\Table\Type\post;



if (isset($_POST['set_new_user'])) {
    $user_name = $_POST['user_name'];
    $user_apelido = $_POST['user_apelido'];
    $user_email = $_POST['user_email'];
    $user_tele = $_POST['user_tele'];
    $user_password = $_POST['user_pass'];



    $check_sql = "
    SELECT 
        c.id_cliente,
        car.id_carrinho
    FROM cliente c
    LEFT JOIN carrinho car 
        ON car.id_cliente = c.id_cliente
    WHERE c.email = '$user_email'
    AND c.palavra_passe = '$user_password'
    LIMIT 1
";


    $check_result = mysqli_query($con, $check_sql);
    if (mysqli_num_rows($check_result) == 1) {
        $user = mysqli_fetch_assoc($check_result);
        $_SESSION["user_id"] = $user["id_cliente"];
        $_SESSION['cart'] = $user['id_carrinho'];

        header("Location: checkout.php");
        exit();
    } else {
        $sql = "INSERT INTO cliente (nome, apelido, email, telefone, palavra_passe) 
        VALUES ('$user_name', '$user_apelido', '$user_email', '$user_tele', '$user_password')";
        if (mysqli_query($con, $sql)) {
            $user_id = mysqli_insert_id($con);
            $_SESSION["user_id"] = $user_id;
            $sql2 = "INSERT INTO carrinho (id_cliente,data_criacao) VALUES ($user_id, NOW())";

            mysqli_query($con, $sql2);
            // Get the cart ID
            $cart_id = mysqli_insert_id($con);
            $_SESSION['cart'] = $cart_id;



            // fetch from the carr temp and save to carrinho_produto of db
            if (!empty($_SESSION['carrinho_temp'])) {

                foreach ($_SESSION['carrinho_temp'] as $id => $item) {

                    $id_produto = $id;
                    $qtd        = (int)$item['qtd'];


                    mysqli_query($con, "
                        INSERT INTO carrinho_produto (id_carrinho, id_produto, quantidade)
                        VALUES ($cart_id, '$id_produto', $qtd)
                    ");
                }

           

                // Clear temp cart
                unset($_SESSION['carrinho_temp']);
                header('Location: checkout.php');
                exit();

            }






           if (!isset($_SESSION['temp_cart'])) {
                header('Location: index.php');
           }
           
           
        } else {
            echo "Error: " . $sql . "<br>" . mysqli_error($con);
        }
    }
}
