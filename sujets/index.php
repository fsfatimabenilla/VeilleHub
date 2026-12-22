<?php 
require __DIR__ . '/../mysql/cnx.php';
$sql = $pdo->query('select f.nom_complet , s.titre, s.categorie, s.difficulte 
from formateurs as f join sujets as s on f.id = formateur_id ;'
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
<div class="alert alert-success">Le sujet a bien été enregistré.</div>

<!-- Message d'erreur -->
<div class="alert alert-error">Ce sujet a déjà été présenté : il ne peut pas être supprimé.</div>

<!-- Tableau des sujets -->
 <?php if(count($sql)=== 0) : ?>
    <tr><td colspan="4" class="empty">Aucun sujet pour le moment.</td></tr>
    <?php endif; ?>

    <?php foreach ($sql as $sujet): ?>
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
            <tr>
                <td><?= htmlspecialchars($sujet['categorie']) ?></td>
                <td><span class="badge"><?= htmlspecialchars($sujet['titre']) ?></span></td>
                <td><span class="badge badge-green"><?= $difficulte[$sujet['difficulte']] ?></span></td>
                <td><?= htmlspecialchars($sujet['nom_complet']) ?></td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="../sujets/edit.php?id=1">Modifier</a>
                    <form method="post" action="#">
                        <input type="hidden" name="id" value="1">
                        <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        </tbody>
    </table>
</section>
<?php endforeach; ?>
</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>