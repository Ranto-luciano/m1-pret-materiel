<?php
function action_accueil(): void
{
    vue('accueil', [], 'Accueil');
}

function action_liste(): void
{
    $q = trim((string) ($_GET['q'] ?? ''));
    $etat = $_GET['etat'] ?? '';
    $etats = ['Disponible', 'Prêté', 'En panne'];
    if (!in_array($etat, $etats, true)) {
        $etat = '';
    }

    $sql = 'SELECT * FROM equipements WHERE 1=1';
    $params = [];
    if ($q !== '') {
        $sql .= ' AND designation LIKE ?';
        $params[] = "%$q%";
    }
    if ($etat !== '') {
        $sql .= ' AND etat = ?';
        $params[] = $etat;
    }

    $stmt = connecter()->prepare("$sql ORDER BY reference");
    $stmt->execute($params);

    vue('liste', ['equipements' => $stmt->fetchAll(), 'q' => $q, 'etat' => $etat, 'etats' => $etats], 'Équipements');
}

function action_detail(int $id): void
{
    $stmt = connecter()->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmt->execute([$id]);
    $eq = $stmt->fetch();
    if (!$eq) {
        erreur(404, 'Équipement introuvable.');
    }

    $stmt = connecter()->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
    $stmt->execute([$id]);

    vue('detail', ['eq' => $eq, 'prets' => $stmt->fetchAll()], $eq['designation']);
}

function equipements_disponibles(): array
{
    return connecter()
        ->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference")
        ->fetchAll();
}

function afficher_formulaire(array $valeurs, array $erreurs = []): void
{
    vue('formulaire', [
        'valeurs' => $valeurs,
        'erreurs' => $erreurs,
        'equipements' => equipements_disponibles(),
    ], 'Nouveau prêt');
}

function valeurs_formulaire(array $source): array
{
    $valeurs = [];
    foreach (['emprunteur', 'email', 'equipement', 'date_sortie', 'date_retour', 'remarques'] as $champ) {
        $v = $source[$champ] ?? '';
        $valeurs[$champ] = is_string($v) ? trim($v) : '';
    }
    return $valeurs;
}

function action_formulaire(): void
{
    afficher_formulaire(valeurs_formulaire(['equipement' => $_GET['equipement'] ?? '']));
}

function action_enregistrer(): void
{
    $valeurs = valeurs_formulaire($_POST);
    $erreurs = [];

    if ($valeurs['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    if ($valeurs['date_sortie'] === '') {
        $erreurs[] = 'La date de sortie est obligatoire.';
    }
    if ($valeurs['date_retour'] === '') {
        $erreurs[] = 'La date de retour est obligatoire.';
    }
    if ($valeurs['date_sortie'] !== '' && $valeurs['date_retour'] !== ''
        && $valeurs['date_retour'] < $valeurs['date_sortie']) {
        $erreurs[] = 'La date de retour ne peut pas être avant la date de sortie.';
    }

    $stmt = connecter()->prepare("SELECT id FROM equipements WHERE id = ? AND etat = 'Disponible'");
    $stmt->execute([$valeurs['equipement']]);
    if (!$stmt->fetch()) {
        $erreurs[] = "L'équipement choisi n'est pas disponible.";
    }

    if ($erreurs) {
        afficher_formulaire($valeurs, $erreurs);
        return;
    }

    $pdo = connecter();
    try {
        $pdo->beginTransaction();
        $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                       VALUES (?, ?, ?, ?, ?, ?)')
            ->execute([$valeurs['equipement'], $valeurs['emprunteur'], $valeurs['email'],
                       $valeurs['date_sortie'], $valeurs['date_retour'], $valeurs['remarques'] ?: null]);
        $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?")->execute([$valeurs['equipement']]);
        $pdo->commit();
    } catch (PDOException $ex) {
        $pdo->rollBack();
        error_log($ex->getMessage());
        afficher_formulaire($valeurs, ["Erreur lors de l'enregistrement."]);
        return;
    }

    $_SESSION['message'] = 'Prêt enregistré.';
    rediriger('equipements/' . (int) $valeurs['equipement']);
}

function action_retour(int $id): void
{
    $pdo = connecter();
    $stmt = $pdo->prepare('SELECT * FROM prets WHERE id = ?');
    $stmt->execute([$id]);
    $pret = $stmt->fetch();
    if (!$pret) {
        erreur(404, 'Prêt introuvable.');
    }
    if ($pret['date_retour_effective'] !== null) {
        erreur(409, 'Ce prêt est déjà rendu.');
    }

    $pdo->beginTransaction();
    $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?')->execute([date('Y-m-d'), $id]);
    $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?")->execute([$pret['equipement_id']]);
    $pdo->commit();

    $_SESSION['message'] = 'Retour enregistré.';
    rediriger('equipements/' . $pret['equipement_id']);
}
