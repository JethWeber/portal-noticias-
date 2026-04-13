<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

verificarLogado();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header("Location: manage_news.php"); exit; }

// 1. PROCESSAR ATUALIZAÇÃO
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'];
    $conteudo = $_POST['conteudo'];
    $id_categoria = $_POST['id_categoria'];
    
    // Buscar imagem atual
    $stmt = $db->prepare("SELECT imagem FROM Noticia WHERE id_noticia = ?");
    $stmt->execute([$id]);
    $imagem_final = $stmt->fetchColumn();

    // Se enviou imagem nova
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === 0) {
        $ext = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $novo_nome = time() . '.' . $ext;
        if (move_uploaded_file($_FILES['imagem']['tmp_name'], "../images/noticias/" . $novo_nome)) {
            // Apagar a velha
            if ($imagem_final && file_exists("../images/noticias/$imagem_final")) {
                unlink("../images/noticias/$imagem_final");
            }
            $imagem_final = $novo_nome;
        }
    }

    try {
        $update = $db->prepare("UPDATE Noticia SET titulo = ?, conteudo = ?, id_categoria = ?, imagem = ? WHERE id_noticia = ?");
        $update->execute([$titulo, $conteudo, $id_categoria, $imagem_final, $id]);
        $sucesso = "Notícia atualizada!";
    } catch (Exception $e) {
        $erro = "Erro: " . $e->getMessage();
    }
}

// 2. BUSCAR DADOS PARA O FORMULÁRIO
$dados = $db->prepare("SELECT * FROM Noticia WHERE id_noticia = ?");
$dados->execute([$id]);
$n = $dados->fetch(PDO::FETCH_ASSOC);

$categorias = $db->query("SELECT * FROM Categoria")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <title>Editar Notícia - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <main class="content" style="margin-left:0; padding:20px; max-width:800px; margin:auto;">
        <h1>Editar Notícia</h1>
        <a href="manage_news.php" style="text-decoration:none;">⬅ Voltar à lista</a>

        <?php if (isset($sucesso)) echo "<p style='color:green;'>$sucesso</p>"; ?>

        <form action="edit.php?id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data" style="background:white; padding:20px; border-radius:8px; border:1px solid #ddd; margin-top:15px;">
            <label><b>Título:</b></label><br>
            <input type="text" name="titulo" value="<?php echo htmlspecialchars($n['titulo']); ?>" required style="width:100%; padding:10px; margin:10px 0;">

            <label><b>Categoria:</b></label><br>
            <select name="id_categoria" style="width:100%; padding:10px; margin:10px 0;">
                <?php foreach($categorias as $cat): ?>
                    <option value="<?php echo $cat['id_categoria']; ?>" <?php if($cat['id_categoria'] == $n['id_categoria']) echo 'selected'; ?>>
                        <?php echo $cat['nome_categoria']; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label><b>Imagem de Capa (Deixe vazio para manter a atual):</b></label><br>
            <?php if($n['imagem']): ?>
                <img src="../images/noticias/<?php echo $n['imagem']; ?>" width="100" style="margin:10px 0;"><br>
            <?php endif; ?>
            <input type="file" name="imagem" accept="image/*"><br><br>

            <label><b>Conteúdo:</b></label><br>
            <textarea name="conteudo" rows="10" style="width:100%; padding:10px;"><?php echo htmlspecialchars($n['conteudo']); ?></textarea>

            <button type="submit" class="btn-login" style="margin-top:15px; width:auto; padding:10px 30px;">Salvar Alterações</button>
        </form>
    </main>
</body>
</html>