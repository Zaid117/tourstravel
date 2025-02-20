<?php
date_default_timezone_set('Asia/Kolkata');
if (str_replace('.php', '', basename($_SERVER['PHP_SELF'])) == 'server') {
    echo $_SERVER['SERVER_ADDR'];
}
//  -------------- DATABASE CONFIGURATIONS (LOCALHOST) -------------- 
if ($_SERVER['SERVER_NAME'] == "localhost" || substr($_SERVER['SERVER_ADDR'], 0, 8) == '192.168.') {
    define("SERVER", 'localhost');
    define("USERNAME", 'root');
    define("PASSWORD", '');
    define("DATABASE", 'hireace');
    define("BASE_HOME", 'http://' . $_SERVER['SERVER_NAME'] . '/HireAcePlacement/');
    define("BASE_URL", 'http://' . $_SERVER['SERVER_NAME'] . '/HireAcePlacement/admin-panel/');
}
//  -------------- DATABASE CONFIGURATIONS (SERVER) -------------- 
else {
    define("SERVER", 'localhost');
    define("USERNAME", '');
    define("PASSWORD", '');
    define("DATABASE", '');
    define("BASE_HOME", 'https://' . $_SERVER['SERVER_NAME'] );
    define("BASE_URL", 'https://' . $_SERVER['SERVER_NAME'] . '/admin-panel/');
}
