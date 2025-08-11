<?php
session_start();

// Suponha que você tenha no banco: enigma_id = 1, senha = 'segredo123'

// Para simplificar, aqui hardcoded
$senha_correta = 'segredo123';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $senha_usuario = $_POST['senha'] ?? '';

    if ($senha_usuario === $senha_correta) {
        $_SESSION['enigma1_passou'] = true;
        echo "Senha correta! <a href='enigma2.php'>Próximo enigma</a>";
    } else {
        echo "Senha incorreta. Tente novamente.";
    }
}
?>

<h1>Enigma 1</h1>
<p>Qual é a palavra que... [texto do enigma]</p>

<form method="post" action="">
    <input type="password" name="senha" placeholder="Digite a senha">
    <input type="submit" value="Enviar">
</form>
