<?php
require_once __DIR__ . '/functies.php';

/** PDO-verbinding. Rol 'api' mag alleen SELECT, rol 'cms' ook INSERT, UPDATE en DELETE. */
function db(string $rol = 'api'): PDO
{
    static $verbindingen = [];
    if (!isset($verbindingen[$rol])) {
        $c = config();
        $verbindingen[$rol] = new PDO(
            "mysql:host={$c['db_host']};dbname={$c['db_naam']};charset=utf8mb4",
            $c["db_$rol"]['gebruiker'],
            $c["db_$rol"]['wachtwoord'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }
    return $verbindingen[$rol];
}
