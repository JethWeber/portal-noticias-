<?php 
// session_start() já está no config.php
?>
<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ngalaxe | Portal de Notícias</title>
    
    <link rel="stylesheet" href="css/style.css">
    
    <style>
        /* 1. CARREGAMENTO LOCAL DOS ÍCONES (Bootstrap Icons) */
        @font-face {
            font-family: "bootstrap-icons";
            src: url("fonts/bootstrap-icons.woff2") format("woff2"),
                 url("fonts/bootstrap-icons.woff") format("woff");
        }

        .bi::before, [class^="bi-"]::before, [class*=" bi-"]::before {
            display: inline-block;
            font-family: "bootstrap-icons" !important;
            font-style: normal;
            font-weight: normal !important;
            font-variant: normal;
            text-transform: none;
            line-height: 1;
            vertical-align: -.125em;
            -webkit-font-smoothing: antialiased;
        }

        /* 2. CONFIGURAÇÕES DE DESIGN (FONTES NATIVAS) */
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --bg: #f8fafc;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --glass-bg: rgba(255, 255, 255, 0.9);
        }

        * { box-sizing: border-box; transition: all 0.2s ease-in-out; }
        
        body { 
            /* Fontes nativas do sistema (Premium e Offline) */
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; 
            margin: 0; 
            background-color: var(--bg); 
            color: var(--text-main);
            line-height: 1.6;
        }

        /* Navbar Glassmorphism Local */
        .navbar {
            background: var(--glass-bg);
            border-bottom: 1px solid #e2e8f0;
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 2000;
        }

        .nav-container {
            max-width: 1300px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            letter-spacing: -0.5px;
        }

        .nav-links { display: flex; align-items: center; gap: 2.5rem; list-style: none; margin: 0; }
        .nav-item { text-decoration: none; color: var(--text-main); font-weight: 600; font-size: 0.95rem; }
        .nav-item:hover { color: var(--primary); }

        .btn-action {
            background: var(--text-main);
            color: white !important;
            padding: 0.6rem 1.4rem;
            border-radius: 10px;
            font-weight: 700;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .user-pill {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            padding: 6px 6px 6px 14px;
            border-radius: 100px;
            border: 1px solid #e2e8f0;
        }

        /* ANIMAÇÕES PURAS CSS */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .ani-fade-up { animation: fadeInUp 0.6s ease-out forwards; }

        /* Ícones Manuais (Exemplos usados no Menu) */
        .bi-power::before { content: "\f4ff"; }
        .bi-mortarboard::before { content: "\f494"; }
    </style>
</head>
<body>
<nav class="navbar">
    <div class="nav-container">
        <a href="index.php" class="logo">
            <div style="background: var(--primary); width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white;">N</div>
            NGALAXE
        </a>
        
        <div class="nav-links">
            <a href="index.php" class="nav-item">Explorar</a>
            
            <?php if (isset($_SESSION['usuario_id'])): ?>
                <?php if ($_SESSION['usuario_perfil'] !== 'Aluno'): ?>
                    <a href="admin/dashboard.php" class="btn-action">Painel Admin</a>
                <?php endif; ?>
                
                <div class="user-pill">
                    <span style="font-weight: 700; font-size: 0.85rem;"><?php echo htmlspecialchars($_SESSION['usuario_nome']); ?></span>
                    <a href="logout.php" style="background: #fee2e2; color: #ef4444; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                        <i class="bi-power"></i>
                    </a>
                </div>
            <?php else: ?>
                <a href="login.php" class="nav-item">Entrar</a>
                <a href="register.php" class="btn-action">Criar Conta</a>
            <?php endif; ?>
        </div>
    </div>
</nav>