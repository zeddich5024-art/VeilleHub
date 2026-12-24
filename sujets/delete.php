<?php 
require __DIR__ ."/../database.php";
var_dump($_POST);
if($_SERVER['REQUEST_METHOD'] ==='POST'){
    $id=(int) $_POST['id'];
    $pdo->query("DELETE FROM sujets WHERE id =$id");
    header('Location: index.php');
    exit;
}
