<?php
session_start();
require_once "Manipula.php";

$banco = new Manipula();

if($_SESSION['tipo_usuario'] != 'admin' && $_SESSION['tipo_usuario'] != 'feirante'){
    header("Location: login.php");
    exit;
}

if(isset($_POST['enviar'])){

    if(
        !empty($_POST['id_usuario']) &&
        !empty($_POST['nome_usuario']) &&
        !empty($_POST['cpf']) &&
        !empty($_POST['telefone']) &&
        !empty($_POST['area_de_producao']) &&
        !empty($_POST['tipo_usuario'])
    ){

        $id_usuario = $_POST['id_usuario'];
        $nome_usuario = $_POST['nome_usuario'];
        $cpf = $_POST['cpf'];
        $telefone = $_POST['telefone'];
        $area_de_producao = $_POST['area_de_producao'];
        $tipo_usuario = $_POST['tipo_usuario'];

        if($banco->atualizarUsuario($id_usuario, $nome_usuario, $cpf, $telefone, $area_de_producao, $tipo_usuario)){

            header("Location: painel_admin.php");
            exit;

        }else{

            echo "Erro ao atualizar usuário";
        }

    }else{
        echo "<script>alert('Todos campos são obrigatórios!');history.back();</script>";
        exit;
    }

}else{
    header("Location: painel_admin.php");
    exit;
}
?>
