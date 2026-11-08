<?php
declare(strict_types=1);

namespace Arbrotest;

use ErrorException;
use RuntimeException;
use Throwable;

/**
 * Initialisation unique des entrées HTTP et des outils privés en CLI.
 * Charger ce fichier avec require_once, avant tout affichage.
 * Ne charge pas les credentials et n'ouvre pas de connexion DB par défaut.
 * Voir docs/exploitation/SOCLE-PHP.md.
 */

error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// Ne pas journaliser les messages bruts : une exception PDO peut contenir
// des informations de connexion. Le fichier et la ligne donnent un repère.
set_exception_handler(static function (Throwable $error): void {
    error_log(sprintf(
        '[arbrotest] %s at %s:%d',
        get_class($error),
        basename($error->getFile()),
        $error->getLine()
    ));
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, "Initialisation arbrotest impossible ; consulter le journal PHP.\n");
    } else {
        http_response_code(500);
        if (!headers_sent()) {
            header('Content-Type: text/plain; charset=utf-8');
        }
        echo "Service temporairement indisponible.\n";
    }
    exit(1);
});

// Convertir les avertissements en erreurs contrôlées, sans exposer leur texte.
set_error_handler(static function (
    int $severity,
    string $message,
    string $file,
    int $line
): bool {
    if ((error_reporting() & $severity) === 0) {
        return false;
    }
    throw new ErrorException('PHP_RUNTIME_WARNING', 0, $severity, $file, $line);
});

/** Retourne les paramètres non secrets, chargés une seule fois par requête. */
function config(): array
{
    static $config = null;
    if ($config === null) {
        $value = require dirname(__DIR__) . '/config/config.php';
        if (!is_array($value)) {
            throw new RuntimeException('INVALID_CONFIG');
        }
        $config = $value;
    }
    return $config;
}

/** Applique un paramètre sensible ou refuse un démarrage incohérent. */
function configureIni(string $key, string $value): void
{
    if ((string) ini_get($key) === $value) {
        return;
    }
    if (ini_set($key, $value) === false || (string) ini_get($key) !== $value) {
        throw new RuntimeException('INI_SETTING_REFUSED');
    }
}

$settings = config();
date_default_timezone_set($settings['timezone']);
require_once __DIR__ . '/Database.php';

// Les outils CLI n'ont pas besoin de session et peuvent tester la DB sans
// créer de fichier de session ni contourner les permissions du dossier privé.
if (PHP_SAPI !== 'cli') {
    if (session_status() !== PHP_SESSION_NONE) {
        throw new RuntimeException('SESSION_STARTED_TOO_EARLY');
    }
    if (!is_dir($settings['sessions_path']) || !is_writable($settings['sessions_path'])) {
        throw new RuntimeException('SESSION_DIRECTORY_NOT_WRITABLE');
    }

    configureIni('session.save_handler', 'files');
    configureIni('session.use_strict_mode', '1');
    configureIni('session.use_cookies', '1');
    configureIni('session.use_only_cookies', '1');
    configureIni('session.use_trans_sid', '0');
    configureIni('session.save_path', $settings['sessions_path']);

    session_name($settings['session_name']);
    // Cookie propre à ce nom d'hôte (domain vide), réservé à HTTPS.
    // SameSite n'est pas un remplacement des futurs contrôles CSRF.
    if (!session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Lax',
    ]) || !session_start()) {
        throw new RuntimeException('SESSION_START_FAILED');
    }
}
