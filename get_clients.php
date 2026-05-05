// api/get_clients.php
<?php
require_once '../config.php';
if (!isset($_SESSION['user_id'])) exit;
$stmt = $pdo->query("SELECT * FROM clients");
echo "<table><thead><tr><th>Nom</th><th>Email</th><th>Téléphone</th></tr></thead><tbody>";
while($c = $stmt->fetch()) echo "<tr><td>{$c['nom']}</td><td>{$c['email']}</td><td>{$c['telephone']}</td></tr>";
echo "</tbody></table>";
?>