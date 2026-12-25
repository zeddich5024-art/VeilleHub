<?php 
require __DIR__ ."/../database.php";
$erreurs=[];
$id = $_GET['id'];
if($_SERVER["REQUEST_METHOD"] === 'POST'){
    $note=$_POST['note'];
    $feedback=$_POST['feedback'];
    if($note < 0 OR $note > 20){
        $erreurs[]="La note doit être un nombre entre 0 et 20.";
    }
   
    if(count($erreurs) === 0){
        $pdo->query("UPDATE presentations SET note='$note',Feedback='$feedback' WHERE id = $id");
        header("location: index.php?message=successmodifier");
         exit;
    } 
}
?>
<?php 
$presentations=$pdo->query("SELECT presentations.*,apprenants.nom,apprenants.prenom,sujets.titre FROM presentations JOIN sujets ON sujets.id=presentations.sujet_id JOIN apprenants ON apprenants.id=presentations.apprenant_id WHERE presentations.id=$id")->fetch();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noter une présentation · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.html">Veille<span>Hub</span></a>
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
        <h1>Noter une présentation</h1>
        <p class="subtitle">Saisir la note sur 20 et un feedback pour l'apprenant.</p>
    </div>
    <a class="btn btn-light" href="../presentations/index.php">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
 <?php if(count($erreurs) != 0) :?>
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <?php foreach($erreurs as $erreur) :?>
        <li><?= $erreur ?></li>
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
                <label>Apprenant</label>
                <div class="readonly"><?= htmlspecialchars($presentations['prenom']." ".$presentations['nom']) ?></div>
            </div>
            <div>
                <label>Sujet</label>
                <div class="readonly"><?= htmlspecialchars($presentations['titre']) ?></div>
            </div>
        </div>

        <div>
            <label>Date</label>
            <div class="readonly"><?= htmlspecialchars($presentations['date_presentation']) ?></div>
        </div>

        <div>
            <label for="note">Note <span class="hint">(sur 20)</span></label>
            <input type="number" id="note" name="note" value="<?=  $presentations['note'] ?>" min="0" max="20" step="0.5" placeholder="Ex. 15.5">
        </div>

        <div>
            <label for="feedback">Feedback</label>
            <textarea id="feedback" name="feedback" placeholder="Points forts, points à améliorer…"><?= htmlspecialchars($presentations['Feedback']) ?></textarea>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer la note</button>
            <a class="btn btn-light" href="../presentations/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
