<?php
$in_school = false;

if ($in_school) {
    define('HOST', 'localhost');
    define('USER', 'root');
    define('PASSWORD', '');
    define('DBNAME', 'db-selenite');
} else {
    define('HOST', 'localhost');
    define('USER', 'root');
    define('PASSWORD', '');
    define('DBNAME', 'db-selenite');
}

define('MAX_FILE_SIZE', 1024 * 1024); // 1 MB