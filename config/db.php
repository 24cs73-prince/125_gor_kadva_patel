<?php

declare(strict_types=1);

define('DB_HOST', 'sql107.infinityfree.com');
define('DB_NAME', 'if0_41938080_125_Gor_Kadva_patel');
define('DB_USER', 'if0_41938080');
define('DB_PASS', 'Patelprince2007');
define('DB_CHARSET', 'utf8mb4');

define('SITE_NAME', '125 Gor Kadva Patel Samaj Matrimony');
define('SITE_URL', 'https://125gorkadvapatel.infinityfreeapp.com');

try {

    $dsn = "mysql:host=" . DB_HOST .
           ";dbname=" . DB_NAME .
           ";charset=" . DB_CHARSET;

    $pdo = new PDO($dsn, DB_USER, DB_PASS, [

        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false

    ]);

} catch (PDOException $e) {

    error_log(
        date('Y-m-d H:i:s') .
        " | Database Error: " .
        $e->getMessage() .
        PHP_EOL,
        3,
        __DIR__ . '/db_error_log.txt'
    );

    die('Database temporarily unavailable.');
}