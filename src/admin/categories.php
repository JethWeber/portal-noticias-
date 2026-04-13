<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

// Proteção de rota
permitirApenas(['Administrador', 'Editor', 'Gestor']);
verificarLogado();

$sucesso = "";
$erro = "";

// 1. Lógica para ADICIONAR categoria
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nova_categoria'])) {
    $nome = trim($_POST['nome_categoria']);
    if (!empty($nome)) {
        $stmt = $db->prepare("INSERT INTO Categoria (nome_categoria) VALUES (?)");
        $stmt->execute([$nome]);
        $sucesso = "Categoria '$nome' adicionada com sucesso!";
    }
}

// 2. Lógica para APAGAR categoria
if (isset($_GET['del'])) {
    $id_del = (int)$_GET['del'];
    $check = $db->prepare("SELECT COUNT(*) FROM Noticia WHERE id_categoria = ?");
    $check->execute([$id_del]);
    
    if ($check->fetchColumn() == 0) {
        $db->prepare("DELETE FROM Categoria WHERE id_categoria = ?")->execute([$id_del]);
        header("Location: categories.php?msg=sucesso");
        exit;
    } else {
        $erro = "Impossível eliminar: Existem notícias vinculadas a esta categoria!";
    }
}

$categorias = $db->query("SELECT * FROM Categoria ORDER BY nome_categoria ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerir Categorias | Admin Ngalaxe</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        :root {
            --side-bg: #0f172a;
            --accent: #2563eb;
            --danger: #ef4444;
            --surface: #ffffff;
        }

        body { display: flex; background: #f1f5f9; margin: 0; font-family: inherit; }

        /* REUTILIZANDO A SIDEBAR DO DASHBOARD */
        .sidebar {
            width: 280px; background: var(--side-bg); color: white;
            display: flex; flex-direction: column; padding: 2rem 1.5rem;
            position: fixed; height: 100vh;
        }
        .sidebar h2 { font-size: 1.2rem; margin-bottom: 2.5rem; font-weight: 800; }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar a {
            color: #94a3b8; text-decoration: none; display: flex; align-items: center;
            gap: 12px; padding: 0.8rem 1rem; border-radius: 12px; font-weight: 600; transition: 0.3s;
        }
        .sidebar a:hover, .sidebar a.active { background: #1e293b; color: white; }
        .sidebar a.active { background: var(--accent); box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3); }

        /* CONTEÚDO */
        .content { margin-left: 280px; padding: 3rem; width: 100%; }

        .page-header { margin-bottom: 2rem; }
        .page-header h1 { font-size: 2rem; font-weight: 800; color: #1e293b; margin: 0; }

        /* FORMULÁRIO ESTILIZADO */
        .add-card {
            background: var(--surface);
            padding: 2rem;
            border-radius: 24px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            margin-bottom: 3rem;
            display: flex;
            align-items: flex-end;
            gap: 1.5rem;
            border: 1px solid #e2e8f0;
        }
        .input-group { flex-grow: 1; }
        .input-group label { display: block; font-weight: 700; font-size: 0.8rem; color: #64748b; margin-bottom: 8px; text-transform: uppercase; }
        .input-group input {
            width: 100%; padding: 12px 18px; border-radius: 12px;
            border: 2px solid #f1f5f9; background: #f8fafc; font-size: 1rem;
        }
        .btn-add {
            background: var(--accent); color: white; border: none; padding: 12px 25px;
            border-radius: 12px; font-weight: 700; cursor: pointer; transition: 0.3s;
            display: flex; align-items: center; gap: 8px;
        }
        .btn-add:hover { transform: translateY(-2px); opacity: 0.9; }

        /* TABELA MODERNA */
        .table-container {
            background: var(--surface); border-radius: 24px; overflow: hidden;
            border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { background: #f8fafc; padding: 1.2rem; font-size: 0.8rem; font-weight: 800; color: #64748b; text-transform: uppercase; border-bottom: 1px solid #e2e8f0; }
        td { padding: 1.2rem; border-bottom: 1px solid #f1f5f9; color: #1e293b; font-weight: 500; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #fcfdfe; }

        .btn-del {
            color: var(--danger); text-decoration: none; font-weight: 700;
            font-size: 0.85rem; padding: 8px 15px; border-radius: 8px; transition: 0.3s;
        }
        .btn-del:hover { background: #fef2f2; }

        /* ALERTAS */
        .alert { padding: 1rem 1.5rem; border-radius: 12px; margin-bottom: 2rem; font-weight: 600; font-size: 0.9rem; animation: slideDown 0.4s ease; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        @keyframes slideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    <aside class="sidebar">
        <h2>Ngalaxe Admin</h2>
        <ul>
            <li><a href="dashboard.php"><i class="bi-house"></i> Dashboard</a></li>
            <li><a href="publish.php"><i class="bi-megaphone"></i> Publicar</a></li>
            <li><a href="manage_news.php"><i class="bi-list-check"></i> Gerir Notícias</a></li>
            <li><a href="categories.php" class="active"><i class="bi-archive"></i> Categorias</a></li>
            <li><a href="users.php"><i class="bi-person"></i> Utilizadores</a></li>
        </ul>
        <div style="margin-top: auto;">
            <a href="../logout.php" style="color: #f87171;"><i class="bi-box-arrow-left"></i> Sair</a>
        </div>
    </aside>

    <main class="content ani-fade-up">
        <div class="page-header">
            <h1>Gestão de Categorias</h1>
            <p style="color: #64748b;">Organiza os temas das notícias do teu portal.</p>
        </div>
        
        <?php if($sucesso): ?>
            <div class="alert alert-success">✅ <?php echo $sucesso; ?></div>
        <?php endif; ?>

        <?php if($erro): ?>
            <div class="alert alert-error">⚠️ <?php echo $erro; ?></div>
        <?php endif; ?>

        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'sucesso'): ?>
            <div class="alert alert-success">✅ Categoria eliminada com sucesso!</div>
        <?php endif; ?>

        <section class="add-card">
            <form action="categories.php" method="POST" style="display: contents;">
                <div class="input-group">
                    <label for="nome_cat">Nome da Nova Categoria</label>
                    <input type="text" id="nome_cat" name="nome_categoria" placeholder="Ex: Desporto, Cultura, Eventos..." required>
                </div>
                <button type="submit" name="nova_categoria" class="btn-add">
                    <i class="bi-plus-circle"></i> Adicionar Categoria
                </button>
            </form>
        </section>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th style="width: 80px;">ID</th>
                        <th>Nome da Categoria</th>
                        <th style="text-align: right;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($categorias as $cat): ?>
                    <tr>
                        <td style="color: #94a3b8; font-family: monospace;">#<?php echo $cat['id_categoria']; ?></td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 8px; height: 8px; border-radius: 50%; background: var(--accent);"></div>
                                <?php echo htmlspecialchars($cat['nome_categoria']); ?>
                            </div>
                        </td>
                        <td style="text-align: right;">
                            <a href="categories.php?del=<?php echo $cat['id_categoria']; ?>" 
                               class="btn-del" 
                               onclick="return confirm('Tens a certeza que desejas eliminar esta categoria?')">
                                <i class="bi-trash"></i> Eliminar
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>