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

<form action="<?= url('prets/nouveau') ?>" method="post">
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
