<?php
require __DIR__ . '/../mysql/cnx.php';
$apprenant = $pdo->query('SELECT a.id as apprenants_id , a.nom , a.prenom , a.email , a.nom_classe FROM apprenants as a')
->fetchAll();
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
        <h1>Apprenants</h1>
        <p class="subtitle">Les apprenants de la classe.</p>
    </div>
    <a class="btn" href="../apprenants/create.php">+ Ajouter un apprenant</a>
</div>

<!-- Message de succès -->
  <?php if (isset($_GET['succes']) && $_GET['succes'] == 'ajout') { ?>
<div class="alert alert-success">L'apprenant a bien été enregistré.</div>
<?php } ?>

<?php if (isset($_GET['succes']) && $_GET['succes'] == 'modification'): ?>
    <div class="alert alert-success">
        L'apprenant a bien été modifié.
    </div>
<?php endif; ?>

<?php if (isset($_GET['succes']) && $_GET['succes'] == 'suppression'): ?>
    <div class="alert alert-success">
      L'apprenant a bien été supprimé.
    </div>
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
            <?php foreach($apprenant as $ap): ?>
            <tr>
                <td><?= htmlspecialchars($ap['prenom']) ?></td>
                <td><?=htmlspecialchars($ap['nom']) ?></td>
                <td><?= htmlspecialchars($ap['email']) ?></td>
                <td><span class="badge"><?= htmlspecialchars($ap['nom_classe']) ?></span></td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="../apprenants/edit.php?id=<?= $ap['apprenants_id'] ?>">Modifier</a>
                    <form method="post" action="delet.php">
                        <input type="hidden" name="id" value="<?= $ap['apprenants_id'] ?>">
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
