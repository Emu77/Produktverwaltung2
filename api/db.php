<?php
$host = "localhost";
$user = "root";
$db   = "produktverwaltung";
$passwort = "";

try {
    $dbobj = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $passwort);
    $dbobj->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    echo $e->getMessage();
    exit;
}