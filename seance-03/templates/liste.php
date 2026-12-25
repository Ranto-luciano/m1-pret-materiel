<h2 class="mb-3">Équipements</h2>
<form method="get" action="<?= url('equipements') ?>" class="row g-2 mb-3">
  <div class="col-md-5"><input type="text" class="form-control" name="q" value="<?= e($q) ?>" placeholder="Rechercher une désignation..."></div>
  <div class="col-md-4">
    <select class="form-select" name="etat">
      <option value="">Tous les états</option>
      <?php foreach ($etats as $choix): ?>
        <option value="<?= e($choix) ?>" <?= $etat === $choix ? 'selected' : '' ?>><?= e($choix) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-3"><button class="btn btn-outline-secondary w-100">Rechercher</button></div>
</form>
<?php if (!$equipements): ?>
  <p class="text-muted">Aucun équipement ne correspond à votre recherche.</p>
<?php else: ?>
  <div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
      <thead><tr><th>Référence</th><th>Désignation</th><th>État</th><th>Action</th></tr></thead>
      <tbody>
      <?php foreach ($equipements as $eq): ?>
        <tr>
          <td><?= e($eq['reference']) ?></td>
          <td><?= e($eq['designation']) ?></td>
          <td><span class="badge <?= classe_etat($eq['etat']) ?>"><?= e($eq['etat']) ?></span></td>
          <td><a class="btn btn-sm btn-outline-primary" href="<?= url('equipements/' . (int) $eq['id']) ?>">Voir</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
