<?php
// Step 5: the connection to the database, shared by every PHP file.
// Levels: ★ easy, ★★ medium, ★★★ hard.

/**
 * ★ Returns the PDO connection, created once and then reused.
 * The settings (host, port, dbname, user, password) are in config.php.
 */
function getDb(): PDO
{
    static $db = null;
    if ($db === null) {
        $config = require __DIR__ . '/../config.php';
        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $config['host'], $config['port'], $config['dbname']);
        $db = new PDO($dsn, $config['user'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $db;
}
