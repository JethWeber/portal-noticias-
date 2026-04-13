<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

// Segurança Máxima
permitirApenas(['Administrador', 'Gestor']);
verificarLogado();

$sucesso = "";
$erro = "";

// 1. LÓGICA PARA CRIAR NOVO UTILIZADOR
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_salvar'])) {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];
    $perfil = $_POST['perfil'];

    if (!empty($nome) && !empty($email) && !empty($senha)) {
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

        try {
            $sql = "INSERT INTO Usuario (nome, email, senha, perfil) VALUES (?, ?, ?, ?)";
            $stmt = $db->prepare($sql);
            $stmt->execute([$nome, $email, $senha_hash, $perfil]);
            $sucesso = "Utilizador <b>$nome</b> registado com sucesso!";
        } catch (Exception $e) {
            $erro = "Conflito: Este e-mail já está associado a outra conta.";
        }
    } else {
        $erro = "Por favor, preencha todos os campos obrigatórios.";
    }
}

// 2. BUSCAR UTILIZADORES
$usuarios = $db->query("SELECT id_usuario, nome, email, perfil FROM Usuario ORDER BY perfil ASC, nome ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Equipa & Utilizadores | Admin Ngalaxe</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        :root {
            --side-bg: #0f172a;
            --accent: #2563eb;
            --surface: #ffffff;
            --admin-color: #7c3aed;
            --editor-color: #0ea5e9;
            --aluno-color: #64748b;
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
        .content { margin-left: 280px; padding: 3rem; width: 100%; }

        .page-header { margin-bottom: 2.5rem; }
        .page-header h1 { font-size: 2rem; font-weight: 800; color: #1e293b; margin: 0; }

        /* Card de Cadastro */
        .glass-card {
            background: var(--surface);
            padding: 2.5rem;
            border-radius: 24px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
            margin-bottom: 3rem;
        }

        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; }
        
        .input-box label { display: block; font-weight: 700; font-size: 0.75rem; color: #64748b; text-transform: uppercase; margin-bottom: 8px; }
        
        .input-box input, .input-box select {
            width: 100%; padding: 12px 16px; border-radius: 12px;
            border: 2px solid #f1f5f9; background: #f8fafc; font-size: 0.95rem; outline: none; transition: 0.3s;
        }
        .input-box input:focus { border-color: var(--accent); background: white; }

        /* Tabela de Utilizadores */
        .user-table {
            width: 100%; border-collapse: separate; border-spacing: 0 10px; margin-top: 1rem;
        }
        .user-table th { padding: 1rem; color: #94a3b8; font-size: 0.75rem; text-transform: uppercase; font-weight: 800; text-align: left; }
        .user-row { background: white; transition: 0.3s; }
        .user-row td { padding: 1.2rem; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; }
        .user-row td:first-child { border-left: 1px solid #f1f5f9; border-radius: 16px 0 0 16px; }
        .user-row td:last-child { border-right: 1px solid #f1f5f9; border-radius: 0 16px 16px 0; }
        .user-row:hover { transform: scale(1.01); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); }

        /* Badges de Perfil */
        .badge { padding: 5px 12px; border-radius: 8px; font-size: 0.75rem; font-weight: 800; display: inline-block; }
        .badge-admin { background: #f5f3ff; color: var(--admin-color); }
        .badge-editor { background: #f0f9ff; color: var(--editor-color); }
        .badge-aluno { background: #f8fafc; color: var(--aluno-color); }

        .avatar {
            width: 40px; height: 40px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 0.9rem;
        }

        .alert { padding: 1rem 1.5rem; border-radius: 14px; margin-bottom: 2rem; font-weight: 700; font-size: 0.9rem; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    </style>
</head>
<body>

    <aside class="sidebar">
        <h2>Ngalaxe Admin</h2>
        <ul>
            <li><a href="dashboard.php"><i class="bi-house"></i> Dashboard</a></li>
            <li><a href="publish.php"><i class="bi-megaphone"></i> Publicar</a></li>
            <li><a href="manage_news.php"><i class="bi-list-check"></i> Gerir Notícias</a></li>
            <li><a href="categories.php"><i class="bi-archive"></i> Categorias</a></li>
            <li><a href="users.php" class="active"><i class="bi-person"></i> Utilizadores</a></li>
        </ul>
        <div style="margin-top: auto;">
            <a href="../logout.php" style="color: #f87171;"><i class="bi-box-arrow-left"></i> Sair</a>
        </div>
    </aside>

    <main class="content ani-fade-up">
        <div class="page-header">
            <h1>Equipa & Acessos</h1>
            <p style="color: #64748b;">Gere os membros da equipa e as permissões de acesso ao sistema.</p>
        </div>

        <?php if($sucesso): ?>
            <div class="alert alert-success">✅ <?php echo $sucesso; ?></div>
        <?php endif; ?>
        <?php if($erro): ?>
            <div class="alert alert-error">❌ <?php echo $erro; ?></div>
        <?php endif; ?>

        <section class="glass-card">
            <h3 style="margin-bottom: 1.5rem; color: #1e293b; display: flex; align-items: center; gap: 10px;">
                <i class="bi-person-plus-fill" style="color: var(--accent);"></i> Registar Novo Membro
            </h3>
            <form action="users.php" method="POST">
                <div class="form-grid">
                    <div class="input-box">
                        <label>Nome Completo</label>
                        <input type="text" name="nome" placeholder="Ex: João Manuel" required>
                    </div>
                    <div class="input-box">
                        <label>E-mail de Acesso</label>
                        <input type="email" name="email" placeholder="nome@ngalaxe.com" required>
                    </div>
                    <div class="input-box">
                        <label>Palavra-passe</label>
                        <input type="password" name="senha" placeholder="••••••••" required>
                    </div>
                    <div class="input-box">
                        <label>Perfil de Permissão</label>
                        <select name="perfil">
                            <option value="Administrador">Administrador (Total)</option>
                            <option value="Editor">Editor (Notícias)</option>
                            <option value="Aluno">Aluno (Padrão)</option>
                        </select>
                    </div>
                </div>
                <div style="margin-top: 2rem;">
                    <button type="submit" name="btn_salvar" class="btn-action" style="padding: 1rem 2.5rem; border: none; cursor: pointer;">
                        Criar Conta de Acesso
                    </button>
                </div>
            </form>
        </section>

        <h3 style="color: #1e293b; margin-bottom: 1rem;">Membros Ativos</h3>
        <table class="user-table">
            <thead>
                <tr>
                    <th>Utilizador</th>
                    <th>E-mail Institucional</th>
                    <th>Nível de Acesso</th>
                    <th style="text-align: right;">ID</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($usuarios as $u): 
                    // Lógica para cor do avatar baseada no perfil
                    $cor_bg = ($u['perfil'] == 'Administrador') ? '#f5f3ff' : (($u['perfil'] == 'Editor') ? '#f0f9ff' : '#f8fafc');
                    $cor_txt = ($u['perfil'] == 'Administrador') ? '#7c3aed' : (($u['perfil'] == 'Editor') ? '#0ea5e9' : '#64748b');
                    $badge_class = 'badge-' . strtolower($u['perfil']);
                ?>
                <tr class="user-row">
                    <td>
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div class="avatar" style="background: <?php echo $cor_bg; ?>; color: <?php echo $cor_txt; ?>;">
                                <?php echo strtoupper(substr($u['nome'], 0, 1)); ?>
                            </div>
                            <span style="font-weight: 700; color: #1e293b;"><?php echo htmlspecialchars($u['nome']); ?></span>
                        </div>
                    </td>
                    <td style="color: #64748b; font-weight: 500;"><?php echo htmlspecialchars($u['email']); ?></td>
                    <td>
                        <span class="badge <?php echo $badge_class; ?>">
                            <?php echo $u['perfil']; ?>
                        </span>
                    </td>
                    <td style="text-align: right; color: #cbd5e1; font-family: monospace;">#<?php echo $u['id_usuario']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>