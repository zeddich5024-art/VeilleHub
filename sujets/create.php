<?php
require __DIR__ . "/../database.php";
$erreurs= [];
if($_SERVER["REQUEST_METHOD"] === 'POST')
{
    $titre = $_POST['titre'];
    $categorie =  $_POST["categorie"];
    $difficulte =  $_POST["difficulte"];
    $description =  $_POST["description"];
    $formateurs_id = (int) $_POST["formateur_id"];
    if($titre === ''){
        $erreurs[] = 'Le titre est obligatoire.';
    }
    if($categorie ===''){
        $erreurs[] = 'La categorie est obligatoire.';
    }
    if($difficulte === ''){
        $erreurs[] = 'la difficulte est obligatoire.';
    }
    if($formateurs_id === 0) {
         $erreurs[] = 'les formateurs sont obligatoires.';
    }
    if(count($erreurs) === 0){
        $pdo->query("INSERT INTO sujets (titre, categorie, difficulte, description_sujet, date_sujet, formateurs_id) VALUES('$titre', '$categorie', '$difficulte' ,'$description',CURRENT_DATE,'$formateurs_id')");
        header("location: index.php?message=successajouter");
         exit;
    } 
    
}
?>
<!doctype html>
    <html>
<?php $formateurs = $pdo->query('SELECT id, nom ,prenom FROM formateurs ')->fetchAll();
;?>
<?php 
require __DIR__ ."/../database.php";
$formateur = $pdo->query(
    'SELECT  formateurs.id,formateurs.nom ,formateurs.prenom
     FROM formateurs '
)->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un sujet · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.html">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.html">Statistiques</a>
            <a href="../sujets/index.html">Sujets</a>
            <a href="../apprenants/index.html">Apprenants</a>
            <a href="../presentations/index.html">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Ajouter un sujet</h1>
        <p class="subtitle">Un nouveau sujet de veille pour la classe.</p>
    </div>
    <a class="btn btn-light" href="../sujets/index.html">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
 <?php if(count($erreurs) != 0) :?>
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <?php foreach($erreurs as $erreur) :?>
        <li><?= htmlspecialchars($erreur)  ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif;?>
<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
        <div>
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" value="" placeholder="Ex. Docker pour les débutants">
        </div>

        <div class="form-row">
            <div>
                <label for="categorie">Catégorie</label>
                <select id="categorie" name="categorie">
                    <option value="">— Choisir —</option>
                    <option value="front">Frontend</option>
                    <option value="back">Backend</option>
                    <option value="bdd">Base de données</option>
                    <option value="outils">Outils</option>
                    <option value="soft_skills">Soft skills</option>
                </select>
            </div>
            <div>
                <label for="difficulte">Difficulté</label>
                <select id="difficulte" name="difficulte">
                    <option value="">— Choisir —</option>
                    <option value="1">1 · Facile</option>
                    <option value="2">2 · Moyen</option>
                    <option value="3">3 · Difficile</option>
                </select>
            </div>
        </div>

        <div>
            <label for="formateur_id">Proposé par</label>
            <select id="formateur_id" name="formateur_id">
                <option value="">— Choisir un formateur —</option>
                <?php foreach($formateur as $format):?>
                <option value="<?= $format['id'] ?>"><?= htmlspecialchars($format['nom']." ".$format['prenom'])  ?></option>
                <?php endforeach;?>
            </select>
        </div>

        <div>
            <label for="description">Description <span class="hint">(facultatif)</span></label>
            <textarea id="description" name="description" placeholder="Ce que la veille doit couvrir…"></textarea>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer</button>
            <a class="btn btn-light" href="../sujets/index.html">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
