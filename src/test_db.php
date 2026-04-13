<?php
// Inclui as configurações e a conexão com o banco
require_once 'includes/config.php';
require_once 'includes/db.php';

echo "<h1>Teste de Sistema - " . SITE_NAME . "</h1>";

try {
    // Tenta selecionar as categorias que foram inseridas no db.php
    $query = $db->query("SELECT * FROM Categoria");
    $categorias = $query->fetchAll(PDO::FETCH_ASSOC);

    if ($categorias) {
        echo "<p style='color: green;'>✅ Conexão com SQLite realizada com sucesso!</p>";
        echo "<h3>Categorias encontradas:</h3><ul>";
        foreach ($categorias as $cat) {
            echo "<li>" . htmlspecialchars($cat['nome_categoria']) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p style='color: orange;'>⚠️ Conectado, mas nenhuma categoria foi encontrada.</p>";
    }

} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erro ao testar banco de dados: " . $e->getMessage() . "</p>";
}

echo "<hr><p>Fuso Horário Atual: " . date('d/m/Y H:i:s') . "</p>";
?>