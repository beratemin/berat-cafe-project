<?php

function getDbConnection() {
    $host = "localhost";
    $user = "root";
    $password = "";
    $database = "coffee_shop";

    $conn = new mysqli($host, $user, $password, $database);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    return $conn;
}

?>