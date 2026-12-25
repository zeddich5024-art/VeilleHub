<?php
require __DIR__ ."/../database.php";
$erreurs=[];
$id =$_GET['id'];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nom=trim($_POST['nom']);
    $prenom=trim($_POST['prenom']);
    $classe=trim($_POST['classe']);
    $email=trim($_POST['email']);
    $apprenant=$pdo->query("SELECT * FROM apprenants WHERE id != $id AND email = '$email'")->fetchAll();
    if($nom === ''){
        $erreurs[]='Le nom est obligatoire.';
    }
    if($prenom === ''){
        $erreurs[]='Le prenom est obligatoire.';
    }
    if($classe === ''){
        $erreurs[]='La classe est obligatoire.';
    }
    if($email === ''){
        $erreurs[]="L'email est obligatoire.";
    }
    
    if(count($apprenant) != 0 ){
        $erreurs[]="L'email est déja créer .";
    }
    if(count($erreurs) === 0){
        $pdo->query("UPDATE apprenants SET nom='$nom',prenom='$prenom',email='$email',classe='$classe' WHERE id = $id");
        header('Location: index.php?message=successajouter');
        exit;
    }

}

?>
<?php 
$apprenants=$pdo->query("SELECT * FROM apprenants WHERE id = $id")->fetch();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un apprenant · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.php">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.php">Statistiques</a>
            <a href="../sujets/index.php">Sujets</a>
            <a href="../apprenants/index.php">Apprenants</a>
            <a href="../presentations/index.php">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Modifier un apprenant</h1>
        <p class="subtitle">Mettre à jour les informations de l'apprenant.</p>
    </div>
    <a class="btn btn-light" href="../apprenants/index.php">← Retour à la liste</a>
</div>
<!-- Message d'erreur -->
<?php if(count($erreurs)!=0) : ?>
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <?php foreach($erreurs as $erreur) :?>
        <li><?= htmlspecialchars($erreur) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>
<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="edit.php?id=<?= $id ?>" novalidate>
        <input type="hidden" name="id" value="<?= $id ?>">

        <div class="form-row">
            <div>
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" value="<?= $apprenants['nom']?>">
            </div>
            <div>
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" value="<?= $apprenants['prenom']?>">
            </div>
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= $apprenants['email']?>">
        </div>

        <div>
            <label for="classe">Classe</label>
            <input type="text" id="classe" name="classe" value="<?= $apprenants['classe']?>">
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer les modifications</button>
            <a class="btn btn-light" href="../apprenants/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
