<?php
$in_school = true;

if ($in_school) {
    define('HOST', 'mysql-sa.mgmt.ua.pt');
    define('USER', 'esan-dsg20-web');
    define('PASSWORD', '203gaKwwe5UcYGuL');
    define('DBNAME', 'esan-dsg20');
} else {
    define('HOST', 'localhost');
    define('USER', 'root');
    define('PASSWORD', '');
    define('DBNAME', 'db-selenite');
}

define('MAX_FILE_SIZE', 1024 * 1024); // 1 MB