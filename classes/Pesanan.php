<?php
// Class Pesanan: satu order laundry (Object = satu pesanan)
class Pesanan
{
    // Property private -> Encapsulation
    private int $id;
    private string $namaPelanggan;
    private string $jenisLayanan;
    private float $berat;
    private string $status = "Diterima";

    public function __construct(int $id, string $nama, string $layanan, float $berat)
    {
        $this->id            = $id;
        $this->namaPelanggan = $nama;
        $this->jenisLayanan  = $layanan;
        $this->berat         = $berat;
    }

    // Getter
    public function getId(): int          { return $this->id; }
    public function getNama(): string     { return $this->namaPelanggan; }
    public function getLayanan(): string  { return $this->jenisLayanan; }
    public function getBerat(): float     { return $this->berat; }
    public function getStatus(): string   { return $this->status; }

    // Setter
    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    // switch-case: tarif per kg berdasarkan layanan
    public function getTarif(): int
    {
        switch ($this->jenisLayanan) {
            case "Cuci Kering":  return 5000;
            case "Cuci Setrika": return 7000;
            case "Setrika Saja": return 4000;
            default:             return 0;
        }
    }

    public function hitungSubtotal(): float
    {
        return $this->berat * $this->getTarif();
    }

    // if: diskon 10% jika berat >= 5 kg
    public function hitungDiskon(): float
    {
        if ($this->berat >= 5) {
            return $this->hitungSubtotal() * 0.10;
        }
        return 0;
    }

    public function hitungTotal(): float
    {
        return $this->hitungSubtotal() - $this->hitungDiskon();
    }

    // switch-case: alur status berikutnya
    public function prosesStatus(): void
    {
        switch ($this->status) {
            case "Diterima": $this->status = "Diproses"; break;
            case "Diproses": $this->status = "Selesai";  break;
            case "Selesai":  $this->status = "Diambil";  break;
        }
    }
}
