<?php
require_once 'includes/db.php';

echo "<h2>🔧 Atualização do Banco de Dados - Colégio Ngalaxe</h2>";

try {
    // 1. Adicionar a coluna 'imagem' na tabela Noticia
    // Usamos um bloco try/catch interno para não parar o script se a coluna já existir
    try {
        $db->exec("ALTER TABLE Noticia ADD COLUMN imagem TEXT");
        echo "✅ Coluna 'imagem' adicionada à tabela Noticia.<br>";
    } catch (Exception $e) {
        echo "ℹ️ A coluna 'imagem' já existe ou não pôde ser adicionada: " . $e->getMessage() . "<br>";
    }

    // 2. Limpar a tabela Categoria (Eliminar os 200 registos)
    // DELETE FROM remove os dados, e o comando seguinte reseta o contador de IDs
    $db->exec("DELETE FROM Categoria");
    $db->exec("DELETE FROM sqlite_sequence WHERE name='Categoria'"); // Reseta o Auto-incremento
    echo "✅ Tabela Categoria limpa com sucesso (200 registos removidos).<br>";

    // 3. Reinserir as Categorias Oficiais (apenas uma vez)
    $categorias_base = ['Eventos', 'Comunicados', 'Resultados', 'Atividades'];
    $stmt = $db->prepare("INSERT INTO Categoria (nome_categoria) VALUES (?)");
    foreach ($categorias_base as $cat) {
        $stmt->execute([$cat]);
    }
    echo "✅ As 4 categorias oficiais foram reinseridas corretamente.<br>";

    echo "<br><b style='color:green;'>Tudo pronto! Podes apagar este ficheiro e testar o upload de fotos agora.</b>";

} catch (Exception $e) {
    die("<br><b style='color:red;'>Erro fatal:</b> " . $e->getMessage());
}
?>