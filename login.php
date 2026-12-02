<?php
session_start();
require_once "Manipula.php";

$banco = new Manipula();

if(isset($_POST['enviar'])){

    if(!empty($_POST['nome_usuario']) && !empty($_POST['senha_usuario'])){

        $nome_usuario = $_POST['nome_usuario'];
        $senha_usuario = $_POST['senha_usuario'];

        $resultado = $banco->buscarUsuarioLogin($nome_usuario, $senha_usuario);

        if($resultado->num_rows > 0){

            $usuario = $resultado->fetch_assoc();

            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['nome_usuario'] = $usuario['nome_usuario'];
            $_SESSION['tipo_usuario'] = $usuario['tipo_usuario'];

            if($usuario['tipo_usuario'] == 'admin'){
                header("Location: painel_admin.php");
            }else{
                header("Location: painel_feirante.php");
            }
            exit;

        }else{
            echo "<center><p style='color:red;'>Login inválido</center></p>";
        }

    }else{
        echo "<center><p style='color:red;'>Todos campos são obrigatórios</p></center>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<div class="card">

<h1>LOGIN</h1>

<form method="POST">

<input type="text" name="nome_usuario" placeholder="Usuário">

<input type="password" name="senha_usuario" placeholder="Senha">

<button type="submit" name="enviar">ENTRAR</button>
<?php print("<br><br>"); ?>
<button type="button" value="VOLTAR" onclick="window.location.href='index.php'">VOLTAR</button>

</form>

</div>
</div>

<div class="footer">© copyright caua.ferreira</div>
</body>
</html>
