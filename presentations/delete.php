<?php
require __DIR__ . '/../mysql/cnx.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id'];
    $pdo->query("DELETE FROM presentations WHERE id = $id");

    header('Location: index.php?succes=suppression');
    exit;
}
?>

