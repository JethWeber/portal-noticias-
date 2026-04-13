<?php
require_once 'includes/db.php';

try {
    // Cria as tabelas se não existirem (baseado no modelo do TCC)
    $db->exec("CREATE TABLE IF NOT EXISTS Usuario (
        id_usuario INTEGER PRIMARY KEY AUTOINCREMENT,
        nome TEXT NOT NULL,
        email TEXT UNIQUE NOT NULL,
        senha TEXT NOT NULL,
        perfil TEXT NOT NULL
    )");
    
    $db->exec("CREATE TABLE IF NOT EXISTS Categoria (
        id_categoria INTEGER PRIMARY KEY AUTOINCREMENT,
        nome_categoria TEXT NOT NULL
    )");
    
    // Adicione a coluna 'imagem' na tabela Noticia
    $db->exec("CREATE TABLE IF NOT EXISTS Noticia (
        id_noticia INTEGER PRIMARY KEY AUTOINCREMENT,
        titulo TEXT NOT NULL,
        conteudo TEXT NOT NULL,
        imagem TEXT, -- Nova coluna para o nome do arquivo da foto
        data_publicacao DATE NOT NULL,
        id_categoria INTEGER,
        id_usuario INTEGER,
        FOREIGN KEY (id_categoria) REFERENCES Categoria(id_categoria),
        FOREIGN KEY (id_usuario) REFERENCES Usuario(id_usuario)
    )");
    
    $db->exec("CREATE TABLE IF NOT EXISTS Comentario (
        id_comentario INTEGER PRIMARY KEY AUTOINCREMENT,
        conteudo TEXT NOT NULL,
        data_comentario DATE NOT NULL,
        id_usuario INTEGER,
        id_noticia INTEGER,
        FOREIGN KEY (id_usuario) REFERENCES Usuario(id_usuario),
        FOREIGN KEY (id_noticia) REFERENCES Noticia(id_noticia)
    )");

    // 2. Inserir Categorias APENAS se a tabela estiver vazia
    $check = $db->query("SELECT COUNT(*) FROM Categoria")->fetchColumn();
    if ($check == 0) {
        $categories = ['Eventos', 'Comunicados', 'Resultados', 'Atividades'];
        $stmt = $db->prepare("INSERT INTO Categoria (nome_categoria) VALUES (?)");
        foreach ($categories as $cat) {
            $stmt->execute([$cat]);
        }
        echo "✅ Categorias base instaladas!";
    } else {
        echo "⚠️ As categorias já existem, nada foi inserido.";
    }

} catch (Exception $e) {
    echo "Erro: " . $e->getMessage();
}
?>