<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

// Proteção de rota
permitirApenas(['Administrador', 'Gestor']);
verificarLogado();

// Buscar estatísticas reais
$totalNoticias = $db->query("SELECT COUNT(*) FROM Noticia")->fetchColumn();
$totalCategorias = $db->query("SELECT COUNT(*) FROM Categoria")->fetchColumn();
$totalComentarios = $db->query("SELECT COUNT(*) FROM Comentario")->fetchColumn();
$totalUsers = $db->query("SELECT COUNT(*) FROM Usuario")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Sistema Ngalaxe</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        :root {
            --side-bg: #0f172a;
            --side-hover: #1e293b;
            --accent-dashboard: #3b82f6;
            --card-white: #ffffff;
        }

        body { display: flex; min-height: 100vh; background-color: #f1f5f9; margin: 0; }

        /* SIDEBAR MODERNA */
        .sidebar {
            width: 280px;
            background: var(--side-bg);
            color: white;
            display: flex;
            flex-direction: column;
            padding: 2rem 1.5rem;
            position: fixed;
            height: 100vh;
            box-shadow: 10px 0 30px rgba(0,0,0,0.1);
        }

        .sidebar h2 { 
            font-size: 1.2rem; 
            font-weight: 800; 
            margin-bottom: 2.5rem; 
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar ul { list-style: none; padding: 0; flex-grow: 1; }
        
        .sidebar li { margin-bottom: 0.8rem; }

        .sidebar a {
            color: #94a3b8;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.8rem 1rem;
            border-radius: 12px;
            font-weight: 600;
            transition: 0.3s;
        }

        .sidebar a:hover, .sidebar a.active {
            background: var(--side-hover);
            color: white;
        }

        .sidebar a.active {
            background: var(--accent-dashboard);
            box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.4);
        }

        /* CONTEÚDO PRINCIPAL */
        .content {
            margin-left: 280px;
            padding: 3rem;
            width: 100%;
        }

        .welcome-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
        }

        .welcome-header h1 { font-size: 2rem; font-weight: 800; color: #1e293b; }

        /* CARDS ESTATÍSTICOS */
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 2rem;
        }

        .card {
            background: var(--card-white);
            padding: 2rem;
            border-radius: 24px;
            border: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            transition: transform 0.3s ease;
        }

        .card:hover { transform: translateY(-10px); }

        .icon-box {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .stat-number { font-size: 2.2rem; font-weight: 800; color: #1e293b; margin: 0; }
        .stat-label { color: #64748b; font-weight: 600; font-size: 0.9rem; }

        /* BOTÕES E AÇÕES */
        .quick-actions {
            margin-top: 4rem;
            background: white;
            padding: 2.5rem;
            border-radius: 24px;
            border: 1px solid #e2e8f0;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--accent-dashboard);
            color: white;
            padding: 1rem 1.8rem;
            border-radius: 14px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.9rem;
            box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.2);
        }

        .btn-action.secondary {
            background: #f1f5f9;
            color: #475569;
            box-shadow: none;
        }

        .btn-action:hover { opacity: 0.9; transform: translateY(-2px); }

        .badge-perfil {
            background: #dcfce7;
            color: #166534;
            padding: 6px 14px;
            border-radius: 100px;
            font-size: 0.75rem;
            font-weight: 800;
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <h2>
            <div style="background: var(--accent-dashboard); width: 30px; height: 30px; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 0.8rem;">N</div>
            Ngalaxe Admin
        </h2>
        <ul>
            <li><a href="dashboard.php" class="active"><i class="bi-house"></i> Dashboard</a></li>
            <li><a href="publish.php"><i class="bi-megaphone"></i> Publicar</a></li>
            <li><a href="manage_news.php"><i class="bi-list-check"></i> Gerir Notícias</a></li>
            <li><a href="categories.php"><i class="bi-archive"></i> Categorias</a></li>
            <li><a href="users.php"><i class="bi-person"></i> Utilizadores</a></li>
        </ul>
        <div style="margin-top: auto; padding-top: 2rem; border-top: 1px solid #1e293b;">
            <a href="../index.php" target="_blank" style="margin-bottom: 0.5rem;"><i class="bi-eye"></i> Ver Site</a>
            <a href="../logout.php" style="color: #f87171;"><i class="bi-box-arrow-left"></i> Sair</a>
        </div>
    </aside>

    <main class="content ani-fade-up">
        <header class="welcome-header">
            <div>
                <h1>Olá, <?php echo explode(' ', $_SESSION['usuario_nome'])[0]; ?>! 👋</h1>
                <p style="color: #64748b; margin-top: 5px;">Aqui está o resumo do teu portal hoje.</p>
            </div>
            <span class="badge-perfil"><?php echo htmlspecialchars($_SESSION['usuario_perfil']); ?></span>
        </header>

        <div class="card-grid">
            <div class="card">
                <div class="icon-box" style="background: #eff6ff; color: #2563eb;"><i class="bi-newspaper"></i></div>
                <div>
                    <p class="stat-number"><?php echo $totalNoticias; ?></p>
                    <p class="stat-label">Notícias Publicadas</p>
                </div>
            </div>
            
            <div class="card">
                <div class="icon-box" style="background: #fff7ed; color: #ea580c;"><i class="bi-chat-left-dots"></i></div>
                <div>
                    <p class="stat-number"><?php echo $totalComentarios; ?></p>
                    <p class="stat-label">Comentários</p>
                </div>
            </div>

            <div class="card">
                <div class="icon-box" style="background: #f5f3ff; color: #7c3aed;"><i class="bi-tags"></i></div>
                <div>
                    <p class="stat-number"><?php echo $totalCategorias; ?></p>
                    <p class="stat-label">Categorias Ativas</p>
                </div>
            </div>

            <div class="card">
                <div class="icon-box" style="background: #f0fdf4; color: #16a34a;"><i class="bi-people"></i></div>
                <div>
                    <p class="stat-number"><?php echo $totalUsers; ?></p>
                    <p class="stat-label">Membros da Equipa</p>
                </div>
            </div>
        </div>
        
        <section class="quick-actions">
            <h3 style="font-weight: 800; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 10px;">
                <i class="bi-lightning-charge" style="color: var(--accent-dashboard);"></i> 
                Ações Rápidas
            </h3>
            <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                <a href="publish.php" class="btn-action">Nova Publicação</a>
                <a href="manage_news.php" class="btn-action secondary">Gerir Conteúdo</a>
                <a href="users.php" class="btn-action secondary">Configurações de Equipa</a>
            </div>
        </section>
    </main>

</body>
</html>