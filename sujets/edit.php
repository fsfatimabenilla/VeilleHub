<?php
require __DIR__ . '/../mysql/cnx.php';
$id = (int) $_GET['id'];
$formateur = $pdo->query('SELECT id, nom_complet FROM formateurs')->fetchAll();

$sujets = $pdo->query("SELECT * FROM sujets WHERE id = $id")->fetch();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre = $_POST['titre'];
    $categorie = $_POST['categorie'];
    $difficulte = $_POST['difficulte'];
    $formateur_id = $_POST['formateur_id'];
    $description = $_POST['description'];

    if ($formateur_id == '') {
        $formateur_id = 'NULL';
    }
    $pdo->query("UPDATE sujets SET
        titre = '$titre',
        categorie = '$categorie',
        difficulte = '$difficulte',
        formateur_id = $formateur_id,
        description = '$description'
        WHERE id = $id ");
        

    header('Location: index.php?succes=ajout');
    exit;
}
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
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <li>La difficulté doit être 1, 2 ou 3.</li>
    </ul>
</div>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="edit.php?id=<?= $id ?>" novalidate>
        <input type="hidden" name="id" value="<?= $id ?>">

        <div>
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" value="<?= htmlspecialchars($sujets['titre']) ?>">
        </div>

        <div class="form-row">
            <div>
                <label for="categorie">Catégorie</label>
                <select id="categorie" name="categorie">
                    <option value="front" <?= $sujets['categorie'] == 'front' ? 'selected' : '' ?>>Frontend</option>
                    <option value="back" <?= $sujets['categorie'] == 'back' ? 'selected' : '' ?>>Backend</option>
                    <option value="bdd" <?= $sujets['categorie'] == 'bdd' ? 'selected' : '' ?>>Base de données</option>
                    <option value="outils" <?= $sujets['categorie'] == 'outils' ? 'selected' : '' ?>>Outils</option>
                    <option value="soft_skills" <?= $sujets['categorie'] == 'soft_skills'  ? 'selected' : '' ?>>Soft skills</option>
                </select>
            </div>
            <div>
                <label for="difficulte">Difficulté</label>
                <select id="difficulte" name="difficulte">
                    <option value="1" <?= $sujets['difficulte'] == 1 ? 'selected' : '' ?> >1 · Facile</option>
                    <option value="2" <?= $sujets['difficulte'] == 2 ? 'selected' : '' ?>>2 · Moyen</option>
                    <option value="3" <?= $sujets['difficulte'] == 3 ? 'selected' : '' ?>>3 · Difficile</option>
                </select>
            </div>
        </div>

        <div>
            <label for="formateur_id">Proposé par</label>
            <select id="formateur_id" name="formateur_id">
                 <option value="" <?= $sujets['formateur_id'] == null ? 'selected' : '' ?>>Aucun formateur</option>
                <?php foreach($formateur as $f): ?>
                  <option value="<?= $f['id'] ?>" <?= $sujets['formateur_id'] == $f['id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($f['nom_complet']) ?>
                  </option>
                 <?php endforeach; ?>
            </select>
        </div>

       <div>
            <label for="description">
                    Description <span class="hint">(facultatif)</span>
                </label>
                <textarea id="description" name="description"><?= htmlspecialchars($sujets['description'] ?? '') ?></textarea>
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
