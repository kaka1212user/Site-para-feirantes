<?php
session_start();
require_once "Manipula.php";

$banco = new Manipula();

if($_SESSION['tipo_usuario'] != 'admin' && $_SESSION['tipo_usuario'] != 'feirante'){
    header("Location: login.php");
    exit;
}

if(isset($_POST['enviar'])){

    $campos_produto = array(
        'nome_produto',
        'preco_produto',
        'quantidade_produto',
        'unidade_produto',
        'categoria_produto',
        'validade_produto',
        'local_feira',
        'descricao_produto'
    );

    if($banco->peloMenosUmCampoPreenchido($campos_produto) || $banco->imagemFoiEnviada('imagem_produto')){

        $id_usuario = $_SESSION['id_usuario'];

        $nome_produto = $_POST['nome_produto'];
        $preco_produto = $_POST['preco_produto'];
        $quantidade_produto = $_POST['quantidade_produto'];
        $unidade_produto = $_POST['unidade_produto'];
        $categoria_produto = $_POST['categoria_produto'];
        $validade_produto = $_POST['validade_produto'];
        $local_feira = $_POST['local_feira'];
        $descricao_produto = $_POST['descricao_produto'];
        $imagem_produto = $banco->salvarImagemProduto('imagem_produto');

        if($banco->cadastrarProduto($id_usuario, $nome_produto, $preco_produto, $quantidade_produto, $unidade_produto, $categoria_produto, $validade_produto, $local_feira, $descricao_produto, $imagem_produto)){

            if($_SESSION['tipo_usuario'] == 'admin'){
                header("Location: painel_admin.php");
            }else{
                header("Location: painel_feirante.php");
            }
            exit;

        }else{

            echo "
            <!DOCTYPE html>
            <html lang='pt-br'>
            <head>
            <meta charset='UTF-8'>
            <title>Erro ao cadastrar</title>
            <link rel='stylesheet' href='style.css'>
            </head>
            <body>

            <div class='container'>
                <div class='card'>
                    <h1>❌ Erro ao cadastrar produto!</h1>
                    <p style='text-align:center; margin-bottom:25px;'>
                        Verifique se os novos campos existem na tabela tb_produto.
                    </p>
                    <a href='cadastrar_produto.php'><button>TENTAR NOVAMENTE</button></a>
                </div>
            </div>

            <div class='footer'>© copyright caua.ferreira</div>

            </body>
            </html>
            ";
        }

    }else{
        echo "<script>alert('Preencha pelo menos um campo!');history.back();</script>";
        exit;
    }

}else{
    header("Location: cadastrar_produto.php");
    exit;
}
?>
