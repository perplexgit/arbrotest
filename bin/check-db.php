<?php
declare(strict_types=1);

/**
 * Diagnostic privé en CLI uniquement ; aucune requête d'écriture.
 * Ne jamais copier ce script dans public/ ou afficher l'exception brute.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once dirname(__DIR__) . '/core/bootstrap.php';

try {
    if (!in_array('mysql', PDO::getAvailableDrivers(), true)) {
        fwrite(STDERR, "Échec : pilote PDO MySQL absent du PHP CLI.\n");
        exit(1);
    }
    $pdo = \Arbrotest\Database::connection();
    if ((int) $pdo->query('SELECT 1')->fetchColumn() !== 1) {
        throw new RuntimeException('READ_ONLY_CHECK_FAILED');
    }
    fwrite(STDOUT, "Connexion à arbrotest : OK\nTest SQL en lecture seule : OK\n");
} catch (PDOException $error) {
    // Le SQLSTATE est un code, contrairement au message qui peut révéler
    // le compte, un chemin ou une requête. Ne jamais afficher getMessage().
    $state = preg_match('/^[A-Z0-9]{5}$/D', (string) $error->getCode())
        ? (string) $error->getCode()
        : 'indisponible';
    fwrite(STDERR, "Connexion DB : échec (SQLSTATE " . $state . "). Aucun secret affiché.\n");
    exit(1);
} catch (Throwable $error) {
    fwrite(STDERR, "Test DB impossible : vérifier configuration, cible et permissions. Aucun secret affiché.\n");
    exit(1);
}
