<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$erreurs = [];
$valeurs = [
  'emprunteur' => '',
  'email'      => '',
  'equipement' => '',
  'date_sortie' => '',
  'date_retour' => '',
  'remarques'  => '',
];

$stmt = $pdo->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference");
$equipements = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $valeurs['emprunteur']  = trim($_POST['emprunteur'] ?? '');
  $valeurs['email']       = trim($_POST['email'] ?? '');
  $valeurs['equipement']  = $_POST['equipement'] ?? '';
  $valeurs['date_sortie'] = $_POST['date_sortie'] ?? '';
  $valeurs['date_retour'] = $_POST['date_retour'] ?? '';
  $valeurs['remarques']   = trim($_POST['remarques'] ?? '');

  if ($valeurs['emprunteur'] === '') {
    $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
  }
  if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
    $erreurs[] = "L'adresse e-mail n'est pas valide.";
  }
  if ($valeurs['date_sortie'] === '') {
    $erreurs[] = "La date de sortie est obligatoire.";
  }
  if ($valeurs['date_retour'] === '') {
    $erreurs[] = "La date de retour est obligatoire.";
  }
  if (
    $valeurs['date_sortie'] !== '' && $valeurs['date_retour'] !== ''
    && $valeurs['date_retour'] < $valeurs['date_sortie']
  ) {
    $erreurs[] = "La date de retour ne peut pas être avant la date de sortie.";
  }

  $stmt = $pdo->prepare("SELECT id FROM equipements WHERE id = ? AND etat = 'Disponible'");
  $stmt->execute([$valeurs['equipement']]);
  $equipementValide = $stmt->fetch();

  if (!$equipementValide) {
    $erreurs[] = "L'équipement choisi n'est pas disponible.";
  }

  if (empty($erreurs)) {
    try {
      $pdo->beginTransaction();

      $stmt = $pdo->prepare("
                INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
      $stmt->execute([
        $valeurs['equipement'],
        $valeurs['emprunteur'],
        $valeurs['email'],
        $valeurs['date_sortie'],
        $valeurs['date_retour'],
        $valeurs['remarques'] ?: null,
      ]);

      $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
      $stmt->execute([$valeurs['equipement']]);

      $pdo->commit();

      header('Location: detail.php?id=' . (int) $valeurs['equipement']);
      exit;
    } catch (Exception $e) {
      $pdo->rollBack();
      $erreurs[] = "Erreur lors de l'enregistrement : " . $e->getMessage();
    }
  }
}

require __DIR__ . '/inc/header.php';
?>

<h2 class="mb-3">Nouveau prêt</h2>

<?php if (!empty($erreurs)): ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach ($erreurs as $err): ?>
        <li><?= e($err) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form action="formulaire.php" method="post">
  <div class="mb-3">
    <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
    <input type="text" class="form-control" id="emprunteur" name="emprunteur"
      value="<?= e($valeurs['emprunteur']) ?>" required>
  </div>

  <div class="mb-3">
    <label for="email" class="form-label">E-mail</label>
    <input type="email" class="form-control" id="email" name="email"
      value="<?= e($valeurs['email']) ?>" required>
  </div>

  <div class="mb-3">
    <label for="equipement" class="form-label">Équipement</label>
    <select class="form-select" id="equipement" name="equipement">
      <?php foreach ($equipements as $eq): ?>
        <option value="<?= (int) $eq['id'] ?>"
          <?= ($valeurs['equipement'] == $eq['id']) ? 'selected' : '' ?>>
          <?= e($eq['reference']) ?> — <?= e($eq['designation']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="row g-3 mb-3">
    <div class="col-md-6">
      <label for="date_sortie" class="form-label">Date de sortie</label>
      <input type="date" class="form-control" id="date_sortie" name="date_sortie"
        value="<?= e($valeurs['date_sortie']) ?>" required>
    </div>
    <div class="col-md-6">
      <label for="date_retour" class="form-label">Retour prévu</label>
      <input type="date" class="form-control" id="date_retour" name="date_retour"
        value="<?= e($valeurs['date_retour']) ?>" required>
    </div>
  </div>

  <div class="mb-3">
    <label for="remarques" class="form-label">Remarques</label>
    <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($valeurs['remarques']) ?></textarea>
  </div>

  <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
</form>
<?php require __DIR__ . '/inc/footer.php'; ?>