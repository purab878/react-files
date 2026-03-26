<?php
session_start();
include("../db_con.php");

// for produtcts
if(isset($_GET['id_prod']) && isset($_GET['status'])){
    $id = mysqli_real_escape_string($con, $_GET['id_prod']);
    $status = (int)$_GET['status'];


    $sql = "UPDATE produto SET status = $status WHERE id_produto = '$id'";
    
    if(mysqli_query($con, $sql)){
        header("Location: manage_products.php");
        exit();
    } else {
        echo "Erro ao atualizar status: " . mysqli_error($con);
    }
}

// for cliente
if(isset($_GET['id_cliente']) && isset($_GET['status'])){
    $id = mysqli_real_escape_string($con, (int)$_GET['id_cliente']);
    $status = (int)$_GET['status'];

  
    $sql = "UPDATE cliente SET status = $status WHERE id_cliente = '$id'";
    
    if(mysqli_query($con, $sql)){
        header("Location: manage_cliente.php");
        exit();
    } else {
        echo "Erro ao atualizar status: " . mysqli_error($con);
    }
}
// for cat
if(isset($_GET['id_cat']) && isset($_GET['status'])){
    $id = mysqli_real_escape_string($con, $_GET['id_cat']);
    $status = (int)$_GET['status'];


    $sql = "UPDATE categoria SET status = $status WHERE id_categoria = '$id'";
    
    if(mysqli_query($con, $sql)){
        header("Location: manage_category.php");
        exit();
    } else {
        echo "Erro ao atualizar status: " . mysqli_error($con);
    }
}

// for admins
if(isset($_GET['id_admin']) && isset($_GET['status'])){
    $id = mysqli_real_escape_string($con, $_GET['id_admin']);
    $status = (int)$_GET['status'];


    $sql = "UPDATE admin SET status = $status WHERE id_admin = '$id'";
    
    if(mysqli_query($con, $sql)){
        header("Location: manage_admin.php");
        exit();
    } else {
        echo "Erro ao atualizar status: " . mysqli_error($con);
    }
}


?>