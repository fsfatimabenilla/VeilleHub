<?php
require __DIR__ . '/../mysql/cnx.php';

$id = (int) $_GET['id'];

$apprenant = $pdo->query("SELECT * FROM apprenants WHERE id = $id")->fetch();

if (!$apprenant) {
    die('Apprenant introuvable.');
}
$erreurs = [];
$nom = $apprenant['nom'];
$prenom = $apprenant['prenom'];
$email = $apprenant['email'];
$nom_classe = $apprenant['nom_classe'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $nom_classe = trim($_POST['nom_classe']);

    if ($nom === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }
    if ($prenom === '') {
        $erreurs[] = 'Le prénom est obligatoire.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'L’adresse email est invalide.';
    }

    $emailSQL = $pdo->quote($email);

    $existe = $pdo->query("SELECT id FROM apprenants
        WHERE email = $emailSQL AND id != $id")->fetch();

    if ($existe) {
        $erreurs[] = 'Cet email est déjà utilisé.';
    }

    if (count($erreurs) === 0) {

        $nomSQL = $pdo->quote($nom);
        $prenomSQL = $pdo->quote($prenom);
        $classeSQL = $pdo->quote($nom_classe);

        $pdo->exec("UPDATE apprenants SET
            nom = $nomSQL,
            prenom = $prenomSQL,
            email = $emailSQL,
            nom_classe = $classeSQL
            WHERE id = $id");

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
    <title>Modifier un apprenant · VeilleHub</title>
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
            <h1>Modifier un apprenant</h1>
            <p class="subtitle">Mettre à jour les informations de l'apprenant.</p>
        </div>

        <a class="btn btn-light" href="../apprenants/index.php">
            ← Retour à la liste
        </a>
    </div>

    <?php if (count($erreurs) > 0): ?>
    <div class="alert alert-error">
        Merci de corriger les erreurs suivantes :
        <ul>
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= htmlspecialchars($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

    <!-- Formulaire -->
    <section class="card">

        <form class="form" method="post" action="edit.php?id=<?= $id ?>" novalidate>

            <input type="hidden" name="id" value="<?= $id ?>">

            <div class="form-row">

                <div>
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom"
                        value="<?= htmlspecialchars($apprenant['nom']) ?>">
                </div>

                <div>
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom"
                        value="<?= htmlspecialchars($apprenant['prenom']) ?>">
                </div>

            </div>

            <div>
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                    value="<?= htmlspecialchars($apprenant['email']) ?>">
            </div>

            <div>
                <label for="nom_classe">Classe</label>
                <input type="text" id="nom_classe" name="nom_classe"
                    value="<?= htmlspecialchars($apprenant['nom_classe'] ?? '') ?>">
            </div>

            <div class="form-actions">
                <button class="btn" type="submit">
                    Enregistrer les modifications
                </button>

                <a class="btn btn-light" href="index.php">
                    Annuler
                </a>
            </div>

        </form>

    </section>

</main>

<!-- Pied de page -->
<footer class="footer">
    VeilleHub · gestion des veilles de la classe
</footer>

</body>
</html>
