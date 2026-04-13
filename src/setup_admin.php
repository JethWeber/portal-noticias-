<?php
require_once 'includes/db.php';

$nome = "Administrador Ngalaxe";
$email = "admin@ngalaxe.com";
$senha = "123456"; // Altere depois!
$perfil = "Gestor";

// Encripta a senha por segurança
$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

try {
    $stmt = $db->prepare("INSERT OR IGNORE INTO Usuario (nome, email, senha, perfil) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nome, $email, $senhaHash, $perfil]);
    echo "✅ Utilizador Administrador criado com sucesso!<br>";
    echo "Email: $email <br> Senha: $senha";
    echo "<br><br><b style='color:red;'>IMPORTANTE: Apague este ficheiro após o uso!</b>";
} catch (Exception $e) {
    echo "Erro: " . $e->getMessage();
}
?>