<?php
$titre = $titre ?? 'Prêt de matériel';
$actif = $actif ?? '';
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= e($titre) ?> | Prêt de matériel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="css/style.css" rel="stylesheet" />
    <script>
      (function () {
        const theme = localStorage.getItem("theme") || "light";
        document.documentElement.setAttribute("data-bs-theme", theme);
      })();
    </script>
  </head>
  <body>
    <header>
      <nav class="navbar navbar-expand-md bg-body-tertiary">
        <div class="container">
          <a class="navbar-brand" href="index.php">Prêt de matériel</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navPrincipale">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navPrincipale">
            <ul class="navbar-nav ms-auto">
              <li class="nav-item">
                <a class="nav-link <?= $actif === 'accueil' ? 'active' : '' ?>" href="index.php">Accueil</a>
              </li>
              <li class="nav-item">
                <a class="nav-link <?= $actif === 'liste' ? 'active' : '' ?>" href="liste.php">Équipements</a>
              </li>
              <li class="nav-item">
                <a class="nav-link <?= $actif === 'formulaire' ? 'active' : '' ?>" href="formulaire.php">Nouveau prêt</a>
              </li>
            </ul>
            <button id="basculeTheme" class="btn btn-sm btn-outline-secondary ms-md-3" type="button">Thème sombre</button>
          </div>
        </div>
      </nav>
    </header>
    <main class="container my-4">