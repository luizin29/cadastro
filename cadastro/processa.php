<?php

$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';
$confirmar = $_POST['confirmar'] ?? '';

if ($senha != $confirmar) {
    echo "
    <link rel='stylesheet' href='style.css'>
    <div class='container'>
        <h2 style='color:#ff4d4d;'>❌ Erro</h2>
        <p>As senhas não coincidem!</p>
        <a href='index.html' class='btn'>Voltar</a>
    </div>
    ";
    exit;
}

$senhaSegura = password_hash($senha, PASSWORD_DEFAULT);

echo "
<!DOCTYPE html>
<html lang='pt-br'>
<head>
    <meta charset='UTF-8'>
    <title>Sucesso</title>
    <link rel='stylesheet' href='style.css'>
</head>
<body>

<div class='container'>
    <h2>✅ Cadastro realizado!</h2>
    <p><strong>Nome:</strong> $nome</p>
    <p><strong>Email:</strong> $email</p>

    <a href='index.html' class='btn'>Voltar</a>
</div>

</body>
</html>
";
?>