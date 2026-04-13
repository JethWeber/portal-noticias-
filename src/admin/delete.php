<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

// Apenas quem tem poder pode apagar
permitirApenas(['Administrador', 'Editor']);
verificarLogado();

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    try {
        $db->beginTransaction();

        // 1. Buscar a imagem para apagar do servidor
        $stmt = $db->prepare("SELECT imagem FROM Noticia WHERE id_noticia = ?");
        $stmt->execute([$id]);
        $img = $stmt->fetchColumn();

        if ($img && file_exists("../images/noticias/$img")) {
            unlink("../images/noticias/$img");
        }

        // 2. Apagar comentários e a Notícia
        $db->prepare("DELETE FROM Comentario WHERE id_noticia = ?")->execute([$id]);
        $db->prepare("DELETE FROM Noticia WHERE id_noticia = ?")->execute([$id]);

        $db->commit();
        header("Location: manage_news.php?type=success&msg=A publicação foi removida para sempre.");
    } catch (Exception $e) {
        $db->rollBack();
        header("Location: manage_news.php?type=error&msg=Erro ao eliminar a notícia.");
    }
    exit;
}