<?php
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function url(string $chemin = '/'): string
{
    return '/' . ltrim($chemin, '/');
}

function classe_etat(string $etat): string
{
    $couleurs = [
        'Disponible' => 'text-bg-success',
        'Prêté'      => 'text-bg-warning',
        'En panne'   => 'text-bg-danger',
    ];
    return $couleurs[$etat] ?? 'text-bg-secondary';
}

function vue(string $gabarit, array $donnees = [], string $titre = NOM_APPLICATION): void
{
    extract($donnees, EXTR_SKIP);
    ob_start();
    require RACINE . "/templates/$gabarit.php";
    $contenu = ob_get_clean();

    $chemin = chemin_courant();
    $message = $_SESSION['message'] ?? null;
    unset($_SESSION['message']);
    require RACINE . '/templates/layout.php';
}

function rediriger(string $chemin): never
{
    header('Location: ' . url($chemin), true, 303);
    exit;
}

function erreur(int $code, string $message): never
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message], "Erreur $code");
    exit;
}
