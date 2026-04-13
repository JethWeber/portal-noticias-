<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

// Proteção de rota
permitirApenas(['Administrador', 'Editor', 'Gestor']);
verificarLogado();

// Buscar todas as notícias com a categoria e imagem (para preview)
$noticias = $db->query("SELECT n.id_noticia, n.titulo, n.data_publicacao, n.imagem, c.nome_categoria 
                        FROM Noticia n 
                        LEFT JOIN Categoria c ON n.id_categoria = c.id_categoria 
                        ORDER BY n.data_publicacao DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerir Notícias | Admin Ngalaxe</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        :root {
            --side-bg: #0f172a;
            --accent: #2563eb;
            --danger: #ef4444;
            --edit: #0ea5e9;
            --surface: #ffffff;
        }

        body { display: flex; background: #f1f5f9; margin: 0; }

        /* Sidebar Mantida para Consistência */
        .sidebar { width: 280px; background: var(--side-bg); color: white; display: flex; flex-direction: column; padding: 2rem 1.5rem; position: fixed; height: 100vh; }
        .sidebar h2 { font-size: 1.2rem; margin-bottom: 2.5rem; font-weight: 800; }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar a { color: #94a3b8; text-decoration: none; display: flex; align-items: center; gap: 12px; padding: 0.8rem 1rem; border-radius: 12px; font-weight: 600; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: #1e293b; color: white; }
        .sidebar a.active { background: var(--accent); color: white; box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3); }

        /* Área de Conteúdo */
        .content { margin-left: 280px; padding: 3rem; width: 100%; }

        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem; }
        .page-header h1 { font-size: 2rem; font-weight: 800; color: #1e293b; margin: 0; }

        /* Tabela Ultra Moderna */
        .table-container {
            background: var(--surface);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            border: 1px solid #e2e8f0;
        }

        table { width: 100%; border-collapse: collapse; text-align: left; }
        
        thead th {
            background: #f8fafc;
            padding: 1.2rem;
            font-size: 0.75rem;
            font-weight: 800;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #e2e8f0;
        }

        tbody td { padding: 1.2rem; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #fcfdfe; }

        /* Imagem de Preview na Tabela */
        .preview-img {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            object-fit: cover;
            background: #f1f5f9;
        }

        /* Badges e Botões */
        .badge-cat {
            background: #eff6ff;
            color: #2563eb;
            padding: 4px 12px;
            border-radius: 100px;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .action-links { display: flex; gap: 10px; }
        
        .btn-table {
            padding: 8px 12px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: 0.2s;
        }

        .btn-edit { background: #f0f9ff; color: var(--edit); }
        .btn-edit:hover { background: var(--edit); color: white; }

        .btn-del { background: #fef2f2; color: var(--danger); }
        .btn-del:hover { background: var(--danger); color: white; }

        /* Mensagens */
        .msg-alert {
            background: #dcfce7;
            color: #166534;
            padding: 1rem 1.5rem;
            border-radius: 16px;
            margin-bottom: 2rem;
            font-weight: 700;
            border-left: 5px solid #22c55e;
            animation: slideIn 0.4s ease;
        }

        @keyframes slideIn { from { transform: translateX(20px); opacity: 0; } }
    </style>
</head>
<body>

    <aside class="sidebar">
        <h2>Ngalaxe Admin</h2>
        <ul>
            <li><a href="dashboard.php"><i class="bi-house"></i> Dashboard</a></li>
            <li><a href="publish.php"><i class="bi-megaphone"></i> Publicar</a></li>
            <li><a href="manage_news.php" class="active"><i class="bi-list-check"></i> Gerir Notícias</a></li>
            <li><a href="categories.php"><i class="bi-archive"></i> Categorias</a></li>
            <li><a href="users.php"><i class="bi-person"></i> Utilizadores</a></li>
        </ul>
        <div style="margin-top: auto;">
            <a href="../logout.php" style="color: #f87171;"><i class="bi-box-arrow-left"></i> Sair</a>
        </div>
    </aside>

    <main class="content ani-fade-up">
        <div class="page-header">
            <div>
                <h1>Gestão de Publicações</h1>
                <p style="color: #64748b;">Tens total de <?php echo count($noticias); ?> notícias no portal.</p>
            </div>
            <a href="publish.php" class="btn-action">+ Nova Notícia</a>
        </div>
        
        <?php if(isset($_GET['msg'])): ?>
            <div class="msg-alert">
                <i class="bi-check-circle"></i> <?php echo htmlspecialchars($_GET['msg']); ?>
            </div>
        <?php endif; ?>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th style="width: 60px;">Capa</th>
                        <th>Título da Notícia</th>
                        <th>Categoria</th>
                        <th>Data</th>
                        <th style="text-align: center;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($noticias as $n): ?>
                    <tr>
                        <td>
                            <?php if($n['imagem']): ?>
                                <img src="../images/noticias/<?php echo $n['imagem']; ?>" class="preview-img">
                            <?php else: ?>
                                <div class="preview-img" style="display:flex; align-items:center; justify-content:center; background:#f1f5f9; color:#cbd5e1;">
                                    <i class="bi-image"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="font-weight: 700; color: #1e293b;"><?php echo htmlspecialchars($n['titulo']); ?></div>
                            <div style="font-size: 0.75rem; color: #94a3b8; margin-top: 4px;">ID: #<?php echo $n['id_noticia']; ?></div>
                        </td>
                        <td>
                            <span class="badge-cat"><?php echo htmlspecialchars($n['nome_categoria'] ?? 'Sem Categoria'); ?></span>
                        </td>
                        <td style="color: #64748b; font-size: 0.85rem; font-weight: 600;">
                            <i class="bi-calendar3" style="font-size: 0.75rem;"></i>
                            <?php echo date('d M, Y', strtotime($n['data_publicacao'])); ?>
                        </td>
                        <td>
                            <div class="action-links" style="justify-content: center;">
                                <a href="edit.php?id=<?php echo $n['id_noticia']; ?>" class="btn-table btn-edit" title="Editar">
                                    <i class="bi-pencil-square"></i> Editar
                                </a>
                                <a href="delete.php?id=<?php echo $n['id_noticia']; ?>" 
                                   class="btn-table btn-del" 
                                   onclick="return confirm('⚠️ ATENÇÃO: Desejas mesmo apagar esta notícia? Esta ação é irreversível.')">
                                    <i class="bi-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>