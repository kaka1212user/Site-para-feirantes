<?php
session_start();
require_once "Manipula.php";

$banco = new Manipula();

if($_SESSION['tipo_usuario'] != 'admin' && $_SESSION['tipo_usuario'] != 'feirante'){
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

/* NÃO DEIXA DELETAR O ADMIN PRINCIPAL */
if($id == 1){

    echo "O administrador principal não pode ser deletado.";

    exit;
}

/* DELETA OS PRODUTOS DO USUÁRIO */
$banco->deletarProdutosDoUsuario($id);

/* DEPOIS DELETA O USUÁRIO */
if($banco->deletarUsuario($id)){

    header("Location: painel_admin.php");
    exit;

}else{

    echo "Erro ao deletar usuário: " . $banco->erro();
}

?>
