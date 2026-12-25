<?php
 require __DIR__ ."/../database.php";
 $apprenants=$pdo->query("SELECT * FROM apprenants")->fetchAll();
 
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apprenants · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.html">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.html">Statistiques</a>
            <a href="../sujets/index.php">Sujets</a>
            <a href="../apprenants/index.html">Apprenants</a>
            <a href="../presentations/index.html">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Apprenants</h1>
        <p class="subtitle">Les apprenants de la classe.</p>
    </div>
    <a class="btn" href="../apprenants/create.php">+ Ajouter un apprenant</a>
</div>

<!-- Message de succès -->
<?php if (isset($_GET['message']) && $_GET['message'] === 'success'): ?>
    <div class="alert alert-success">Apprenants supprimé avec succès !</div>
<?php endif; ?>
<?php if (isset($_GET['message']) && $_GET['message'] === 'successajouter'): ?>
<div class="alert alert-success">L'apprenant a bien été enregistré.</div>
<?php endif; ?>
<!-- Tableau des apprenants -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Classe</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($apprenants as $apprenant) :?>
            
            <tr>
                <td><?= htmlspecialchars($apprenant['nom']) ?></td>
                <td><?= htmlspecialchars($apprenant['prenom']) ?></td>
                <td><?= htmlspecialchars($apprenant['email']) ?></td>
                <td><span class="badge"><?= htmlspecialchars($apprenant['classe']) ?></span></td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="../apprenants/edit.php?id=<?= $apprenant['id'] ?>">Modifier</a>
                    <form method="post" action="delete.php">
                        <input type="hidden" name="id" value="<?= $apprenant['id'] ?>">
                        <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
