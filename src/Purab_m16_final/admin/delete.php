<?php


session_start();
include("../db_con.php");

if(isset($_GET["id_prod"])){
    $id_prod = $_GET["id_prod"];



    $sql_prod_img = "DELETE FROM produto_imagem where id_produto = '$id_prod'";
    $sql_prod = "DELETE FROM produto where id_produto = '$id_prod'";


    if(mysqli_query($con, $sql_prod_img)){
        mysqli_query($con,"$sql_prod");

        $_SESSION["product_deleted"] = "Produto Apagado";
        header('Location: manage_products.php');
        exit();
    }



}

if (isset($_GET['id_cliente'])) {
    $id_cliente = (int)$_GET['id_cliente'];

    // 1. delete cart items
    $sql_items = "DELETE FROM carrinho_produto 
                  WHERE id_carrinho IN (SELECT id_carrinho FROM carrinho WHERE id_cliente = $id_cliente)";
    
    // 2. delete the cart 
    $sql_carrinho = "DELETE FROM carrinho WHERE id_cliente = $id_cliente";
    
    // 3. delete the client
    $sql_del_user = "DELETE FROM cliente WHERE id_cliente = $id_cliente";

   
    if (mysqli_query($con, $sql_items)) {
        if (mysqli_query($con, $sql_carrinho)) {
            if (mysqli_query($con, $sql_del_user)) {
               
                header('location: manage_cliente.php?msg=deleted');
                exit();
            }
        }
    }
    
    header('location: manage_cliente.php?msg=error');
    exit();
}


// delete categoria
if (isset($_GET['id_cat'])) {
    $id_cat = $_GET['id_cat'];


    $sql_cat = "DELETE FROM categoria where id_categoria = '$id_cat'";
    
  
   
    if (mysqli_query($con, $sql_cat)) {
      
                header('location: manage_category.php?msg=deleted');
                exit();
       
}
    
   
}


// delete admin
if (isset($_GET['id_admin'])) {
    $id_admin = $_GET['id_admin'];


    $sql_cat = "DELETE FROM admin where id_admin = '$id_admin'";
    
  
   
    if (mysqli_query($con, $sql_cat)) {
      
                header('location: manage_admin.php?msg=deleted');
                exit();
       
}
    
   
}

?>