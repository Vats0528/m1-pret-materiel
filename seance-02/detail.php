<?php
require __DIR__ . '/inc/db.php';
$titre = 'Details';
require __DIR__ . '/inc/header.php';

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

  <?php require __DIR__ . '/inc/footer.php'; ?>
</body>
</html>