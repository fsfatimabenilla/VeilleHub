<?php
require __DIR__ . '/../mysql/cnx.php';

$id = (int) $_GET['id'];

$apprenant = $pdo->query("SELECT * FROM apprenants WHERE id = $id")->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $nom_classe = $_POST['nom_classe'];

    $pdo->query("UPDATE apprenants SET
        nom = '$nom',
        prenom = '$prenom',
        email = '$email',
        nom_classe = '$nom_classe'
        WHERE id = $id");

     header('Location: index.php?succes=ajout');
    exit ;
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
