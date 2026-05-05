<?php
require_once '../config.php';
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non authentifié']);
    exit;
}
$data = json_decode(file_get_contents('php://input'), true);
$client_id = $data['client_id'] ?? 0;
$panier = $data['panier'] ?? [];
if (!$client_id || empty($panier)) {
    echo json_encode(['success' => false, 'message' => 'Client ou panier invalide']);
    exit;
}
$total = array_sum(array_column($panier, 'total'));
try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("INSERT INTO ventes (client_id, total) VALUES (?, ?)");
    $stmt->execute([$client_id, $total]);
    $vente_id = $pdo->lastInsertId();
    $stmt2 = $pdo->prepare("INSERT INTO ventes_details (vente_id, article_id, quantite, prix_unitaire) VALUES (?, ?, ?, ?)");
    foreach ($panier as $ligne) {
        $stmt2->execute([$vente_id, $ligne['article_id'], $ligne['quantite'], $ligne['prix_unitaire']]);
    }
    $pdo->commit();
    echo json_encode(['success' => true, 'message' => 'Vente enregistrée']);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => 'Erreur : ' . $e->getMessage()]);
}
?>