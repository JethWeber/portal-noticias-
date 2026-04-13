<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

$erro = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM Usuario WHERE email = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($senha, $usuario['senha'])) {
        $_SESSION['usuario_id'] = $usuario['id_usuario'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario_perfil'] = $usuario['perfil'];
        header("Location: index.php");
        exit;
    } else {
        $erro = "E-mail ou palavra-passe incorretos!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar | Ngalaxe</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        :root {
            --primary: #2563eb;
            --dark: #0f172a;
            --bg-soft: #f8fafc;
        }

        body {
            margin: 0;
            display: flex;
            height: 100vh;
            background: #fff;
            overflow: hidden;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }

        /* Lado Esquerdo - Visual (Invertido em relação ao Register para criar contraste) */
        .login-visual {
            flex: 1.2;
            background: var(--dark);
            background-image: radial-gradient(circle at 20% 30%, rgba(37, 99, 235, 0.4), transparent),
                              linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.8));
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 5rem;
            color: white;
            position: relative;
        }

        .login-visual h1 { font-size: 4rem; font-weight: 800; letter-spacing: -3px; line-height: 0.9; margin-bottom: 2rem; }
        .login-visual p { font-size: 1.1rem; opacity: 0.7; line-height: 1.6; max-width: 450px; }

        /* Lado Direito - Formulário */
        .login-form-container {
            width: 550px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 5rem;
            background: white;
            box-shadow: -20px 0 50px rgba(0,0,0,0.05);
            z-index: 10;
        }

        .form-header { margin-bottom: 3rem; }
        .form-header h2 { font-size: 2.2rem; font-weight: 800; color: var(--dark); letter-spacing: -1px; }

        .input-group { margin-bottom: 1.5rem; position: relative; }
        .input-group label { 
            display: block; 
            font-weight: 700; 
            font-size: 0.75rem; 
            margin-bottom: 10px; 
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .input-group input {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #f1f5f9;
            border-radius: 16px;
            font-size: 1rem;
            font-family: inherit;
            transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background: #f8fafc;
        }

        .input-group input:focus {
            border-color: var(--primary);
            outline: none;
            background: #fff;
            box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.1);
            transform: translateY(-2px);
        }

        .btn-login {
            width: 100%;
            padding: 16px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 16px;
            font-weight: 800;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 1.5rem;
            box-shadow: 0 10px 20px -5px rgba(37, 99, 235, 0.4);
        }

        .btn-login:hover { 
            background: var(--dark); 
            transform: translateY(-3px);
            box-shadow: 0 15px 25px -5px rgba(15, 23, 42, 0.3);
        }

        .alert-error {
            background: #fee2e2;
            color: #ef4444;
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            font-size: 0.9rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid #fecaca;
            animation: shake 0.4s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        @media (max-width: 1000px) {
            .login-visual { display: none; }
            .login-form-container { width: 100%; padding: 2.5rem; }
        }
    </style>
</head>
<body class="ani-fade-up">

    <div class="login-visual">
        <div style="position: absolute; top: 5rem; left: 5rem; display: flex; align-items: center; gap: 12px;">
            <div style="background: var(--primary); width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 1.2rem;">N</div>
            <span style="font-weight: 800; letter-spacing: 1px; font-size: 0.9rem;">NGALAXE PORTAL</span>
        </div>

        <h1>Bem-vindo de volta.</h1>
        <p>Acede à tua conta para publicar notícias, gerir categorias ou simplesmente comentar o que está a acontecer no colégio.</p>
        
        <div style="margin-top: 3rem; display: flex; gap: 20px; opacity: 0.5;">
            <div style="height: 2px; width: 40px; background: white;"></div>
            <div style="height: 2px; width: 40px; background: white;"></div>
            <div style="height: 2px; width: 40px; background: white; opacity: 0.3;"></div>
        </div>
    </div>

    <div class="login-form-container">
        <div class="form-header">
            <h2>Iniciar Sessão</h2>
            <p style="color: #64748b; margin-top: 10px;">Ainda não tens conta? <a href="register.php" style="color: var(--primary); text-decoration: none; font-weight: 700;">Cria uma aqui</a></p>
        </div>

        <?php if ($erro): ?>
            <div class="alert-error">
                <i class="bi-megaphone"></i> <?php echo $erro; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="input-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" placeholder="exemplo@ngalaxe.com" required autofocus>
            </div>

            <div class="input-group">
                <label for="senha">Palavra-passe</label>
                <input type="password" id="senha" name="senha" placeholder="••••••••" required>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: -0.5rem;">
                <label style="display: flex; align-items: center; gap: 8px; font-size: 0.85rem; color: #64748b; cursor: pointer;">
                    <input type="checkbox" style="width: 16px; height: 16px; border-radius: 4px;"> Lembrar-me
                </label>
                <a href="#" style="font-size: 0.85rem; color: var(--primary); text-decoration: none; font-weight: 600;">Esqueci-me da senha</a>
            </div>

            <button type="submit" class="btn-login">Entrar no Portal</button>
        </form>

        <footer style="margin-top: auto; padding-top: 3rem; text-align: center;">
            <p style="font-size: 0.8rem; color: #94a3b8;">&copy; 2024 Colégio Ngalaxe. Todos os direitos reservados.</p>
        </footer>
    </div>

</body>
</html>