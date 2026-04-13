<?php
$dbPath = '/var/www/data/portal.db';

try {
    $db = new PDO("sqlite:$dbPath");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // REMOVEMOS os CREATE TABLE e INSERTS daqui
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}
?>