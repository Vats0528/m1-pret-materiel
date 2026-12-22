<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$equipement = false;
$prets = [];

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmt->execute([$id]);
    $equipement = $stmt->fetch();
}

if ($equipement) {
    $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
    $stmt->execute([$id]);
    $prets = $stmt->fetchAll();
} else {
    http_response_code(404);
}

function dateFr(string $date): string
{
    return date('d/m/Y', strtotime($date));
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Détail | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

  <nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php">Prêt de matériel</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="index.php">Accueil</a></li>
          <li class="nav-item"><a class="nav-link" href="liste.php">Équipements</a></li>
          <li class="nav-item"><a class="nav-link" href="formulaire.php">Nouveau prêt</a></li>
        </ul>
      </div>
    </div>
    <button type="button" class="btn btn-outline-secondary btn-sm me-2" id="theme-toggle">
      Mode sombre
    </button>
  </nav>

  <main class="container my-4">

    <p><a href="liste.php">← Retour à la liste</a></p>

    <?php if (!$equipement): ?>
    <div class="alert alert-warning" role="alert">Équipement introuvable.</div>
    <?php else: ?>
    <div class="card mb-4">
      <div class="card-body">
        <h2 class="card-title">
          <?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?>
          <span class="badge rounded-pill <?= $equipement['etat'] === 'Disponible' ? 'text-bg-success' : 'text-bg-secondary' ?>">
            <?= e($equipement['etat']) ?>
          </span>
        </h2>
        <p class="card-text">
          <?= e($equipement['salle'] ?? '') ?> · acheté en <?= e((string) ($equipement['annee_achat'] ?? '')) ?>
        </p>
        <?php if ($equipement['etat'] === 'Disponible'): ?>
        <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>" class="btn btn-primary">Emprunter</a>
        <?php endif; ?>
      </div>
    </div>

    <h3 class="h5">Historique des prêts</h3>
    <?php if (!$prets): ?>
    <p class="text-muted">Aucun prêt enregistré.</p>
    <?php else: ?>
    <ul class="list-group">
      <?php foreach ($prets as $pret): ?>
      <li class="list-group-item">
        <?= e($pret['emprunteur']) ?> · <?= e(dateFr($pret['date_sortie'])) ?> → <?= e(dateFr($pret['date_retour_prevue'])) ?>
        <?php if (!empty($pret['date_retour_effective'])): ?>
        <span class="text-muted">(rendu le <?= e(dateFr($pret['date_retour_effective'])) ?>)</span>
        <?php endif; ?>
      </li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
    <?php endif; ?>

  </main>

  <footer class="container mt-5 border-top pt-3 text-center text-muted">
    <small>© 2026 ITUniversity</small>
  </footer>
<script>
  const toggleBtn = document.getElementById('theme-toggle');
  const html = document.documentElement;

  if (html.getAttribute('data-bs-theme') === 'dark') {
    toggleBtn.textContent = 'Mode clair';
  }

  toggleBtn.addEventListener('click', () => {
    const current = html.getAttribute('data-bs-theme');
    const next = current === 'dark' ? 'light' : 'dark';
    html.setAttribute('data-bs-theme', next);
    toggleBtn.textContent = next === 'dark' ? 'Mode clair' : 'Mode sombre';
  });
</script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>