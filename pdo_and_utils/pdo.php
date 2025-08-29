<?php

$DATABASE_HOST = "localhost";
$DATABASE_NAME = 'tables';
$DATABASE_USERNAME = 'root';
$DATABASE_PASSWORD = '';

$pdo = new PDO('mysql:host='.$DATABASE_HOST.';dbname='.$DATABASE_NAME.';charset=UTF8', $DATABASE_USERNAME, $DATABASE_PASSWORD);

?>