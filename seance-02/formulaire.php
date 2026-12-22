<?php
require __DIR__ . '/inc/db.php';
$titre = 'Nouveau pret';
require __DIR__ . '/inc/header.php';
$pdo = connecter();

$valeurs = [
    'emprunteur'  => '',
    'email'       => '',
    'equipement'  => is_string($_GET['equipement'] ?? null) ? $_GET['equipement'] : '',
    'date_sortie' => '',
    'date_retour' => '',
    'remarques'   => '',
];
$erreurs = [];

function dateValide(string $texte): bool
{
    $d = DateTime::createFromFormat('!Y-m-d', $texte);
    return $d !== false && $d->format('Y-m-d') === $texte;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($valeurs) as $champ) {
        $v = $_POST[$champ] ?? '';
        $valeurs[$champ] = is_string($v) ? trim($v) : '';
    }

    if ($valeurs['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }

    $sortieOk = dateValide($valeurs['date_sortie']);
    $retourOk = dateValide($valeurs['date_retour']);
    if (!$sortieOk) {
        $erreurs[] = 'La date de sortie est obligatoire et doit être valide.';
    }
    if (!$retourOk) {
        $erreurs[] = 'La date de retour prévu est obligatoire et doit être valide.';
    }
    // Au format AAAA-MM-JJ, l'ordre des textes est l'ordre des dates
    if ($sortieOk && $retourOk && $valeurs['date_retour'] < $valeurs['date_sortie']) {
        $erreurs[] = 'Le retour prévu ne peut pas précéder la date de sortie.';
    }

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM equipements WHERE id = ? AND etat = 'Disponible'");
    $stmt->execute([$valeurs['equipement']]);
    if ((int) $stmt->fetchColumn() === 0) {
        $erreurs[] = "L'équipement choisi n'est pas disponible.";
    }

    if (!$erreurs) {
        try {
            $pdo->beginTransaction();

            // La condition sur l'état empêche de prêter deux fois le même équipement
            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'");
            $stmt->execute([$valeurs['equipement']]);

            if ($stmt->rowCount() !== 1) {
                $pdo->rollBack();
                $erreurs[] = "L'équipement vient d'être prêté à quelqu'un d'autre.";
            } else {
                $stmt = $pdo->prepare(
                    'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                     VALUES (?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([
                    $valeurs['equipement'],
                    $valeurs['emprunteur'],
                    $valeurs['email'],
                    $valeurs['date_sortie'],
                    $valeurs['date_retour'],
                    $valeurs['remarques'],
                ]);
                $pdo->commit();
                header('Location: detail.php?id='. urlencode($valeurs['equipement']));
                exit;
            }
        } catch (PDOException $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log($ex->getMessage());
            $erreurs[] = "L'enregistrement a échoué. Veuillez réessayer.";
        }
    }
}

$equipements = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();
?>


  <main class="container my-4">
    <h2>Nouveau prêt</h2>

    <?php if ($erreurs): ?>
    <div class="alert alert-danger" role="alert">
      <ul class="mb-0">
        <?php foreach ($erreurs as $erreur): ?>
        <li><?= e($erreur) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>

    <form action="formulaire.php" method="post">

      <div class="mb-3">
        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
        <input type="text" class="form-control" id="emprunteur" name="emprunteur" value="<?= e($valeurs['emprunteur']) ?>" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" class="form-control" id="email" name="email" value="<?= e($valeurs['email']) ?>" required>
      </div>

      <div class="mb-3">
        <label for="equipement" class="form-label">Équipement</label>
        <select class="form-select" id="equipement" name="equipement">
          <?php foreach ($equipements as $eq): ?>
          <option value="<?= e((string) $eq['id']) ?>" <?= (string) $eq['id'] === $valeurs['equipement'] ? 'selected' : '' ?>>
            <?= e($eq['designation']) ?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label for="date_sortie" class="form-label">Date de sortie</label>
          <input type="date" class="form-control" id="date_sortie" name="date_sortie" value="<?= e($valeurs['date_sortie']) ?>" required>
        </div>
        <div class="col-md-6">
          <label for="date_retour" class="form-label">Retour prévu</label>
          <input type="date" class="form-control" id="date_retour" name="date_retour" value="<?= e($valeurs['date_retour']) ?>" required>
        </div>
      </div>

      <div class="mb-3">
        <label for="remarques" class="form-label">Remarques</label>
        <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($valeurs['remarques']) ?></textarea>
      </div>

      <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>

    </form>
  </main>

  <?php require __DIR__ . '/inc/footer.php'; ?>
</body>
</html>