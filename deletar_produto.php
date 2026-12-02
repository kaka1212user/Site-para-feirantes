<?php
session_start();
require_once "Manipula.php";

$banco = new Manipula();

if($_SESSION['tipo_usuario'] != 'admin' && $_SESSION['tipo_usuario'] != 'feirante'){
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

if($banco->deletarProduto($id)){

    if($_SESSION['tipo_usuario'] == 'admin'){
        header("Location: painel_admin.php");
    }else{
        header("Location: painel_feirante.php");
    }
    exit;

}else{

    echo "Erro ao deletar";
}
?>
