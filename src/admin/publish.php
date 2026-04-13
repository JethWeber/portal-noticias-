<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

// Proteção de rota e sessão
permitirApenas(['Administrador', 'Editor', 'Gestor']);
verificarLogado();

$sucesso = "";
$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo']);
    $conteudo = trim($_POST['conteudo']);
    $id_categoria = (int)$_POST['id_categoria'];
    $data_publicacao = date('Y-m-d H:i:s');
    $id_usuario = $_SESSION['usuario_id'];
    
    $nome_imagem = null;

    // Processamento de Imagem
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === 0) {
        $extensao = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
        $permitidos = ['jpg', 'jpeg', 'png', 'webp'];
        
        if (in_array($extensao, $permitidos)) {
            $nome_imagem = "news_" . time() . '.' . $extensao;
            $destino = "../images/noticias/" . $nome_imagem;
            move_uploaded_file($_FILES['imagem']['tmp_name'], $destino);
        } else {
            $erro = "Formato de imagem inválido (Apenas JPG, PNG ou WEBP).";
        }
    }

    if (empty($erro)) {
        try {
            $stmt = $db->prepare("INSERT INTO Noticia (titulo, conteudo, imagem, data_publicacao, id_categoria, id_usuario) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$titulo, $conteudo, $nome_imagem, $data_publicacao, $id_categoria, $id_usuario]);
            $sucesso = "Notícia publicada com sucesso!";
        } catch (Exception $e) {
            $erro = "Erro na base de dados: " . $e->getMessage();
        }
    }
}

$categorias = $db->query("SELECT * FROM Categoria ORDER BY nome_categoria ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publicar | Admin Ngalaxe</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        :root {
            --side-bg: #0f172a;
            --accent: #2563eb;
            --surface: #ffffff;
            --border: #e2e8f0;
        }

        body { display: flex; background: #f8fafc; margin: 0; }

        /* Sidebar Reutilizada */
        .sidebar { width: 280px; background: var(--side-bg); color: white; display: flex; flex-direction: column; padding: 2rem 1.5rem; position: fixed; height: 100vh; }
        .sidebar h2 { font-size: 1.2rem; margin-bottom: 2.5rem; font-weight: 800; }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar a { color: #94a3b8; text-decoration: none; display: flex; align-items: center; gap: 12px; padding: 0.8rem 1rem; border-radius: 12px; font-weight: 600; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: #1e293b; color: white; }
        .sidebar a.active { background: var(--accent); color: white; box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3); }

        /* Área de Conteúdo */
        .content { margin-left: 280px; padding: 3rem; width: 100%; max-width: 1000px; }

        .editor-container {
            background: var(--surface);
            padding: 3rem;
            border-radius: 32px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            border: 1px solid var(--border);
        }

        .form-group { margin-bottom: 2rem; }
        .form-group label { display: block; font-weight: 800; font-size: 0.8rem; color: #64748b; text-transform: uppercase; margin-bottom: 10px; letter-spacing: 0.5px; }

        /* Estilo dos Inputs */
        .input-title {
            width: 100%;
            border: none;
            border-bottom: 2px solid #f1f5f9;
            font-size: 2.5rem;
            font-weight: 800;
            padding: 10px 0;
            color: #1e293b;
            outline: none;
            transition: 0.3s;
        }
        .input-title:focus { border-color: var(--accent); }
        .input-title::placeholder { color: #cbd5e1; }

        .custom-select {
            width: 100%;
            padding: 12px 16px;
            border-radius: 12px;
            border: 2px solid #f1f5f9;
            background: #f8fafc;
            font-size: 1rem;
            font-weight: 600;
            color: #475569;
            appearance: none;
        }

        .textarea-content {
            width: 100%;
            min-height: 400px;
            border: 1px solid #f1f5f9;
            border-radius: 16px;
            padding: 20px;
            font-size: 1.1rem;
            line-height: 1.6;
            font-family: inherit;
            resize: vertical;
            background: #fdfdfd;
        }

        /* Upload de Imagem Moderno */
        .file-upload {
            border: 2px dashed #cbd5e1;
            padding: 2rem;
            border-radius: 20px;
            text-align: center;
            cursor: pointer;
            transition: 0.3s;
            background: #f8fafc;
        }
        .file-upload:hover { border-color: var(--accent); background: #eff6ff; }

        .btn-publish {
            background: var(--accent);
            color: white;
            padding: 1.2rem 3rem;
            border-radius: 100px;
            border: none;
            font-size: 1rem;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.2);
            transition: 0.3s;
        }
        .btn-publish:hover { transform: translateY(-3px); box-shadow: 0 15px 25px rgba(37, 99, 235, 0.3); }

        .alert { padding: 1rem 1.5rem; border-radius: 16px; margin-bottom: 2rem; font-weight: 700; }
        .alert-success { background: #dcfce7; color: #166534; }
        .alert-error { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>

    <aside class="sidebar">
        <h2>Ngalaxe Admin</h2>
        <ul>
            <li><a href="dashboard.php"><i class="bi-house"></i> Dashboard</a></li>
            <li><a href="publish.php" class="active"><i class="bi-megaphone"></i> Publicar</a></li>
            <li><a href="manage_news.php"><i class="bi-list-check"></i> Gerir Notícias</a></li>
            <li><a href="categories.php"><i class="bi-archive"></i> Categorias</a></li>
        </ul>
        <div style="margin-top: auto;">
            <a href="../logout.php" style="color: #f87171;"><i class="bi-box-arrow-left"></i> Sair</a>
        </div>
    </aside>

    <main class="content ani-fade-up">
        <?php if($sucesso): ?>
            <div class="alert alert-success">✅ <?php echo $sucesso; ?></div>
        <?php endif; ?>
        <?php if($erro): ?>
            <div class="alert alert-error">⚠️ <?php echo $erro; ?></div>
        <?php endif; ?>

        <form action="publish.php" method="POST" enctype="multipart/form-data">
            <div class="editor-container">
                <div class="form-group">
                    <input type="text" name="titulo" class="input-title" placeholder="Título da Notícia..." required autofocus>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                    <div class="form-group">
                        <label>Categoria</label>
                        <select name="id_categoria" class="custom-select" required>
                            <option value="">Escolha um tema...</option>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?php echo $cat['id_categoria']; ?>">
                                    <?php echo $cat['nome_categoria']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Capa da Notícia</label>
                        <label for="img-input" class="file-upload">
                            <i class="bi-image" style="font-size: 1.5rem; display: block;"></i>
                            <span style="font-size: 0.8rem; font-weight: 700; color: #64748b;">Clique para carregar foto</span>
                            <input type="file" id="img-input" name="imagem" accept="image/*" style="display: none;">
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label>Conteúdo da Publicação</label>
                    <textarea name="conteudo" class="textarea-content" placeholder="Comece a escrever a sua notícia aqui..." required></textarea>
                </div>

                <div style="text-align: right;">
                    <button type="submit" class="btn-publish">Publicar no Portal</button>
                </div>
            </div>
        </form>
    </main>

    <script>
        // Pequeno script para mostrar o nome do arquivo selecionado
        document.getElementById('img-input').onchange = function() {
            const span = this.parentElement.querySelector('span');
            span.innerText = "Imagem selecionada: " + this.files[0].name;
            span.style.color = "#2563eb";
        };
    </script>
</body>
</html>