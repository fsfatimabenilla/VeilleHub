<?php
require __DIR__ . '/../mysql/cnx.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id'];
    try {
        $pdo->query("DELETE FROM sujets WHERE id = $id");
        header('Location: index.php?succes=suppression');
        exit;

    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            header('Location: index.php?error=restrict');
            exit;
        }
        }
}
?>
