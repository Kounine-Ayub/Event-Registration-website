<?php

$host = "sql300.infinityfree.com";
$dbname = "if0_43585811_eventhub";
$username = "if0_43585811";
$password = "azra2006kounine";

try {

    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {

    error_log($e->getMessage());
    die("Database connection failed. Please try again later.");

}

?>