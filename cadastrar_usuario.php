<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastro</title>
<link rel="stylesheet" href="style.css">
</head>
<body>



<div class="container">
<div class="card">

<h1>Cadastro</h1>

<form action="salvar_usuario.php" method="POST">

<input type="text" name="nome_usuario" placeholder="Nome">

<input type="password" name="senha_usuario" placeholder="Senha">

<input type="text" name="cpf" placeholder="CPF" maxlength="14" oninput="mascaraCPF(this)">

<input type="text" name="telefone" placeholder="Telefone" maxlength="15" oninput="mascaraTelefone(this)">

<input type="text" name="area_de_producao" placeholder="Área de produção">

<button type="submit" name="enviar">CADASTRAR-SE</button>
<?php print("<br><br>"); ?>
<button type="button" value="VOLTAR" onclick="window.location.href='index.php'">VOLTAR</button>

</form>

</div>
</div>

<script>
function mascaraCPF(cpf){
    let valor = cpf.value;
    valor = valor.replace(/\D/g, "");
    valor = valor.replace(/(\d{3})(\d)/, "$1.$2");
    valor = valor.replace(/(\d{3})(\d)/, "$1.$2");
    valor = valor.replace(/(\d{3})(\d{1,2})$/, "$1-$2");
    cpf.value = valor;
}

function mascaraTelefone(telefone){
    let valor = telefone.value;
    valor = valor.replace(/\D/g, "");
    valor = valor.replace(/^(\d{2})(\d)/g, "($1) $2");
    valor = valor.replace(/(\d{5})(\d)/, "$1-$2");
    telefone.value = valor;
}
</script>


<div class="footer">© copyright caua.ferreira</div>
</body>
</html>
