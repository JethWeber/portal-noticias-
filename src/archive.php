<?php 
require_once 'includes/config.php';
require_once 'includes/db.php';
include 'includes/header.php'; 

// 1. Lógica de Filtro por Categoria (Opcional, mas dá muitos pontos no TCC)
$categoria_id = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
$where = $categoria_id > 0 ? "WHERE n.id_categoria = $categoria_id" : "";

// 2. Buscar todas as notícias
$sql = "SELECT n.*, c.nome_categoria, u.nome as autor 
        FROM Noticia n 
        JOIN Categoria c ON n.id_categoria = c.id_categoria 
        JOIN Usuario u ON n.id_usuario = u.id_usuario 
        $where
        ORDER BY n.data_publicacao DESC";
$noticias = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

// 3. Buscar categorias para o filtro lateral
$categorias = $db->query("SELECT * FROM Categoria ORDER BY nome_categoria ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    .archive-header {
        background: #fff;
        padding: 4rem 2rem;
        border-bottom: 1px solid #e2e8f0;
        text-align: center;
        margin-bottom: 3rem;
    }

    .archive-container {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 250px 1fr;
        gap: 3rem;
        padding: 0 2rem 5rem 2rem;
    }

    /* Filtros Laterais */
    .filter-sidebar h4 { font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px; color: #64748b; margin-bottom: 1.5rem; }
    .cat-list { list-style: none; padding: 0; }
    .cat-item { margin-bottom: 10px; }
    .cat-link { 
        text-decoration: none; 
        color: #1e293b; 
        font-weight: 500; 
        display: block; 
        padding: 8px 15px; 
        border-radius: 8px;
        transition: 0.3s;
    }
    .cat-link:hover, .cat-link.active { background: #2563eb; color: #fff; }

    /* Lista de Notícias (Layout de Lista para diferenciar da Index) */
    .archive-list { display: flex; flex-direction: column; gap: 2rem; }
    .archive-item {
        display: grid;
        grid-template-columns: 280px 1fr;
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        transition: 0.3s;
        animation: fadeInUp 0.6s ease-out forwards;
    }
    .archive-item:hover { transform: scale(1.01); box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
    
    .archive-thumb { height: 100%; min-height: 200px; background: #eee; }
    .archive-thumb img { width: 100%; height: 100%; object-fit: cover; }
    
    .archive-content { padding: 1.5rem; display: flex; flex-direction: column; justify-content: center; }
    .archive-content h3 { margin: 10px 0; font-size: 1.4rem; }
    .archive-content h3 a { text-decoration: none; color: #0f172a; }
    .archive-content p { color: #64748b; font-size: 0.95rem; line-height: 1.5; margin-bottom: 15px; }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 900px) {
        .archive-container { grid-template-columns: 1fr; }
        .archive-item { grid-template-columns: 1fr; }
    }
</style>

<header class="archive-header">
    <h1 style="font-size: 3rem; font-weight: 800; letter-spacing: -2px; margin: 0;">Arquivo de Notícias</h1>
    <p style="color: #64748b; margin-top: 10px;">Explora todo o histórico de publicações do Colégio Ngalaxe.</p>
</header>

<div class="archive-container">
    <aside class="filter-sidebar">
        <h4>Categorias</h4>
        <ul class="cat-list">
            <li class="cat-item">
                <a href="archive.php" class="cat-link <?php echo $categoria_id == 0 ? 'active' : ''; ?>">Todas</a>
            </li>
            <?php foreach ($categorias as $c): ?>
            <li class="cat-item">
                <a href="archive.php?cat=<?php echo $c['id_categoria']; ?>" 
                   class="cat-link <?php echo $categoria_id == $c['id_categoria'] ? 'active' : ''; ?>">
                    <?php echo $c['nome_categoria']; ?>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
    </aside>

    <section class="archive-list">
        <?php if (empty($noticias)): ?>
            <div style="text-align: center; padding: 3rem; background: #fff; border-radius: 20px;">
                <p style="font-size: 1.2rem; color: #64748b;">Nenhuma notícia encontrada nesta categoria.</p>
            </div>
        <?php endif; ?>

        <?php foreach ($noticias as $n): ?>
            <article class="archive-item">
                <div class="archive-thumb">
                    <?php if ($n['imagem']): ?>
                        <img src="images/noticias/<?php echo $n['imagem']; ?>" alt="">
                    <?php endif; ?>
                </div>
                <div class="archive-content">
                    <span style="color: #2563eb; font-weight: 800; font-size: 0.7rem; text-transform: uppercase;">
                        <?php echo $n['nome_categoria']; ?>
                    </span>
                    <h3><a href="news.php?id=<?php echo $n['id_noticia']; ?>"><?php echo htmlspecialchars($n['titulo']); ?></a></h3>
                    <p><?php echo mb_strimwidth(strip_tags($n['conteudo']), 0, 180, "..."); ?></p>
                    <div style="font-size: 0.8rem; color: #94a3b8;">
                        <span>📅 <?php echo date('d/m/Y', strtotime($n['data_publicacao'])); ?></span>
                        <span style="margin-left: 15px;">👤 <?php echo $n['autor']; ?></span>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
</div>

<?php include 'includes/footer.php'; ?>