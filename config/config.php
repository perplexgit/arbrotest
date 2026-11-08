<?php
declare(strict_types=1);

/**
 * Paramètres non secrets du socle arbrotest.
 * Les identifiants restent hors du dépôt ; aucune connexion n'est ouverte ici.
 * La politique de durée d'une future authentification reste à concevoir.
 */
$root = dirname(__DIR__);

return [
    'root' => $root,
    'timezone' => 'Europe/Paris',
    'credentials_file' => dirname($root) . '/db_ident_arbrotest.php',
    'expected_database' => 'arbrotest',
    'expected_user' => 'arbrotest',
    'sessions_path' => $root . '/storage/sessions',
    'session_name' => 'ARBROTESTSESSID',
];
