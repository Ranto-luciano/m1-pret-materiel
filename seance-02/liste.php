<?php
require __DIR__ . '/inc/db.php';
$pdo = connecter();

$q    = trim($_GET['q'] ?? '');
$etat = $_GET['etat'] ?? '';

$etatsAutorises = ['Disponible', 'Prêté', 'En panne'];
if (!in_array($etat, $etatsAutorises, true)) {
  $etat = '';
}

$sql    = 'SELECT * FROM equipements WHERE 1=1';
$params = [];

if ($q !== '') {
  $sql .= ' AND designation LIKE ?';
  $params[] = '%' . $q . '%';
}

if ($etat !== '') {
  $sql .= ' AND etat = ?';
  $params[] = $etat;
}

$sql .= ' ORDER BY reference';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$equipements = $stmt->fetchAll();

require __DIR__ . '/inc/header.php';
?>

<h2 class="mb-3">Équipements</h2>

<form method="get" action="liste.php" class="row g-2 mb-3">
  <div class="col-md-5">
    <input type="text" class="form-control" name="q"
      value="<?= e($q) ?>" placeholder="Rechercher une désignation...">
  </div>
  <div class="col-md-4">
    <select class="form-select" name="etat">
      <option value="">Tous les états</option>
      <?php foreach ($etatsAutorises as $e): ?>
        <option value="<?= e($e) ?>" <?= ($etat === $e) ? 'selected' : '' ?>>
          <?= e($e) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-3">
    <button class="btn btn-outline-secondary w-100" type="submit">Rechercher</button>
  </div>
</form>

<?php if (empty($equipements)): ?>
  <p class="text-muted">Aucun équipement ne correspond à votre recherche.</p>
<?php else: ?>
  <div class="table-responsive">
    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle">
        <thead>
          <tr>
            <th scope="col">Référence</th>
            <th scope="col">Désignation</th>
            <th scope="col">État</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($equipements as $eq): ?>
            <tr>
              <td><?= e($eq['reference']) ?></td>
              <td><?= e($eq['designation']) ?></td>
              <td><?= e($eq['etat']) ?></td>
              <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>

  <?php require __DIR__ . '/inc/footer.php'; ?>