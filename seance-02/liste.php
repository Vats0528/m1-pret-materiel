<?php
require __DIR__ . '/inc/db.php';
$titre = 'Listes';
require __DIR__ . '/inc/header.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();

$couleurs = ['Disponible' => 'bg-success', 'Prêté' => 'bg-warning'];
 $q = trim($_GET['q'] ?? '');
$etat = $_GET['etat'] ?? '';
$etats = ['Disponible', 'Prêté', 'En panne'];

$conditions = [];
$params = [];

if ($q !== '') {
    $conditions[] = 'designation LIKE ?';
    $params[] = "%$q%";
}
if (in_array($etat, $etats, true)) {
    $conditions[] = 'etat = ?';
    $params[] = $etat;
}

$sql = 'SELECT * FROM equipements';
if ($conditions) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}
$sql .= ' ORDER BY reference';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$equipements = $stmt->fetchAll();
?>

  <main class="container mt-4">
    <h2>Équipements</h2>
    <form method="get" action="liste.php" class="d-flex gap-2 mb-3">
  <input type="text" name="q" class="form-control" placeholder="Désignation..." value="<?= e($q) ?>">

  <select name="etat" class="form-select w-auto">
    <option value="">Tous les états</option>
    <?php foreach ($etats as $val): ?>
    <option value="<?= e($val) ?>" <?= $etat === $val ? 'selected' : '' ?>><?= e($val) ?></option>
    <?php endforeach; ?>
  </select>

  <button type="submit" class="btn btn-primary">Rechercher</button>
</form>

<?php if (!$equipements): ?>
  <p>Aucun équipement trouvé.</p>
<?php endif; ?>
    <table class="table table-striped">
      <thead>
        <tr>
          <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($equipements as $eq): ?>
        <tr>
          <td><?= e($eq['reference']) ?></td>
          <td><?= e($eq['designation']) ?></td>
          <td><span class="badge <?= $couleurs[$eq['etat']] ?? 'bg-danger' ?>"><?= e($eq['etat']) ?></span></td>
          <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </main>

  <?php require __DIR__ . '/inc/footer.php'; ?>
</body>
</html>
