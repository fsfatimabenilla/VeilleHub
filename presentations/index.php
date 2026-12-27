<?php
require __DIR__ . '/../mysql/cnx.php';
$sql = "SELECT presentations.id, presentations.date_presentation, presentations.note, presentations.feedback, apprenants.nom, apprenants.prenom, sujets.titre
        FROM presentations INNER JOIN apprenants ON presentations.apprenant_id = apprenants.id
        INNER JOIN sujets ON presentations.sujet_id = sujets.id ORDER BY presentations.date_presentation DESC";

$stmt = $pdo->query($sql);
$presentations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Présentations · VeilleHub</title>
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
        <h1>Présentations</h1>
        <p class="subtitle">Qui présente quelle veille, quand, et avec quelle note.</p>
    </div>
    <a class="btn" href="../presentations/create.php">+ Planifier une présentation</a>
</div>

<!-- Message de succès -->
  <?php if (isset($_GET['succes']) && $_GET['succes'] == 'ajout') { ?>
<div class="alert alert-success">La présentation a bien été enregistrée.</div>
<?php } ?>
<?php if (isset($_GET['succes']) && $_GET['succes'] == 'note'): ?>
    <div class="alert alert-success">
        La présentation a noté.
    </div>
<?php endif; ?>

<?php if (isset($_GET['succes']) && $_GET['succes'] == 'suppression'): ?>
    <div class="alert alert-success">
        La présentation a bien été supprimé.
    </div>
<?php endif; ?>

<!-- Tableau des présentations -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Apprenant</th>
                <th>Sujet</th>
                <th>Note</th>
                <th>Feedback</th>
                <th>Actions</th>
            </tr>
        </thead>
        
<tbody>
    <?php foreach ($presentations as $presentation) { ?>
        <tr>
            <td>
                <?= htmlspecialchars($presentation['date_presentation']) ?>
            </td>

            <td>
                <?= htmlspecialchars($presentation['prenom'] . ' ' . $presentation['nom']) ?>
            </td>

            <td>
                <?= htmlspecialchars($presentation['titre']) ?>
            </td>

            <td>
                <?php if ($presentation['note'] !== null) { ?>
                    <span class="badge badge-green">
                        <?= htmlspecialchars($presentation['note']) ?> / 20
                    </span>
                <?php } else { ?>
                    <span class="badge badge-amber">Pas encore notée</span>
                <?php } ?>
            </td>

            <td>
                <?= htmlspecialchars($presentation['feedback'] ?? '—') ?>
            </td>

            <td class="actions">
                <a class="btn btn-light btn-sm"
                   href="edit.php?id=<?= $presentation['id'] ?>">
                    Noter
                </a>

                <form method="POST" action="delete.php">
                    <input type="hidden" name="id" value="<?= $presentation['id'] ?>">
                    <button class="btn btn-danger btn-sm" type="submit">
                        Supprimer
                    </button>
                </form>
            </td>
        </tr>
    <?php } ?>
</tbody>

    </table>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
