<?php 
require_once 'includes/config.php';
require_once 'includes/db.php';
include 'includes/header.php'; 

// 1. Notícia de Destaque (Hero)
$sql_hero = "SELECT n.*, c.nome_categoria, u.nome as autor 
             FROM Noticia n 
             JOIN Categoria c ON n.id_categoria = c.id_categoria 
             JOIN Usuario u ON n.id_usuario = u.id_usuario 
             ORDER BY n.data_publicacao DESC LIMIT 1";
$hero = $db->query($sql_hero)->fetch(PDO::FETCH_ASSOC);

// 2. Restantes notícias (Limitado a 6 para o grid inicial)
$sql_list = "SELECT n.*, c.nome_categoria, u.nome as autor 
             FROM Noticia n 
             JOIN Categoria c ON n.id_categoria = c.id_categoria 
             JOIN Usuario u ON n.id_usuario = u.id_usuario 
             ORDER BY n.data_publicacao DESC LIMIT 6 OFFSET 1";
$noticias = $db->query($sql_list)->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    /* --- CONFIGURAÇÕES DE DESIGN LOCAL (SEM RECURSOS ONLINE) --- */
    :root {
        --primary: #2563eb;
        --dark: #0f172a;
        --muted: #64748b;
        --white: #ffffff;
        --bg: #f8fafc;
    }

    body { 
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; 
        background: var(--bg);
        margin: 0;
        color: var(--dark);
    }

    /* --- ANIMAÇÕES KEYFRAMES (PURO CSS) --- */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes scaleReveal {
        from { opacity: 0; transform: scale(0.98); }
        to { opacity: 1; transform: scale(1); }
    }

    .ani-hero { animation: scaleReveal 1.2s cubic-bezier(0.2, 1, 0.3, 1) forwards; }
    .ani-item { opacity: 0; animation: fadeInUp 0.8s ease-out forwards; }
    
    .delay-1 { animation-delay: 0.2s; }
    .delay-2 { animation-delay: 0.4s; }
    .delay-3 { animation-delay: 0.6s; }

    /* --- LAYOUT --- */
    .main-container { max-width: 1200px; margin: 0 auto; padding: 2rem; }

    /* Hero Section */
    .hero-box {
        position: relative;
        height: 500px;
        border-radius: 24px;
        overflow: hidden;
        background: var(--dark);
        margin-bottom: 4rem;
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }
    .hero-img { width: 100%; height: 100%; object-fit: cover; opacity: 0.6; transition: 1s; }
    .hero-box:hover .hero-img { transform: scale(1.03); }
    .hero-content {
        position: absolute; bottom: 0; left: 0; padding: 3rem; width: 70%;
        background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);
        color: var(--white);
    }

    /* Grid de Notícias */
    .news-grid { 
        display: grid; 
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); 
        gap: 2.5rem; 
    }
    .news-card {
        background: var(--white);
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .news-card:hover { transform: translateY(-12px); box-shadow: 0 25px 30px -10px rgba(0,0,0,0.1); }
    
    .card-thumb { height: 230px; position: relative; overflow: hidden; background: #ddd; }
    .card-thumb img { width: 100%; height: 100%; object-fit: cover; }
    
    .card-body { padding: 1.5rem; }
    .card-tag { font-size: 0.7rem; font-weight: 800; text-transform: uppercase; color: var(--primary); letter-spacing: 1px; }
    .card-title { font-size: 1.3rem; margin: 10px 0; line-height: 1.3; }
    .card-title a { text-decoration: none; color: var(--dark); }

    /* Botão Ver Mais */
    .btn-more-container { text-align: center; margin: 5rem 0; }
    .btn-more {
        display: inline-block;
        padding: 1rem 3rem;
        background: var(--primary);
        color: white;
        text-decoration: none;
        border-radius: 50px;
        font-weight: 700;
        box-shadow: 0 10px 20px rgba(37, 99, 235, 0.2);
        transition: 0.3s;
    }
    .btn-more:hover { transform: scale(1.05); background: var(--dark); }

    @media (max-width: 768px) {
        .hero-content { width: 100%; padding: 1.5rem; }
        .hero-title { font-size: 2rem; }
        .news-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="main-container">

    <?php if ($hero): ?>
    <section class="hero-box ani-hero">
        <?php if ($hero['imagem']): ?>
            <img src="images/noticias/<?php echo $hero['imagem']; ?>" class="hero-img">
        <?php endif; ?>
        <div class="hero-content">
            <span style="background:var(--primary); padding:4px 12px; border-radius:10px; font-size:0.7rem; font-weight:bold;">DESTAQUE</span>
            <h1 style="font-size: 3rem; margin: 15px 0; letter-spacing: -1.5px;"><?php echo htmlspecialchars($hero['titulo']); ?></h1>
            <p style="opacity: 0.8; font-size: 1.1rem; margin-bottom: 20px;">
                <?php echo mb_strimwidth(strip_tags($hero['conteudo']), 0, 150, "..."); ?>
            </p>
            <a href="news.php?id=<?php echo $hero['id_noticia']; ?>" style="color:white; font-weight:bold; text-decoration:none; border-bottom: 2px solid var(--primary);">Ler agora →</a>
        </div>
    </section>
    <?php endif; ?>

    <div style="margin-bottom: 2.5rem;" class="ani-item delay-1">
        <h2 style="font-size: 2rem; font-weight: 800; margin: 0;">Recentes</h2>
        <div style="width: 50px; height: 4px; background: var(--primary); margin-top: 10px; border-radius: 10px;"></div>
    </div>

    <div class="news-grid">
        <?php 
        $i = 1;
        foreach ($noticias as $n): 
            $delayClass = ($i <= 3) ? "delay-" . $i : "";
        ?>
            <article class="news-card ani-item <?php echo $delayClass; ?>">
                <div class="card-thumb">
                    <?php if ($n['imagem']): ?>
                        <img src="images/noticias/<?php echo $n['imagem']; ?>">
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <span class="card-tag"><?php echo $n['nome_categoria']; ?></span>
                    <h3 class="card-title">
                        <a href="news.php?id=<?php echo $n['id_noticia']; ?>"><?php echo htmlspecialchars($n['titulo']); ?></a>
                    </h3>
                    <div style="display: flex; justify-content: space-between; color: var(--muted); font-size: 0.8rem; margin-top: 20px;">
                        <span>👤 <?php echo $n['autor']; ?></span>
                        <span>📅 <?php echo date('d/m', strtotime($n['data_publicacao'])); ?></span>
                    </div>
                </div>
            </article>
        <?php 
            $i++;
        endforeach; 
        ?>
    </div>

    <div class="btn-more-container ani-item delay-3">
        <a href="archive.php" class="btn-more">Ver Arquivo Completo</a>
    </div>

</div>

<?php include 'includes/footer.php'; ?>