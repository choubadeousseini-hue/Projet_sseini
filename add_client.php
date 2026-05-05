
<?php
require_once '../config.php';
if (!isset($_SESSION['user_id'])) { echo json_encode(['success'=>false]); exit; }
$nom = $_POST['nom']; $email = $_POST['email']; $tel = $_POST['telephone'];
$stmt = $pdo->prepare("INSERT INTO clients (nom, email, telephone) VALUES (?,?,?)");
$ok = $stmt->execute([$nom, $email, $tel]);
echo json_encode(['success'=>$ok, 'message'=>$ok ? 'Client ajouté' : 'Erreur']);
?>