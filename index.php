<?php
require __DIR__ . '/mysql/cnx.php';
$apprenant = $pdo->query('SELECT count(*) from apprenants ')->fetchColumn();
$sujet = $pdo->query('SELECT count(*) from sujets')->fetchColumn();
$presentation = $pdo->query('SELECT count(*) from presentations')->fetchColumn();
$moyNote = $pdo->query('SELECT round(avg(note),2) from presentations')->fetchColumn();

$mNoteSj = $pdo->query('SELECT s.titre , round(avg(p.note),2) as note_moyenne from  sujets as s 
join presentations as p on s.id = p.sujet_id group by s.titre')->fetchAll();
$top3 = $pdo->query('SELECT a.nom, a.prenom, ROUND(AVG(p.note), 2) AS moyenne
    FROM apprenants AS a JOIN presentations AS p ON a.id = p.apprenant_id
    GROUP BY a.id, a.nom, a.prenom ORDER BY moyenne DESC LIMIT 3
')->fetchAll();
$presentationsCategorie = $pdo->query('SELECT s.categorie, COUNT(p.id) AS total
    FROM sujets s LEFT JOIN presentations p ON s.id = p.sujet_id
    GROUP BY s.categorie ')->fetchAll();
$sujet_nonPresente = $pdo->query(' SELECT s.titre , s.difficulte from sujets as s left join
 presentations as p on s.id = p.sujet_id where p.sujet_id is null')->fetchAll();
 $app_nonPresente = $pdo->query('SELECT a.nom, a.prenom, COUNT(p.id) AS presentation FROM apprenants AS a
  left join presentations AS p ON a.id = p.apprenant_id where
   p.id is null GROUP BY a.id, a.nom, a.prenom')->fetchAll();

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
        <h1>Statistiques</h1>
        <p class="subtitle">Le suivi des veilles de la classe en un coup d'œil.</p>
    </div>
</div>

<!-- Chiffres clés -->
<section class="kpis">
    <div class="kpi">
        <div class="kpi-value"><?= $apprenant ?></div>
        <div class="kpi-label">Apprenants</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?= $sujet ?></div>
        <div class="kpi-label">Sujets de veille</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?= $presentation ?></div>
        <div class="kpi-label">Présentations</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?= $moyNote ?></div>
        <div class="kpi-label">Note moyenne / 20</div>
    </div>
</section>

<!-- Statistiques détaillées -->
<div class="grid-2">
    <section class="card">
        <h2>Note moyenne par sujet</h2>
        <ul class="list">
    <?php foreach ($mNoteSj as $note) { ?>
        <li>
            <span><?= htmlspecialchars($note['titre']) ?></span>
            <strong><?= $note['note_moyenne'] ?? 0 ?></strong>
        </li>
    <?php } ?>
</ul>
    </section>

    <section class="card">
        <h2>Top 3 des apprenants</h2>
               <ul class="list">
    <?php for ($i = 0; $i < count($top3); $i++) { ?>
        <li>
            <span>
                <?= $i + 1 ?>.
                <?= htmlspecialchars($top3[$i]['prenom'] . ' ' . $top3[$i]['nom']) ?>
            </span>

            <strong><?= $top3[$i]['moyenne'] ?></strong>
        </li>
    <?php } ?>
</ul>
    </section>

    <section class="card">
        <h2>Présentations par catégorie</h2>

     <ul class="list">
    <?php foreach ($presentationsCategorie as $categorie) { ?>
        <li>
            <span><?= htmlspecialchars($categorie['categorie']) ?></span>
            <strong><?= $categorie['total'] ?></strong>
        </li>
    <?php } ?>
</ul>
    </section>

    <section class="card">
        <h2>Sujets jamais présentés</h2>

<ul class="list">
    <?php foreach ($sujet_nonPresente as $sujet) { ?>
        <li>
            <span><?= htmlspecialchars($sujet['titre']) ?></span>

            <span class="badge badge-<?= $sujet['difficulte'] == 1 ? 'green' : ($sujet['difficulte'] == 2 ? 'amber' : 'red') ?>">
                <?= $sujet['difficulte'] == 1 ? 'Facile' : ($sujet['difficulte'] == 2 ? 'Moyen' : 'Difficile') ?>
            </span>
        </li>
    <?php } ?>
</ul>
    </section>

    <section class="card">
        <h2>Apprenants sans présentation</h2>

<ul class="list">
    <?php foreach ($app_nonPresente as $apprenant) { ?>
        <li>
            <span>
                <?= htmlspecialchars($apprenant['prenom'] . ' ' . $apprenant['nom']) ?>
            </span>

            <span class="badge badge-red">
                0 présentation
            </span>
        </li>
    <?php } ?>
</ul>
    </section>
</div>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
