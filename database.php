<?php
$host = '127.0.0.1';
$port =3307;
$dbname = 'veillehub';
$username = 'root';
$password ='root';

try {
    $pdo =new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,$password
        );
        $pdo->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );
        echo "Connexion MySQL réussie !";
}catch(PDOException $e){
    die("Erreur de connexion : ".$e->getMessage());
}
?>