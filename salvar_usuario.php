<?php
require_once "Manipula.php";

$banco = new Manipula();

if(isset($_POST['enviar'])){

    if(
        !empty($_POST['nome_usuario']) &&
        !empty($_POST['senha_usuario']) &&
        !empty($_POST['cpf']) &&
        !empty($_POST['telefone']) &&
        !empty($_POST['area_de_producao'])
    ){

        $nome_usuario = $_POST['nome_usuario'];
        $senha_usuario = $_POST['senha_usuario'];
        $cpf = $_POST['cpf'];
        $telefone = $_POST['telefone'];
        $area_de_producao = $_POST['area_de_producao'];

        $resultado = $banco->cpfExiste($cpf);

        if($resultado->num_rows > 0){
            echo "<!DOCTYPE html>
                <html lang='pt-br'>
                <head>
                <meta charset='UTF-8'>
                <title>CPF já cadastrado</title>
                <link rel='stylesheet' href='style.css'>
                </head>
                <body>

                <div class='container'>
                    <div class='card'>

                        <h1>⚠ CPF já cadastrado!</h1>

                        <p style='text-align:center; margin-bottom:25px;'>
                            Este CPF já existe no sistema.
                        </p>

                        <a href='cadastrar_usuario.php'>
                            <button>TENTAR NOVAMENTE</button>
                        </a>

                        <br><br>

                        <a href='index.php'>
                            <button>VOLTAR AO INÍCIO</button>
                        </a>

                    </div>
                </div>

                <div class='footer'>© copyright caua.ferreira</div>

                </body>
                </html>";

        }else{

            if($banco->cadastrarUsuario($nome_usuario, $senha_usuario, $cpf, $telefone, $area_de_producao)){
                echo "<!DOCTYPE html>
                <html lang='pt-br'>
                <head>
                <meta charset='UTF-8'>
                <title>Cadastro realizado</title>
                <link rel='stylesheet' href='style.css'>
                </head>
                <body>

                <div class='container'>
                    <div class='card'>
                        <h1>✅ Cadastro realizado!</h1>

                        <p style='text-align:center; margin-bottom:25px;'>
                            Usuário cadastrado com sucesso no sistema.
                        </p>

                        <a href='login.php'>
                            <button>IR PARA LOGIN</button>
                        </a>

                        <br><br>

                        <a href='index.php'>
                            <button>VOLTAR AO INÍCIO</button>
                        </a>
                    </div>
                </div>

                <div class='footer'>© copyright caua.ferreira</div>

                </body>
                </html>";

            }else{
                echo "<!DOCTYPE html>
                <html lang='pt-br'>
                <head>
                <meta charset='UTF-8'>
                <title>Erro ao cadastrar</title>
                <link rel='stylesheet' href='style.css'>
                </head>
                <body>

                <div class='container'>
                    <div class='card'>

                        <h1>❌ Erro ao cadastrar!</h1>

                        <p style='text-align:center; margin-bottom:25px;'>
                            Ocorreu um erro ao cadastrar o usuário.
                        </p>

                        <a href='cadastrar_usuario.php'>
                            <button>TENTAR NOVAMENTE</button>
                        </a>

                        <br><br>

                        <a href='index.php'>
                            <button>VOLTAR AO INÍCIO</button>
                        </a>

                    </div>
                </div>

                <div class='footer'>© copyright caua.ferreira</div>

                </body>
                </html>";
            }
        }

    }else{
        echo "<script>alert('Todos campos são obrigatórios!');history.back();</script>";
        exit;
    }

}else{
    header("Location: cadastrar_usuario.php");
    exit;
}
?>
