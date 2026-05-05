<?php
require_once '../config.php';
if (!isset($_SESSION['user_id'])) { echo json_encode(['success'=>false,'message'=>'Non connecté']); exit; }
$nom = $_POST['nom'] ?? '';
$description = $_POST['description'] ?? '';
$prix = $_POST['prix'] ?? 0;
$categorie = $_POST['categorie'] ?? '';
$stmt = $pdo->prepare("INSERT INTO articles (nom, description, prix, categorie) VALUES (?,?,?,?)");
$success = $stmt->execute([$nom, $description, $prix, $categorie]);
echo json_encode(['success'=>$success, 'message'=>$success ? 'Article ajouté' : 'Erreur']);
?>