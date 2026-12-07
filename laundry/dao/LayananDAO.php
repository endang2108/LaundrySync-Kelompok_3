<?php

class LayananDAO
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Menampilkan seluruh layanan
    public function findAll()
    {
        $sql = "SELECT * FROM layanan 
                ORDER BY id_layanan ASC";

        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Menambahkan layanan
    public function create($nama, $tarif, $satuan)
    {
        $sql = "INSERT INTO layanan
                (nama_layanan, tarif, satuan, status)
                VALUES (?, ?, ?, 'Aktif')";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sds", $nama, $tarif, $satuan);

        return $stmt->execute();
    }

    // Mengubah layanan
    public function update($id, $nama, $tarif, $satuan)
    {
        $sql = "UPDATE layanan SET
                nama_layanan = ?,
                tarif = ?,
                satuan = ?
                WHERE id_layanan = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sdsi", $nama, $tarif, $satuan, $id);

        return $stmt->execute();
    }

    // Menonaktifkan layanan
    public function nonaktif($id)
    {
        $sql = "UPDATE layanan
                SET status = 'Nonaktif'
                WHERE id_layanan = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}