
<?php
require __DIR__ . '/../mysql/cnx.php';

$id = (int) ($_GET['id'] ?? 0);

$formateur = $pdo->query('SELECT id, nom_complet FROM formateurs')->fetchAll();

$sujets = $pdo->prepare('SELECT * FROM sujets WHERE id = ?');
$sujets->execute([$id]);
$sujets = $sujets->fetch();

if (!$sujets) {
    header('Location: index.php');
    exit;
}

$errors = [];

// Valeurs initiales depuis la base de données
$titre = $sujets['titre'];
$categorie = $sujets['categorie'];
$difficulte = $sujets['difficulte'];
$formateur_id = $sujets['formateur_id'];
$description = $sujets['description'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre = trim($_POST['titre'] ?? '');
    $categorie = $_POST['categorie'] ?? '';
    $difficulte = $_POST['difficulte'] ?? '';
    $formateur_id = $_POST['formateur_id'] ?? '';
    $description = trim($_POST['description'] ?? '');

    // Validation du titre
    if ($titre === '') {
        $errors[] = 'Le titre est obligatoire.';
    }

    // Validation de la catégorie
    $categories = ['front', 'back', 'bdd', 'outils', 'soft_skills'];

    if (!in_array($categorie, $categories, true)) {
        $errors[] = 'Veuillez choisir une catégorie valide.';
    }

    // Validation de la difficulté
    if (!in_array($difficulte, ['1', '2', '3'], true)) {
        $errors[] = 'La difficulté doit être 1, 2 ou 3.';
    }

    // Validation du formateur
    if ($formateur_id === '' || !ctype_digit($formateur_id)) {
        $errors[] = 'Veuillez choisir un formateur.';
    } else {
        $check = $pdo->prepare('SELECT id FROM formateurs WHERE id = ?');
        $check->execute([$formateur_id]);

        if (!$check->fetch()) {
            $errors[] = 'Le formateur sélectionné n’existe pas.';
        }
    }

    // Modification si aucune erreur
    if (empty($errors)) {

        $sql = $pdo->prepare("
            UPDATE sujets SET
                titre = ?,
                categorie = ?,
                difficulte = ?,
                formateur_id = ?,
                description = ?
            WHERE id = ?
        ");

        $sql->execute([
            $titre,
            $categorie,
            $difficulte,
            $formateur_id,
            $description,
            $id
        ]);

        header('Location: index.php?succes=modification');
        exit;
    }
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
<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        Merci de corriger les erreurs suivantes :
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>


<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="edit.php?id=<?= $id ?>" novalidate>
        <input type="hidden" name="id" value="<?= $id ?>">

        <div>
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" value="<?= htmlspecialchars($titre) ?>">

        <div class="form-row">
            <div>
                <label for="categorie">Catégorie</label>
                <select id="categorie" name="categorie">
                    <option value="front" <?= $categorie == 'front' ? 'selected' : '' ?>>Frontend</option>
                    <option value="back" <?= $categorie == 'back' ? 'selected' : '' ?>>Backend</option>
                    <option value="bdd" <?= $categorie == 'bdd' ? 'selected' : '' ?>>Base de données</option>
                    <option value="outils" <?= $categorie == 'outils' ? 'selected' : '' ?>>Outils</option>
                    <option value="soft_skills" <?= $categorie == 'soft_skills' ? 'selected' : '' ?>>Soft skills</option>
                </select>
            </div>
            <div>
                <label for="difficulte">Difficulté</label>
                <select id="difficulte" name="difficulte">
                    <option value="1" <?= $difficulte == 1 ? 'selected' : '' ?>>1 · Facile</option>
                    <option value="2" <?= $difficulte == 2 ? 'selected' : '' ?>>2 · Moyen</option>
                    <option value="3" <?= $difficulte == 3 ? 'selected' : '' ?>>3 · Difficile</option>
                </select>
            </div>
        </div>

        <div>
            <label for="formateur_id">Proposé par</label>
            <select id="formateur_id" name="formateur_id">
    <option value="">— Choisir un formateur —</option>
    <?php foreach ($formateur as $f): ?>
        <option value="<?= $f['id'] ?>"
            <?= $formateur_id == $f['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($f['nom_complet']) ?>
        </option>
    <?php endforeach; ?>
</select>
        </div>

       <div>
            <label for="description">
                    Description <span class="hint">(facultatif)</span>
                </label>
               <textarea id="description" name="description"><?= htmlspecialchars($description) ?></textarea>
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
