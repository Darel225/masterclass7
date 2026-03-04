<?php 
include "config.php";
include "header.php"; 

// Stats
$total = $conn->query("SELECT COUNT(*) as c FROM etudiants")->fetch_assoc()['c'];
$avg_age = $conn->query("SELECT AVG(age) as a FROM etudiants")->fetch_assoc()['a'];
?>

<div class="page-header">
    <h1>Tableau de <span>bord</span></h1>
    <p>Gérez vos étudiants facilement et efficacement.</p>
</div>

<div class="stats-row">
    <div class="stat-card">
        <div class="stat-label">Total étudiants</div>
        <div class="stat-value purple"><?= $total ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Âge moyen</div>
        <div class="stat-value green"><?= $total > 0 ? round($avg_age, 1) : '—' ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Statut</div>
        <div class="stat-value" style="font-size:1.1rem; color:#43e97b; margin-top:8px;">● Actif</div>
    </div>
</div>

<?php if(isset($_SESSION['message'])): ?>
<div class="alert-custom alert-success">
    ✓ <?= htmlspecialchars($_SESSION['message']) ?>
</div>
<?php unset($_SESSION['message']); endif; ?>

<div class="card-dark">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.5rem;">
        <div>
            <div style="font-family:'Syne',sans-serif; font-weight:700; font-size:1rem; color:#fff;">Liste des étudiants</div>
            <div style="font-size:0.8rem; color:var(--text-muted); margin-top:2px;"><?= $total ?> enregistrement<?= $total > 1 ? 's' : '' ?></div>
        </div>
        <a href="ajouter.php" class="btn-primary-custom">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Ajouter
        </a>
    </div>

    <?php
    $stmt = $conn->prepare("SELECT * FROM etudiants ORDER BY id DESC");
    $stmt->execute();
    $result = $stmt->get_result();
    ?>

    <?php if($result->num_rows === 0): ?>
    <div class="empty-state">
        <div class="empty-icon">🎓</div>
        <div style="font-family:'Syne',sans-serif; font-weight:700; font-size:1rem; color:var(--text);">Aucun étudiant</div>
        <div style="font-size:0.85rem; margin-top:6px;">Commencez par en ajouter un.</div>
    </div>
    <?php else: ?>
    <div style="overflow-x:auto;">
    <table class="table-dark-custom">
        <thead>
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Âge</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><span class="id-badge"><?= $row['id'] ?></span></td>
            <td><span class="name-cell"><?= htmlspecialchars($row['nom']) ?></span></td>
            <td><span class="email-cell"><?= htmlspecialchars($row['email']) ?></span></td>
            <td><span class="age-pill"><?= $row['age'] ?> ans</span></td>
            <td>
                <div style="display:flex; gap:8px;">
                    <a href="modifier.php?id=<?= $row['id'] ?>" class="btn-edit">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        Modifier
                    </a>
                    <a href="supprimer.php?id=<?= $row['id'] ?>" 
                       onclick="return confirm('Supprimer cet étudiant ?')" 
                       class="btn-delete">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                        Supprimer
                    </a>
                </div>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    </div>
    <?php endif; ?>
</div>

<?php include "footer.php"; ?>