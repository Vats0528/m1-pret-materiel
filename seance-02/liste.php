<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Prêt de matériel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="liste.php">Équipements</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
                    </li>
                </ul>
            </div>
        </div>
        <button type="button" class="btn btn-outline-secondary btn-sm" id="theme-toggle">
      Mode sombre
    </button>
    </nav>

  <main class="container mt-4">
    <h2>Équipements</h2>
    <table class="table table-striped">
      <thead>
        <tr>
          <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
        </tr>
      </thead>
      <?php foreach ($equipements as $eq): ?>
          <tr>
            <td><?= e($eq['reference']) ?></td>
            <td><?= e($eq['designation']) ?></td>
            <?= $eq['etat'] === 'Disponible' ? '<td><span class="badge bg-success">Disponible</span></td>' 
            : ($eq['etat'] === 'Prêté' ? '<td><span class="badge bg-warning">Prêté</span></td>' 
            : '<td><span class="badge bg-danger">En panne</span></td>') ?>
            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
          </tr>
        <?php endforeach; ?>
      <tbody>
        <tr>
          <td>VP-001</td><td>Vidéoprojecteur</td><td><span class="badge bg-success">Disponible</span></td>
          <td><a href="detail.php" class="btn btn-sm btn-outline-primary">Voir</a></td>
        </tr>
         <tr>
          <td>VP-002</td><td>Vidéoprojecteur</td><td><span class="badge bg-warning">Prêté</span></td>
          <td><a href="detail.php" class="btn btn-sm btn-outline-primary">Voir</a></td>
        </tr>
        <tr>
          <td>VP-003</td><td>Vidéoprojecteur</td><td><span class="badge bg-danger">En panne</span></td>
          <td><a href="detail.php" class="btn btn-sm btn-outline-primary">Voir</a></td>
        </tr>
      </tbody>
    </table>
</main>

  <footer class="container mt-5 border top pt-3 text-center text-muted">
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