<?php
require __DIR__ . '/src/config.php';
require RACINE . '/src/db.php';

if (!is_dir(dirname(DB_FILE))) {
    mkdir(dirname(DB_FILE), 0777, true);
}
connecter()->exec(file_get_contents(RACINE . '/schema.sql'));
$nb = connecter()->query('SELECT COUNT(*) FROM equipements')->fetchColumn();
echo "Base créée : $nb équipements\n";
