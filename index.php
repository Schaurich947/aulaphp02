<?php
//Constantes, Variáveis e condições
define("NOMELOJA", "Loja Dezessete");
$nomeProduto = "Monitor Gamer";
$nomeProdutoPlural = "Monitores Gamers";
$quantidadeProduto = 2;
$valorProduto = 1500.00;
$valorCompra = $quantidadeProduto * $valorProduto;
$usuario_cadastrado = "admin";
$senha_correta = 1234;
$tentativa_usuario = "teste01";
$tentativa_senha = "teste1234";
$nomeProdutoExibido = "";
$acesso_concedido = true;
//Condições
if ($quantidadeProduto <= 1) {
    $nomeProdutoExibido = $nomeProduto;
} else {
    $nomeProdutoExibido = $nomeProdutoPlural;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
    <?php
    //Tela (front)
    echo "<h1> Bem vindo à " . NOMELOJA . "!</h1>";
    echo "<p><h4>Sua compra de $quantidadeProduto $nomeProdutoExibido totalizou R$ " . number_format($valorCompra, 2, ',', '.') . "</h4></p>";
    echo "<p>Para acessar o sistema da " . NOMELOJA . " preencha os campos abaixo:</p>";
    ?>
    <form action="" method="post">
        <input id="usuarioLogin" type="text" placeholder="Digite seu usuário" required>
        <input id="usuarioSenha" type="password" placeholder="Digite sua senha" required>
        <button id="acessarSistema" onclick="validarLogin()">Acessar o Sistema</button>
    </form>
</body>
<script>
    function validarLogin() {
        const campoUsuario = document.getElementById('usuarioLogin').value;
        const campoSenha = document.getElementById('usuarioSenha').value;

        if (campoSenha.length < 4) {
            alert("A senha informada deve ter no mínimo 4 caracteres.");
            document.getElementById('campoUsuario' && 'campoSenha').value = "";
        } else if (campoUsuario === $usuario_cadastrado && campoSenha === $senha_correta) {
            sessionStorage.setItem("usuarioLogado", "sim");
            alert("Acesso permitido! Bem-vindo ao sistema.");

        } else {
            alert("Usuário ou senha incorretos. Tente novamente.");
            document.getElementById('usuarioSenha').value = "";
        }
    }
</script>

</html>