<?php

mysqli_report(
    MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT
);

$host = "localhost";
$user = "root";
$password = "";
$database = "db_laundry";

$conn = mysqli_connect(
    $host,
    $user,
    $password,
    $database
);

mysqli_set_charset($conn, "utf8mb4");