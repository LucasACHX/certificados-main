<?php
require_once '../db.php';

$id = intval($_GET['id'] ?? 0);

if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("DELETE FROM certificados WHERE id = ?");
$stmt->execute([$id]);

header("Location: index.php?eliminado=1");
exit;
