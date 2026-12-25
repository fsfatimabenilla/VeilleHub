
<?php
require __DIR__ . '/../mysql/cnx.php';

$id = (int) $_GET['id'];

$presentation = $pdo->query("
    SELECT presentations.*,
           apprenants.nom,
           apprenants.prenom,
           sujets.titre
    FROM presentations
    INNER JOIN apprenants
        ON presentations.apprenant_id = apprenants.id
    INNER JOIN sujets
        ON presentations.sujet_id = sujets.id
    WHERE presentations.id = $id
")->fetch(PDO::FETCH_ASSOC);

if (!$presentation) {
    header('Location: index.php');
    exit;
}

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $note = $_POST['note'];
    $feedback = $_POST['feedback'];

    if ($note === '' || !is_numeric($note) || $note < 0 || $note > 20) {
        $erreurs[] = "La note doit être un nombre entre 0 et 20.";
    }

    if (empty($erreurs)) {

        $sql = "UPDATE presentations
                SET note = :note, feedback = :feedback
                WHERE id = :id";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':note' => $note,
            ':feedback' => $feedback,
            ':id' => $id
        ]);

        header('Location: index.php?succes=note');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noter une présentation · VeilleHub</title>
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
            <a href="index.php">Présentations</a>
        </nav>
    </div>
</header>

<main class="container">

    <!-- Titre de la page -->
    <div class="page-head">
        <div>
            <h1>Noter une présentation</h1>
            <p class="subtitle">
                Saisir la note sur 20 et un feedback pour l'apprenant.
            </p>
        </div>

        <a class="btn btn-light" href="index.php">
            ← Retour à la liste
        </a>
    </div>

    <!-- Message d'erreur -->
    <?php if (!empty($erreurs)) { ?>
        <div class="alert alert-error">
            Merci de corriger les erreurs suivantes :
            <ul>
                <?php foreach ($erreurs as $erreur) { ?>
                    <li><?= htmlspecialchars($erreur) ?></li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>

    <!-- Formulaire -->
    <section class="card">

        <form class="form" method="POST" action="" novalidate>

            <input type="hidden" name="id"
                   value="<?= $presentation['id'] ?>">

            <div class="form-row">

                <div>
                    <label>Apprenant</label>
                    <div class="readonly">
                        <?= htmlspecialchars($presentation['prenom'] . ' ' . $presentation['nom']) ?>
                    </div>
                </div>

                <div>
                    <label>Sujet</label>
                    <div class="readonly">
                        <?= htmlspecialchars($presentation['titre']) ?>
                    </div>
                </div>

            </div>

            <div>
                <label>Date</label>
                <div class="readonly">
                    <?= htmlspecialchars($presentation['date_presentation']) ?>
                </div>
            </div>

            <div>
                <label for="note">
                    Note <span class="hint">(sur 20)</span>
                </label>

                <input
                    type="number"
                    id="note"
                    name="note"
                    value="<?= htmlspecialchars($_POST['note'] ?? $presentation['note'] ?? '') ?>"
                    min="0"
                    max="20"
                    step="0.5"
                    placeholder="Ex. 15.5"
                >
            </div>

            <div>
                <label for="feedback">Feedback</label>

                <textarea
                    id="feedback"
                    name="feedback"
                    placeholder="Points forts, points à améliorer…"
                ><?= htmlspecialchars($_POST['feedback'] ?? $presentation['feedback'] ?? '') ?></textarea>
            </div>

            <div class="form-actions">

                <button class="btn" type="submit">
                    Enregistrer la note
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
