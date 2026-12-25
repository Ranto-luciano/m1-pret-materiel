<p><a href="<?= url('equipements') ?>" class="link-secondary text-decoration-none">&larr; Retour à la liste</a></p>
<div class="card mb-4"><div class="card-body">
  <div class="d-flex justify-content-between">
    <h2 class="h4 mb-0"><?= e($eq['reference']) ?> · <?= e($eq['designation']) ?></h2>
    <span class="badge <?= classe_etat($eq['etat']) ?>"><?= e($eq['etat']) ?></span>
  </div>
  <?php if ($eq['etat'] === 'Disponible'): ?>
    <a href="<?= url('prets/nouveau') ?>?equipement=<?= (int) $eq['id'] ?>" class="btn btn-primary mt-3">Emprunter</a>
  <?php endif; ?>
</div></div>
<h3 class="h5">Historique des prêts</h3>
<?php if (!$prets): ?>
  <p class="text-muted">Aucun prêt enregistré pour cet équipement.</p>
<?php else: ?>
  <ul class="list-group">
  <?php foreach ($prets as $p): ?>
    <li class="list-group-item">
      <strong><?= e($p['emprunteur']) ?></strong> · <?= e($p['date_sortie']) ?> → <?= e($p['date_retour_prevue']) ?>
      <?php if ($p['date_retour_effective']): ?>
        <span class="badge text-bg-success ms-2">Retourné le <?= e($p['date_retour_effective']) ?></span>
      <?php else: ?>
        <form method="post" action="<?= url('prets/' . (int) $p['id'] . '/retour') ?>" class="d-inline">
          <button class="btn btn-sm btn-warning ms-2">Enregistrer le retour</button>
        </form>
      <?php endif; ?>
    </li>
  <?php endforeach; ?>
  </ul>
<?php endif; ?>
