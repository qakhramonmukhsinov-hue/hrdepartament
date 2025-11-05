<?php
// config.php
define('DB_HOST', 'localhost');
define('DB_NAME', 'xodimlar');
define('DB_USER', 'root');
define('DB_PASS', '');

function db_connect() {
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($mysqli->connect_errno) {
        die('DB error: '.$mysqli->connect_error);
    }
    $mysqli->set_charset('utf8mb4');
    return $mysqli;
}
?>