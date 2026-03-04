<?php
include "config.php";
include "header.php";

$error = null;

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom   = trim($_POST['nom']);
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $age   = filter_input(INPUT_POST, 'age', FILTER_VALIDATE_INT);

    if($nom && $email && $age) {
        $stmt = $conn->prepare("INSERT INTO etudiants (nom,email,age) VALUES (?,?,?)");
        $stmt->bind_param("ssi", $nom, $email, $age);
        $stmt->execute();

        $_SESSION['message'] = "Étudiant ajouté avec succès.";
        header("Location: index.php");
        exit;
    } else {
        $error = "Veuillez remplir correctement tous les champs.";
    }
}
?>

<div class="page-header">
    <h1>Ajouter un <span>étudiant</span></h1>
    <p>Renseignez les informations du nouvel étudiant.</p>
</div>

<?php if($error): ?>
<div class="alert-custom alert-danger">✕ <?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card-dark" style="max-width: 600px;">

    <form method="POST" novalidate>

        <div class="form-group">
            <label class="form-label-custom">Nom complet</label>
            <input type="text" name="nom" class="form-control-custom"
                   placeholder="Ex: Marie Dupont"
                   value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label class="form-label-custom">Adresse email</label>
            <input type="email" name="email" class="form-control-custom"
                   placeholder="exemple@email.com"
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label class="form-label-custom">Âge</label>
            <input type="number" name="age" class="form-control-custom"
                   placeholder="Ex: 22" min="1" max="120"
                   value="<?= htmlspecialchars($_POST['age'] ?? '') ?>" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary-custom">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Enregistrer
            </button>
            <a href="index.php" class="btn-ghost">
                ← Retour
            </a>
        </div>

    </form>
</div>

<?php include "footer.php"; ?>