<?php 
require __DIR__ ."/../database.php";
$id = $_GET['id'];
$erreurs= [];
if ($_SERVER["REQUEST_METHOD"] === "POST"){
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
        $pdo->query("UPDATE sujets SET titre ='$titre', categorie ='$categorie', difficulte = '$difficulte', description_sujet ='$description', formateurs_id='$formateurs_id' WHERE id = $id");
        header("location: index.php?message=successmodifier");
         exit;
    } 
} 
?>
<?php 
$sujet=$pdo->query("SELECT * FROM sujets WHERE id = $id")->fetch();
$formateur=$pdo->query("SELECT id,nom,prenom FROM formateurs ORDER BY id")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un sujet · VeilleHub</title>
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
        <h1>Modifier un sujet</h1>
        <p class="subtitle">Mettre à jour les informations du sujet.</p>
    </div>
    <a class="btn btn-light" href="../sujets/index.php">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
 <?php if(count($erreurs) != 0) :?>
<div class="alert alert-error">
    
    Merci de corriger les erreurs suivantes :
    <ul>
        <?php foreach($erreurs as $erreur) :?>
        <li>La difficulté doit être 1, 2 ou 3.</li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif;?>
<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="edit.php?id=<?= $id ?>" novalidate>
        <input type="hidden" name="id" value="<?= $id ?>">

        <div>
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" value="<?= htmlspecialchars($sujet['titre'])  ?>">
        </div>

        <div class="form-row">
            <div>
                <label for="categorie">Catégorie</label>
                <select id="categorie" name="categorie">
                    <option value="front" <?= $sujet['categorie'] === 'front' ? 'selected' : '' ?>>Frontend</option>
                    <option value="back" <?= $sujet['categorie'] === 'back' ? 'selected' : '' ?>>Backend</option>
                    <option value="bdd" <?= $sujet['categorie'] === 'bdd' ? 'selected' : '' ?>>Base de données</option>
                    <option value="outils" <?= $sujet['categorie'] === 'outils' ? 'selected' : '' ?>>Outils</option>
                    <option value="soft_skills" <?= $sujet['categorie'] === 'soft_skills' ? 'selected' : '' ?>>Soft skills</option>
                </select>
            </div>
            <div>
                <label for="difficulte">Difficulté</label>
                <select id="difficulte" name="difficulte">
                    <option value="1" <?= $sujet['difficulte'] === 1 ? 'selected' : '' ?>>1 · Facile</option>
                    <option value="2" <?= $sujet['difficulte'] === 2 ? 'selected' : '' ?>>2 · Moyen</option>
                    <option value="3" <?= $sujet['difficulte'] === 3 ? 'selected' : '' ?>>3 · Difficile</option>
                </select>
            </div>
        </div>

        <div>
            <label for="formateur_id">Proposé par</label>
            <select id="formateur_id" name="formateur_id">
                <?php foreach($formateur as $format):?>
                <option value="<?= $format['id'] ?>" <?= $sujet['formateurs_id'] == $format['id'] ? 'selected' : '' ?>><?= htmlspecialchars($format['nom']." ".$format['prenom'])  ?></option>
                <?php endforeach;?>
            </select>
        </div>

        <div>
            <label for="description">Description <span class="hint">(facultatif)</span></label>
            <textarea id="description" name="description"><?= htmlspecialchars($sujet['description_sujet']) ?></textarea>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer les modifications</button>
            <a class="btn btn-light" href="../sujets/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
