<?php
declare(strict_types=1);

namespace Arbrotest;

use PDO;
use RuntimeException;

/**
 * Fabrique PDO paresseuse : les vues de démonstration n'en dépendent pas.
 * Pas de SQL d'écriture ici, ni de création automatique de tables.
 */
final class Database
{
    private static ?PDO $connection = null;

    /**
     * Ouvre la seule connexion autorisée pour ce socle : base/compte arbrotest
     * sur localhost. Refuse une confusion avec les credentials de production.
     * Les erreurs restent des exceptions, traitées par le point d'entrée.
     */
    public static function connection(): PDO
    {
        if (self::$connection !== null) {
            return self::$connection;
        }
        $settings = config();
        $path = $settings['credentials_file'];
        if (!is_file($path) || !is_readable($path)) {
            throw new RuntimeException('CREDENTIAL_FILE_UNAVAILABLE');
        }
        $credentials = require $path;
        if (!is_array($credentials)) {
            throw new RuntimeException('CREDENTIAL_FORMAT_INVALID');
        }
        foreach (['host', 'base', 'user', 'pass'] as $key) {
            if (!isset($credentials[$key]) || !is_string($credentials[$key])) {
                throw new RuntimeException('CREDENTIAL_FORMAT_INVALID');
            }
        }
        if ($credentials['host'] !== 'localhost'
            || $credentials['base'] !== $settings['expected_database']
            || $credentials['user'] !== $settings['expected_user']) {
            throw new RuntimeException('DATABASE_TARGET_REFUSED');
        }

        $pdo = new PDO(
            'mysql:host=localhost;dbname=arbrotest;charset=utf8mb4',
            $credentials['user'],
            $credentials['pass'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_TIMEOUT => 5,
            ]
        );
        // Contrôle en lecture seule ; on ne réutilise jamais une mauvaise base.
        if ($pdo->query('SELECT DATABASE()')->fetchColumn() !== $settings['expected_database']) {
            throw new RuntimeException('ACTIVE_DATABASE_REFUSED');
        }
        self::$connection = $pdo;
        return $pdo;
    }
}
