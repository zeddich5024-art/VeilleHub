<?php 
require __DIR__ . "/database.php";
$formateurs=$pdo->query("SELECT * FROM formateurs")->fetchAll();
$sujets_note=$pdo->query("SELECT titre,ROUND(AVG(note),2) AS moyeen_note FROM sujets JOIN presentations ON sujets.id=presentations.sujet_id GROUP BY titre ORDER BY moyeen_note DESC LIMIT 3")->fetchall();
$appren_note=$pdo->query("SELECT nom,prenom,ROUND(AVG(note),2) AS moyeen_note FROM apprenants JOIN presentations ON apprenants.id=presentations.apprenant_id GROUP BY nom,prenom ORDER BY moyeen_note DESC LIMIT 3")->fetchall();
$nmb_categor=$pdo->query("SELECT categorie,COUNT(*) FROM sujets GROUP BY categorie ORDER BY COUNT(*) DESC ")->fetchall();
$nmbsujets=$pdo->query("SELECT COUNT(*) FROM sujets")->fetchColumn();
$nmbappren=$pdo->query("SELECT COUNT(*) FROM apprenants")->fetchColumn();
$nmbpres=$pdo->query("SELECT COUNT(*) FROM presentations")->fetchColumn();
$moyeen_note=$pdo->query("SELECT ROUND(AVG(note),2)  FROM presentations")->fetchColumn();
$sujets_non_présonter=$pdo->query("SELECT titre , difficulte FROM sujets LEFT JOIN presentations ON sujets.id = presentations.sujet_id  WHERE presentations.id IS NULL")->fetchAll();
$difficult = ['1' => 'Facile','2'=>'Moyenne' ,'3'=>'Difficile'];
$apprenants_sans_presentation = $pdo->query("SELECT nom, prenom FROM apprenants LEFT JOIN presentations ON apprenants.id = presentations.apprenant_id WHERE presentations.id IS NULL")->fetchAll();
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques · VeilleHub</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="index.php">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="index.php">Statistiques</a>
            <a href="sujets/index.php">Sujets</a>
            <a href="apprenants/index.html">Apprenants</a>
            <a href="presentations/index.html">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Statistiques</h1>
        <p class="subtitle">Le suivi des veilles de la classe en un coup d'œil.</p>
    </div>
</div>

<!-- Chiffres clés -->
<section class="kpis">
    <div class="kpi">
        <div class="kpi-value"><?= $nmbappren ?></div>
        <div class="kpi-label">Apprenants</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?= $nmbsujets ?></div>
        <div class="kpi-label">Sujets de veille</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?= $nmbpres ?></div>
        <div class="kpi-label">Présentations</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?= $moyeen_note ?></div>
        <div class="kpi-label">Note moyenne / 20</div>
    </div>
</section>

<!-- Statistiques détaillées -->
<div class="grid-2">
    <section class="card">
        <h2>Note moyenne par sujet</h2>
        <ul class="list">
            <?php foreach($sujets_note as $element) :?>
            <li><span><?= htmlspecialchars($element['titre'])  ?></span><strong><?= $element['moyeen_note']?></strong></li>
            <?php endforeach;?>
        </ul>
    </section>

    <section class="card">
        <h2>Top 3 des apprenants</h2>
        <ul class="list">
            <?php foreach($appren_note as $element) :?>
            <li><span><?= htmlspecialchars($element['nom'] . " " .$element['prenom']) ?></span><strong><?= $element['moyeen_note']?></strong></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="card">
        <h2>Présentations par catégorie</h2>
        <ul class="list">
            <?php foreach($nmb_categor as $categor) :?>
            <li><span><?= htmlspecialchars($categor['categorie']) ?></span><strong><?= $categor['COUNT(*)'] ?></strong></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="card">
        <h2>Sujets jamais présentés</h2>
        <ul class="list">
            <?php foreach($sujets_non_présonter as $element) :?>
            <li><span><?= htmlspecialchars($element['titre']) ?></span><span class="badge badge-amber"><?= htmlspecialchars($difficult[$element['difficulte']]) ?></span></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="card">
        <h2>Apprenants sans présentation</h2>
        <ul class="list">
            <?php foreach($apprenants_sans_presentation as $element) :?>
            <li><span><?= htmlspecialchars($element['prenom'] ." ".$element['nom']) ?></span><span class="badge badge-red">0 présentation</span></li>
            <?php endforeach; ?>
        </ul>
    </section>
</div>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
