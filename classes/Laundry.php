<?php
require_once __DIR__ . '/Pesanan.php';

// Class Laundry: mengelola kumpulan pesanan
class Laundry
{
    private array $daftarPesanan = [];
    private int $idTerakhir = 0;

    // Validasi input, kembalikan array pesan error (kosong = valid)
    public function validasi(string $nama, string $layanan, $berat): array
    {
        $error = [];
        $layananValid = ["Cuci Kering", "Cuci Setrika", "Setrika Saja"];

        if (trim($nama) === "") {                       // validasi 1
            $error[] = "Nama pelanggan tidak boleh kosong.";
        }
        if (!in_array($layanan, $layananValid)) {       // validasi 2
            $error[] = "Jenis layanan tidak valid.";
        }
        if (!is_numeric($berat) || $berat <= 0) {       // validasi 3
            $error[] = "Berat harus berupa angka lebih dari 0.";
        } elseif ($berat > 50) {                        // validasi 4
            $error[] = "Berat maksimal 50 kg per pesanan.";
        }
        return $error;
    }

    public function tambah(string $nama, string $layanan, float $berat): void
    {
        $this->idTerakhir++;
        $this->daftarPesanan[] = new Pesanan($this->idTerakhir, trim($nama), $layanan, $berat);
    }

    public function ubahStatus(int $id): void
    {
        foreach ($this->daftarPesanan as $p) {
            if ($p->getId() === $id) {
                $p->prosesStatus();
                break;
            }
        }
    }

    public function hapus(int $id): void
    {
        foreach ($this->daftarPesanan as $i => $p) {
            if ($p->getId() === $id) {
                unset($this->daftarPesanan[$i]);
                break;
            }
        }
        $this->daftarPesanan = array_values($this->daftarPesanan);
    }

    public function getSemua(): array
    {
        return $this->daftarPesanan;
    }

    // Perulangan foreach: total pendapatan
    public function totalPendapatan(): float
    {
        $total = 0;
        foreach ($this->daftarPesanan as $p) {
            $total += $p->hitungTotal();
        }
        return $total;
    }
}
