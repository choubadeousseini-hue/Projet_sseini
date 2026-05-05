<?php
require_once '../config.php';
if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Non authentifié']);
    exit;
}
$clients = $pdo->query("SELECT id, nom FROM clients ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
$articles = $pdo->query("SELECT id, nom, prix FROM articles ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
header('Content-Type: application/json');
echo json_encode(['clients' => $clients, 'articles' => $articles]);
?>