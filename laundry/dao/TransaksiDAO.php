<?php

class TransaksiDAO
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Menampilkan dan mencari transaksi
    public function findAll($keyword = "")
    {
        $sql = "SELECT t.*, p.nama_pelanggan,
                       l.nama_layanan
                FROM transaksi t
                JOIN pelanggan p
                    ON t.id_pelanggan = p.id_pelanggan
                JOIN layanan l
                    ON t.id_layanan = l.id_layanan
                WHERE t.kode_transaksi LIKE ?
                   OR p.nama_pelanggan LIKE ?
                ORDER BY t.id_transaksi DESC";

        $keyword = "%" . $keyword . "%";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $keyword, $keyword);
        $stmt->execute();

        return $stmt->get_result()
                    ->fetch_all(MYSQLI_ASSOC);
    }

    // Mengambil detail transaksi
    public function findById($id)
    {
        $sql = "SELECT t.*, p.nama_pelanggan,
                       l.nama_layanan
                FROM transaksi t
                JOIN pelanggan p
                    ON t.id_pelanggan = p.id_pelanggan
                JOIN layanan l
                    ON t.id_layanan = l.id_layanan
                WHERE t.id_transaksi = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // Mengambil layanan aktif
    public function getLayanan($id)
    {
        $sql = "SELECT * FROM layanan
                WHERE id_layanan = ?
                AND status = 'Aktif'";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // Memeriksa pelanggan
    public function getPelanggan($id)
    {
        $sql = "SELECT * FROM pelanggan
                WHERE id_pelanggan = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // Menambahkan transaksi
    public function create(
        $kode, $pelanggan, $layanan,
        $berat, $tarif, $total
    ) {
        $sql = "INSERT INTO transaksi
                (kode_transaksi, id_pelanggan,
                 id_layanan, berat, tarif, total_biaya)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "siiddd",
            $kode,
            $pelanggan,
            $layanan,
            $berat,
            $tarif,
            $total
        );

        return $stmt->execute();
    }
}