<?php
require_once '../config.php';
if (!isset($_SESSION['user_id'])) exit;
$stmt = $pdo->query("SELECT * FROM articles ORDER BY id DESC");
echo "<div class='table-responsive'><table><thead><tr><th>Nom</th><th>Description</th><th>Prix</th><th>Catégorie</th></tr></thead><tbody>";
while($a = $stmt->fetch()) echo "<tr><td>{$a['nom']}</td><td>{$a['description']}</td><td>{$a['prix']}€</td><td>{$a['categorie']}</td></tr>";
echo "</tbody></table></div>";
?>