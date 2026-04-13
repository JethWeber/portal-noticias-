<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

$erro = "";
$sucesso = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $perfil = 'Aluno'; // Padrão para novos registos

    // Verificar se email já existe
    $check = $db->prepare("SELECT id_usuario FROM Usuario WHERE email = ?");
    $check->execute([$email]);

    if ($check->rowCount() > 0) {
        $erro = "Este e-mail já está registado!";
    } else {
        $sql = "INSERT INTO Usuario (nome, email, senha, perfil) VALUES (?, ?, ?, ?)";
        if ($db->prepare($sql)->execute([$nome, $email, $senha, $perfil])) {
            $sucesso = "Conta criada com sucesso! Redirecionando...";
            header("Refresh: 2; url=login.php");
        } else {
            $erro = "Erro ao criar conta. Tenta novamente.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Conta | Ngalaxe</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        :root {
            --primary: #2563eb;
            --dark: #0f172a;
        }

        body {
            margin: 0;
            display: flex;
            height: 100vh;
            background: #fff;
            overflow: hidden;
        }

        /* Lado Esquerdo - Visual */
        .register-visual {
            flex: 1;
            background: var(--dark);
            background-image: linear-gradient(45deg, rgba(15, 23, 42, 0.9), rgba(37, 99, 235, 0.8)), 
                              url('images/ui/pattern.png'); /* Se tiveres um padrão local */
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 4rem;
            color: white;
        }

        .register-visual h1 { font-size: 3.5rem; font-weight: 800; line-height: 1; margin-bottom: 1.5rem; }
        .register-visual p { font-size: 1.2rem; opacity: 0.8; max-width: 400px; }

        /* Lado Direito - Formulário */
        .register-form-container {
            width: 500px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 4rem;
            background: white;
            position: relative;
        }

        .form-header { margin-bottom: 2.5rem; }
        .form-header h2 { font-size: 1.8rem; font-weight: 800; color: var(--dark); }

        .input-group { margin-bottom: 1.5rem; }
        .input-group label { 
            display: block; 
            font-weight: 700; 
            font-size: 0.85rem; 
            margin-bottom: 8px; 
            color: #64748b;
        }

        .input-group input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #f1f5f9;
            border-radius: 12px;
            font-size: 1rem;
            font-family: inherit;
            transition: 0.3s;
        }

        .input-group input:focus {
            border-color: var(--primary);
            outline: none;
            background: #f8faff;
        }

        .btn-register {
            width: 100%;
            padding: 14px;
            background: var(--dark);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 1rem;
        }

        .btn-register:hover { background: var(--primary); transform: translateY(-2px); }

        .alert {
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            font-weight: 600;
        }
        .alert-error { background: #fee2e2; color: #ef4444; border: 1px solid #fecaca; }
        .alert-success { background: #dcfce7; color: #16a34a; border: 1px solid #bbf7d0; }

        @media (max-width: 900px) {
            .register-visual { display: none; }
            .register-form-container { width: 100%; }
        }
    </style>
</head>
<body class="ani-fade-up">

    <div class="register-visual">
        <div style="background: var(--primary); width: 50px; height: 50px; border-radius: 12px; margin-bottom: 2rem; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 1.5rem;">N</div>
        <h1>Faz parte da nossa comunidade.</h1>
        <p>Regista-te para comentar as notícias e interagir com outros alunos do Ngalaxe.</p>
    </div>

    <div class="register-form-container">
        <div class="form-header">
            <h2>Criar nova conta</h2>
            <p style="color: #64748b;">Já tens conta? <a href="login.php" style="color: var(--primary); text-decoration: none; font-weight: 700;">Entra aqui</a></p>
        </div>

        <?php if ($erro): ?>
            <div class="alert alert-error">⚠️ <?php echo $erro; ?></div>
        <?php endif; ?>

        <?php if ($sucesso): ?>
            <div class="alert alert-success">✅ <?php echo $sucesso; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="input-group">
                <label for="nome">NOME COMPLETO</label>
                <input type="text" id="nome" name="nome" placeholder="Ex: João Silva" required>
            </div>

            <div class="input-group">
                <label for="email">E-MAIL INSTITUCIONAL</label>
                <input type="email" id="email" name="email" placeholder="nome@exemplo.com" required>
            </div>

            <div class="input-group">
                <label for="senha">PALAVRA-PASSE</label>
                <input type="password" id="senha" name="senha" placeholder="No mínimo 6 caracteres" required>
            </div>

            <button type="submit" class="btn-register">Criar minha conta</button>
        </form>

        <p style="margin-top: 2rem; font-size: 0.75rem; color: #94a3b8; text-align: center;">
            Ao registar-te, concordas com os nossos Termos de Uso e Política de Privacidade do Colégio Ngalaxe.
        </p>
    </div>

</body>
</html>