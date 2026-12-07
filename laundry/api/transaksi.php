<?php

header("Content-Type: application/json");

require_once __DIR__ . "/../config/koneksi.php";
require_once __DIR__ . "/../service/TransaksiService.php";
require_once __DIR__ . "/../websocket/NotificationService.php";

$service = new TransaksiService($conn);

$method = $_SERVER["REQUEST_METHOD"];

// Notifikasi perubahan data transaksi
function notifyTransaksiUpdated()
{
    try {

        if (!NotificationService::notify("transaksi_updated")) {
            error_log("Notifikasi transaksi gagal dikirim");
        }

    } catch (Throwable $e) {

        error_log($e->getMessage());
    }
}

try {

    switch ($method) {

        case "GET":

            if (isset($_GET["id"])) {

                $hasil = $service->getDetailTransaksi(
                    (int) $_GET["id"]
                );

                if (!$hasil) {
                    http_response_code(404);

                    $hasil = [
                        "success" => false,
                        "message" => "Transaksi tidak ditemukan"
                    ];
                }

            } else {

                $hasil = $service->getAllTransaksi(
                    $_GET["search"] ?? ""
                );
            }

            echo json_encode(
                $hasil,
                JSON_PRETTY_PRINT
            );

            break;

        case "POST":

            $data = json_decode(
                file_get_contents("php://input"),
                true
            ) ?? [];

            $hasil = $service->tambahTransaksi(
                (int) ($data["id_pelanggan"] ?? 0),
                (int) ($data["id_layanan"] ?? 0),
                $data["berat"] ?? 0
            );

            // Kirim notifikasi jika transaksi berhasil
            if (!empty($hasil["success"])) {
                notifyTransaksiUpdated();
            }

            http_response_code(
                $hasil["success"] ? 201 : 500
            );

            echo json_encode(
                $hasil,
                JSON_PRETTY_PRINT
            );

            break;

        default:

            http_response_code(405);

            echo json_encode([
                "success" => false,
                "message" => "Method tidak diizinkan"
            ]);
    }

} catch (InvalidArgumentException $e) {

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Terjadi kesalahan server"
    ]);
}