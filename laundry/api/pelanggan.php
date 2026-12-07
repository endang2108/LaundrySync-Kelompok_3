<?php

header("Content-Type: application/json");

require_once __DIR__ . "/../config/koneksi.php";

$sql = "SELECT id_pelanggan, nama_pelanggan
        FROM pelanggan
        ORDER BY id_pelanggan ASC";

$result = $conn->query($sql);

echo json_encode(
    $result->fetch_all(MYSQLI_ASSOC),
    JSON_PRETTY_PRINT
);