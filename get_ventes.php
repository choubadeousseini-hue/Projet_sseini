
<?php
require_once '../config.php';
if (!isset($_SESSION['user_id'])) exit;
$sql = "SELECT v.id, c.nom as client, v.date_vente, v.total FROM ventes v JOIN clients c ON v.client_id = c.id ORDER BY v.date_vente DESC";
$stmt = $pdo->query($sql);
echo "<table><thead><tr><th>ID vente</th><th>Client</th><th>Date</th><th>Total (€)</th></tr></thead><tbody>";
while($v = $stmt->fetch()) echo "<tr><td>{$v['id']}</td><td>{$v['client']}</td><td>{$v['date_vente']}</td><td>{$v['total']}</td></tr>";
echo "</tbody></table>";
?>