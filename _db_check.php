<?php
try {
    $p = new PDO('mysql:host=127.0.0.1;port=3306', 'root', '');
    echo "MYSQL_OK" . PHP_EOL;
    // create the muratina db if missing
    $p->exec("CREATE DATABASE IF NOT EXISTS muratina CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "DB_READY" . PHP_EOL;
} catch (Exception $e) {
    echo "FAIL: " . $e->getMessage() . PHP_EOL;
}
