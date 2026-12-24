<?php 
require __DIR__ ."/../database.php";
$sujets = $pdo->query(
    'SELECT sujets.id,sujets.titre , sujets.categorie , sujets.difficulte,formateurs.nom ,formateurs.prenom
     FROM sujets JOIN formateurs ON formateurs.id=sujets.formateurs_id
     ORDER BY sujets.titre '
)->fetchAll();
$difficult = ['1' => 'Facile','2'=>'Moyenne' ,'3'=>'Difficile'];
$categories= ['front' => 'Frontend','back'=> 'Backend','bdd'=> 'Base de données','outils'=>'Outils','soft_skills'=>'Soft skills' ]
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sujets · VeilleHub</title>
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
        <h1>Sujets de veille</h1>
        <p class="subtitle">Les sujets proposés par l'équipe pédagogique.</p>
    </div>
    <a class="btn" href="../sujets/create.php">+ Ajouter un sujet</a>
</div>

<!-- Message de succès -->
<?php if (isset($_GET['message']) && $_GET['message'] === 'success'): ?>
    <div class="alert alert-success">Sujet supprimé avec succès !</div>
<?php endif; ?>
<?php if (isset($_GET['message']) && $_GET['message'] === 'successajouter'): ?>
    <div class="alert alert-success">Le sujet a bien été enregistré.</div>
<?php endif; ?>
<?php if (isset($_GET['message']) && $_GET['message'] === 'successmodifier'): ?>
    <div class="alert alert-success">Sujet modifié avec succès !</div>
<?php endif; ?>


<!-- Message d'erreur -->
<?php if (isset($_GET['message']) && $_GET['message'] === 'suppression'): ?>
<div class="alert alert-error">Ce sujet a déjà été présenté : il ne peut pas être supprimé.</div>
<?php endif; ?>
<!-- Tableau des sujets -->
<section class="card table-wrap">
    <table>
        <?php if (count($sujets) === 0): ?>
            <tr><td colspan="4" class="empty">Aucun sujet pour le moment.</td></tr>
        <?php endif; ?>
        <thead>

            <tr>
                <th>Titre</th>
                <th>Catégorie</th>
                <th>Difficulté</th>
                <th>Proposé par</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($sujets as $sujet) :?>
            <tr>
                <td><?= htmlspecialchars($sujet['titre']) ?></td>
                <td><span class="badge"><?= htmlspecialchars($categories[$sujet['categorie']]) ?></span></td>
                <?php if($difficult[$sujet['difficulte']] === 'Facile') :?>
                <td><span class="badge badge-green"><?= $difficult[$sujet['difficulte']] ?></span></td>
                <?php endif;?>
                <?php if($difficult[$sujet['difficulte']] === 'Difficile') :?>
                <td><span class="badge badge-red"><?= $difficult[$sujet['difficulte']] ?></span></td>
                <?php endif;?>
                <?php if($difficult[$sujet['difficulte']] === 'Moyenne') :?>
                <td><span class="badge badge-amber"><?= $difficult[$sujet['difficulte']] ?></span></td>
                <?php endif;?>
                <td><?= htmlspecialchars($sujet['nom']." ".$sujet['prenom']) ?></td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="../sujets/edit.php?id=<?= $sujet['id'] ?>">Modifier</a>
                    <form method="post" action="delete.php">
                        <input type="hidden" name="id" value="<?= $sujet['id'] ?>">
                        <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
            <?php endforeach;?>
        </tbody>
    </table>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
