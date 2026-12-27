<?php 
require __DIR__ . '/../mysql/cnx.php';
$sql = $pdo->query('select s.id as sujet_id, f.nom_complet , s.titre, s.categorie, s.difficulte 
from formateurs as f right join sujets as s on f.id = s.formateur_id ;'
)->fetchAll() ;
$difficulte= [1 => 'Facile', 2 => 'Moyen' , 3 => 'Difficile'];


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
        <h1>Sujets de veille</h1>
        <p class="subtitle">Les sujets proposés par l'équipe pédagogique.</p>
    </div>
    <a class="btn" href="../sujets/create.php">+ Ajouter un sujet</a>
</div>

<!-- Message de succès -->
<?php if (isset($_GET['succes']) && $_GET['succes'] == 'ajout'): ?>
    <div class="alert alert-success">
        Le sujet a bien été enregistré.
    </div>
<?php endif; ?>

<?php if (isset($_GET['succes']) && $_GET['succes'] == 'modification'): ?>
    <div class="alert alert-success">
        Le sujet a bien été modifié.
    </div>
<?php endif; ?>

<?php if (isset($_GET['succes']) && $_GET['succes'] == 'suppression'): ?>
    <div class="alert alert-success">
        Le sujet a bien été supprimé.
    </div>
<?php endif; ?>

<!-- Message d'erreur -->
<?php if (isset($_GET['error']) && $_GET['error'] == 'restrict') { ?>
    <div class="alert alert-error">Ce sujet a déjà été présenté : il ne peut pas être supprimé.</div>
<?php } ?>

<!-- Tableau des sujets -->
 <?php if(count($sql)=== 0) : ?>
    <tr><td colspan="4" class="empty">Aucun sujet pour le moment.</td></tr>
    <?php endif; ?>


    <section class="card table-wrap">
    <table>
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
            <?php foreach ($sql as $sujet): ?>
            <tr>
                <td><?= htmlspecialchars($sujet['titre']) ?></td>
                <td><span class="badge"><?= htmlspecialchars($sujet['categorie']) ?></span></td>
                <td><span class="badge badge-green"><?= $difficulte[$sujet['difficulte']] ?></span></td>
                <td><?= htmlspecialchars($sujet['nom_complet']?? '') ?></td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="edit.php?id=<?= $sujet['sujet_id'] ?>">Modifier</a>
                    <form method="post" action="delet.php">
                        <input type="hidden" name="id" value="<?= $sujet['sujet_id'] ?>">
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