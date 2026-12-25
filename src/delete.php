<?php
require_once __DIR__ . '/config/database.php';

$id = $_GET['id'];

$stmt = $pdo->prepare('DELETE FROM FORMATIONS WHERE ID = ?');

$stmt->execute([$id]);

header('Location:index.php');
exit;
?>