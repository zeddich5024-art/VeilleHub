<?php 
require __DIR__ ."/../database.php";

if($_SERVER['REQUEST_METHOD'] ==='POST'){
    $id=(int) $_POST['id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM presentations WHERE id = ?");
        $stmt->execute([$id]);

        header('Location: index.php?message=successsuppression');
        exit;

    } catch (PDOException $e) {
        header('Location: index.php?message=suppression');
        exit;
    }
}
