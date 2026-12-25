<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= url('css/style.css') ?>" rel="stylesheet">
  <script>document.documentElement.setAttribute("data-bs-theme", localStorage.getItem("theme") || "light");</script>
</head>
<body>
<header>
  <nav class="navbar navbar-expand-md bg-body-tertiary">
    <div class="container">
      <a class="navbar-brand" href="<?= url() ?>"><?= e(NOM_APPLICATION) ?></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link <?= $chemin === '/' ? 'active' : '' ?>" href="<?= url() ?>">Accueil</a></li>
          <li class="nav-item"><a class="nav-link <?= str_starts_with($chemin, '/equipements') ? 'active' : '' ?>" href="<?= url('equipements') ?>">Équipements</a></li>
          <li class="nav-item"><a class="nav-link <?= $chemin === '/prets/nouveau' ? 'active' : '' ?>" href="<?= url('prets/nouveau') ?>">Nouveau prêt</a></li>
        </ul>
        <button id="basculeTheme" class="btn btn-sm btn-outline-secondary ms-md-3" type="button">Changer de thème</button>
      </div>
    </div>
  </nav>
</header>
<main class="container my-4">
  <?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
  <?= $contenu ?>
</main>
<footer class="border-top py-3 mt-5"><p class="text-center text-muted mb-0">© 2026 ITUniversity</p></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  document.getElementById("basculeTheme").addEventListener("click", () => {
    const html = document.documentElement;
    const theme = html.getAttribute("data-bs-theme") === "dark" ? "light" : "dark";
    html.setAttribute("data-bs-theme", theme);
    localStorage.setItem("theme", theme);
  });
</script>
</body>
</html>
