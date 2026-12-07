<?php

require_once __DIR__ . "/../dao/TransaksiDAO.php";

class TransaksiService
{
    private $dao;

    public function __construct($conn)
    {
        $this->dao = new TransaksiDAO($conn);
    }

    public function getAllTransaksi($keyword = "")
    {
        return $this->dao->findAll($keyword);
    }

    public function getDetailTransaksi($id)
    {
        return $this->dao->findById($id);
    }

    public function tambahTransaksi(
        $pelanggan, $layanan, $berat
    ) {
        if (!is_numeric($berat) || $berat <= 0
            || $berat > 99999999.99) {
            throw new InvalidArgumentException(
                "Berat laundry tidak valid"
            );
        }

        $berat = round((float) $berat, 2);

        if ($berat <= 0) {
            throw new InvalidArgumentException(
                "Berat minimal 0.01 Kg"
            );
        }

        if (!$this->dao->getPelanggan($pelanggan)) {
            throw new InvalidArgumentException(
                "Pelanggan tidak ditemukan"
            );
        }

        $data = $this->dao->getLayanan($layanan);

        if (!$data || $data["tarif"] <= 0
            || $data["satuan"] !== "Kg") {
            throw new InvalidArgumentException(
                "Layanan tidak aktif atau tidak valid"
            );
        }

        $tarif = (float) $data["tarif"];
        $total = round($berat * $tarif, 2);

        if ($total > 999999999999.99) {
            throw new InvalidArgumentException(
                "Total biaya melebihi batas"
            );
        }

        $kode = "TRX-" . date("Ymd") . "-"
              . strtoupper(bin2hex(random_bytes(6)));

        $hasil = $this->dao->create(
            $kode,
            $pelanggan,
            $layanan,
            $berat,
            $tarif,
            $total
        );

        return [
            "success" => $hasil,
            "kode_transaksi" => $kode,
            "berat" => $berat,
            "tarif" => $tarif,
            "total_biaya" => $total
        ];
    }
}