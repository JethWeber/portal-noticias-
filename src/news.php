<?php 
require_once 'includes/config.php';
require_once 'includes/db.php';

// 1. LÓGICA DE PROCESSAMENTO (Tem de vir antes de qualquer HTML para evitar erro de Header)
$id_noticia = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_noticia <= 0) {
    header("Location: index.php");
    exit;
}

// Processar novo comentário
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_comentar'])) {
    if (isset($_SESSION['usuario_id'])) {
        $conteudo_coment = trim($_POST['comentario']);
        $id_usuario = $_SESSION['usuario_id'];
        $data_coment = date('Y-m-d H:i:s');

        if (!empty($conteudo_coment)) {
            $sql_coment = "INSERT INTO Comentario (conteudo, data_comentario, id_usuario, id_noticia) VALUES (?, ?, ?, ?)";
            $stmt_ins = $db->prepare($sql_coment);
            $stmt_ins->execute([$conteudo_coment, $data_coment, $id_usuario, $id_noticia]);
            
            header("Location: news.php?id=$id_noticia#comentarios");
            exit;
        }
    }
}

// 2. BUSCAR DADOS (Ainda antes do HTML)
$sql = "SELECT n.*, c.nome_categoria, u.nome as autor 
        FROM Noticia n 
        LEFT JOIN Categoria c ON n.id_categoria = c.id_categoria 
        LEFT JOIN Usuario u ON n.id_usuario = u.id_usuario 
        WHERE n.id_noticia = ?";

$stmt = $db->prepare($sql);
$stmt->execute([$id_noticia]);
$noticia = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$noticia) {
    header("Location: index.php");
    exit;
}

// Buscar lista de comentários
$stmt_list = $db->prepare("SELECT c.*, u.nome FROM Comentario c JOIN Usuario u ON c.id_usuario = u.id_usuario WHERE c.id_noticia = ? ORDER BY c.data_comentario DESC");
$stmt_list->execute([$id_noticia]);
$comentarios = $stmt_list->fetchAll(PDO::FETCH_ASSOC);

// 3. INÍCIO DO HTML (Agora sim, chamamos o header)
include 'includes/header.php'; 
?>

<article class="noticia-detalhe container">
    <div class="post-header">
        <span class="categoria-tag"><?php echo htmlspecialchars($noticia['nome_categoria']); ?></span>
        <h1><?php echo htmlspecialchars($noticia['titulo']); ?></h1>
        <div class="post-meta">
            <span><i class="bi bi-person-circle"></i> Por: <strong><?php echo htmlspecialchars($noticia['autor']); ?></strong></span>
            <span><i class="bi bi-calendar-event"></i> <?php echo date('d/m/Y H:i', strtotime($noticia['data_publicacao'])); ?></span>
        </div>
    </div>

    <?php if (!empty($noticia['imagem'])): ?>
        <div class="post-imagem-destaque">
            <img src="images/noticias/<?php echo $noticia['imagem']; ?>" alt="Capa">
        </div>
    <?php endif; ?>

    <div class="post-texto-completo">
        <?php echo nl2br(htmlspecialchars($noticia['conteudo'])); ?>
    </div>

    <hr class="divisor">

    <section id="comentarios" class="comentarios-area">
        <h3><i class="bi bi-chat-dots"></i> Comentários (<?php echo count($comentarios); ?>)</h3>

        <?php if (isset($_SESSION['usuario_id'])): ?>
            <form action="news.php?id=<?php echo $id_noticia; ?>" method="POST" class="comentario-form">
                <textarea name="comentario" placeholder="Escreva o seu comentário aqui..." required></textarea>
                <button type="submit" name="btn_comentar" class="btn-enviar">Publicar Comentário</button>
            </form>
        <?php else: ?>
            <div class="alerta-auth">
                <p>Deseja comentar? <a href="login.php">Faça login na sua conta</a>.</p>
            </div>
        <?php endif; ?>

        <div class="comentarios-lista">
            <?php foreach ($comentarios as $coment): ?>
                <div class="comentario-card">
                    <div class="coment-info">
                        <strong><?php echo htmlspecialchars($coment['nome']); ?></strong>
                        <span><?php echo date('d/m/Y H:i', strtotime($coment['data_comentario'])); ?></span>
                    </div>
                    <p><?php echo nl2br(htmlspecialchars($coment['conteudo'])); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <div class="post-acoes">
        <a href="index.php" class="btn-voltar"><i class="bi bi-arrow-left"></i> Voltar para o Feed</a>
    </div>
</article>

<style>
.noticia-detalhe { max-width: 900px; margin: 40px auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
.post-header h1 { font-size: 2.5rem; color: #1a1a1a; margin-bottom: 15px; }
.post-meta { display: flex; gap: 20px; color: #777; font-size: 0.9rem; margin-bottom: 25px; }
.post-imagem-destaque img { width: 100%; border-radius: 8px; margin-bottom: 25px; }
.post-texto-completo { font-size: 1.15rem; line-height: 1.8; color: #333; text-align: justify; }
.divisor { margin: 40px 0; border: 0; border-top: 1px solid #eee; }
.comentario-form textarea { width: 100%; height: 80px; padding: 12px; border: 1px solid #ddd; border-radius: 8px; margin: 10px 0; }
.btn-enviar { background: #0044cc; color: #fff; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold; }
.comentario-card { background: #f9f9f9; padding: 15px; border-radius: 8px; margin-bottom: 15px; border-left: 4px solid #0044cc; }
.coment-info { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 0.85rem; }
.btn-voltar { display: inline-block; margin-top: 30px; text-decoration: none; color: #0044cc; font-weight: bold; }
</style>

<?php include 'includes/footer.php'; ?>