<?php
require_once '../config.php';
if (!isset($_SESSION['user_id'])) exit("Accès refusé");
$stmt = $pdo->query("SELECT id, username, email, created_at FROM users ORDER BY id");
echo "<div class='table-responsive'><table><thead><tr><th>ID</th><th>Nom</th><th>Email</th><th>Inscrit le</th></tr></thead><tbody>";
while($row = $stmt->fetch()) echo "<tr><td>{$row['id']}</td><td>{$row['username']}</td><td>{$row['email']}</td><td>{$row['created_at']}</td></tr>";
echo "</tbody></table></div>";
?>