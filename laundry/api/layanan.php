<?php

header("Content-Type: application/json");

require_once __DIR__ . "/../config/koneksi.php";
require_once __DIR__ . "/../service/LayananService.php";
require_once __DIR__ . "/../websocket/NotificationService.php";

$service = new LayananService($conn);

$method = $_SERVER["REQUEST_METHOD"];

$data = json_decode(
    file_get_contents("php://input"), true
) ?? [];

// Mengirim notifikasi tanpa mengganggu hasil CRUD
function notifyLayananUpdated()
{
    try {
        if (!NotificationService::notify("layanan_updated")) {
            error_log("Notifikasi layanan gagal dikirim");
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
    }
}

try {

    switch ($method) {

        case "GET":
            echo json_encode(
                $service->getAllLayanan(),
                JSON_PRETTY_PRINT
            );
            break;

        case "POST":
            $hasil = $service->tambahLayanan(
                $data["nama_layanan"] ?? "",
                $data["tarif"] ?? 0,
                $data["satuan"] ?? "Kg"
            );

            // Notifikasi setelah berhasil tambah
            if ($hasil) {
                notifyLayananUpdated();
            }

            http_response_code($hasil ? 201 : 500);

            echo json_encode([
                "success" => $hasil
            ]);
            break;

        case "PUT":
            $id = (int) ($data["id_layanan"] ?? 0);

            if ($id <= 0) {
                throw new InvalidArgumentException(
                    "ID layanan tidak valid"
                );
            }

            $hasil = $service->editLayanan(
                $id,
                $data["nama_layanan"] ?? "",
                $data["tarif"] ?? 0,
                $data["satuan"] ?? "Kg"
            );

            // Notifikasi setelah berhasil edit
            if ($hasil) {
                notifyLayananUpdated();
            }

            http_response_code($hasil ? 200 : 500);

            echo json_encode([
                "success" => $hasil
            ]);
            break;

        case "DELETE":
            $id = (int) ($data["id_layanan"] ?? 0);

            if ($id <= 0) {
                throw new InvalidArgumentException(
                    "ID layanan tidak valid"
                );
            }

            $hasil = $service->nonaktifLayanan($id);

            // Notifikasi setelah berhasil nonaktifkan
            if ($hasil) {
                notifyLayananUpdated();
            }

            http_response_code($hasil ? 200 : 500);

            echo json_encode([
                "success" => $hasil
            ]);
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

} catch (mysqli_sql_exception $e) {

    if ($e->getCode() == 1062) {

        http_response_code(409);

        echo json_encode([
            "success" => false,
            "message" => "Nama layanan sudah tersedia!"
        ]);

    } else {

        error_log($e->getMessage());

        http_response_code(500);

        echo json_encode([
            "success" => false,
            "message" => "Terjadi kesalahan database"
        ]);
    }

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Terjadi kesalahan server"
    ]);
}