<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
$stmt->execute([$id]);
$eq = $stmt->fetch();

if (!$eq) {
  http_response_code(404);
  echo "<h1>404 — Équipement introuvable</h1>";
  echo '<p><a href="liste.php">Retour à la liste</a></p>';
  exit;
}

$stmt = $pdo->prepare('
    SELECT * FROM prets
    WHERE equipement_id = ?
    ORDER BY date_sortie DESC
');
$stmt->execute([$id]);
$prets = $stmt->fetchAll();

$couleurs = [
  'Disponible' => 'text-bg-success',
  'Prêté'      => 'text-bg-warning',
  'En panne'   => 'text-bg-danger',
];
$badge = $couleurs[$eq['etat']] ?? 'text-bg-secondary';

require __DIR__ . '/inc/header.php';
?>

<p class="mb-3">
  <a href="liste.php" class="link-secondary text-decoration-none">&larr; Retour à la liste</a>
</p>
</main>

<footer class="border-top py-3 mt-5">
  <p class="text-center text-muted mb-0">© 2026 ITUniversity</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  const bouton = document.getElementById("basculeTheme");
  const html = document.documentElement;

  function majLibelle() {
    bouton.textContent =
      html.getAttribute("data-bs-theme") === "dark" ?
      "Thème clair" :
      "Thème sombre";
  }

  bouton.addEventListener("click", () => {
    const nouveau =
      html.getAttribute("data-bs-theme") === "dark" ? "light" : "dark";
    html.setAttribute("data-bs-theme", nouveau);
    localStorage.setItem("theme", nouveau);
    majLibelle();
  });

  majLibelle();
</script>
</body>

</html>

<div class="card mb-4">
  <div class="card-body">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
      <h2 class="h4 mb-0"><?= e($eq['reference']) ?> · <?= e($eq['designation']) ?></h2>
      <span class="badge <?= $badge ?>"><?= e($eq['etat']) ?></span>
    </div>

    <?php if ($eq['etat'] === 'Disponible'): ?>
      <a href="formulaire.php?equipement=<?= (int) $eq['id'] ?>" class="btn btn-primary mt-3">Emprunter</a>
    <?php endif; ?>
  </div>
</div>

<h3 class="h5">Historique des prêts</h3>

<?php if (empty($prets)): ?>
  <p class="text-muted">Aucun prêt enregistré pour cet équipement.</p>
<?php else: ?>
  <ul class="list-group">
    <?php foreach ($prets as $p): ?>
      <li class="list-group-item">
        <strong><?= e($p['emprunteur']) ?></strong>
        · <?= e($p['date_sortie']) ?> → <?= e($p['date_retour_prevue']) ?>
        <?php if ($p['date_retour_effective']): ?>
          <span class="badge text-bg-success ms-2">Retourné le <?= e($p['date_retour_effective']) ?></span>
        <?php else: ?>
          <span class="badge text-bg-warning ms-2">En cours</span>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
<?php require __DIR__ . '/inc/footer.php'; ?>