<?php
$host = '127.0.0.1';
$port = '3306';
$dbname = 'airbnb';
$user = 'root';
$pass = 'Ibrakid213%';

try {
    $dbh = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $user, $pass);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die($e->getMessage());
}
?>