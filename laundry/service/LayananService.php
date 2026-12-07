<?php

require_once __DIR__ . "/../dao/LayananDAO.php";

class LayananService
{
    private $dao;

    public function __construct($conn)
    {
        $this->dao = new LayananDAO($conn);
    }

    public function getAllLayanan()
    {
        return $this->dao->findAll();
    }

    private function validasi($nama, $tarif, $satuan)
    {
        if (trim($nama) === "") {
            throw new InvalidArgumentException(
                "Nama layanan tidak boleh kosong"
            );
        }

        if (!is_numeric($tarif) || $tarif <= 0) {
            throw new InvalidArgumentException(
                "Tarif harus lebih besar dari 0"
            );
        }

        if ($satuan !== "Kg") {
            throw new InvalidArgumentException(
                "Satuan layanan harus Kg"
            );
        }
    }

    public function tambahLayanan($nama, $tarif, $satuan)
    {
        $this->validasi($nama, $tarif, $satuan);

        return $this->dao->create(
            $nama, $tarif, $satuan
        );
    }

    public function editLayanan($id, $nama, $tarif, $satuan)
    {
        $this->validasi($nama, $tarif, $satuan);

        return $this->dao->update(
            $id, $nama, $tarif, $satuan
        );
    }

    public function nonaktifLayanan($id)
    {
        return $this->dao->nonaktif($id);
    }
}