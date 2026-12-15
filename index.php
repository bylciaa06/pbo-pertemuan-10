<?php

class KoleksiPerpustakaan {
    public static string $namaPerpustakaan = "Perpustakaan Teknik Informatika";
    public static int $jumlahDibuat = 0;

    public static function getNamaPerpustakaan(): string {
        return self::$namaPerpustakaan;
    }

    public static function getJumlahDibuat(): int {
        return self::$jumlahDibuat;
    }
}

class Buku extends KoleksiPerpustakaan {
    private static array $daftarJudul = [];
    private static array $daftarTahun = [];
    private static array $daftarPenulis = [];
    private static array $statusPinjam = [];

    public static function judulValid(string $judul): bool {
        return trim($judul) !== "";
    }

    public static function tambahBuku(string $judul, int $tahun, string $penulis): int {
        $index = parent::$jumlahDibuat;
        self::$daftarJudul[$index] = $judul;
        self::$daftarTahun[$index] = $tahun;
        self::$daftarPenulis[$index] = $penulis;
        self::$statusPinjam[$index] = false;

        parent::$jumlahDibuat++;
        return $index;
    }

    public static function pinjam(int $index): void {
        if (isset(self::$statusPinjam[$index])) {
            self::$statusPinjam[$index] = true;
            echo "Buku '" . self::$daftarJudul[$index] . "' berhasil dipinjam.<br>";
        }
    }

    public static function kembalikan(int $index): void {
        if (isset(self::$statusPinjam[$index])) {
            self::$statusPinjam[$index] = false;
            echo "Buku '" . self::$daftarJudul[$index] . "' telah dikembalikan.<br>";
        }
    }

    public static function getStatusPeminjaman(int $index): string {
        return self::$statusPinjam[$index] ? "Dipinjam" : "Tersedia";
    }

    public static function tampilkanDetail(int $index): void {
        $judul = self::$daftarJudul[$index];
        $tahun = self::$daftarTahun[$index];
        $penulis = self::$daftarPenulis[$index];
        $status = self::getStatusPeminjaman($index);

        echo "Judul: $judul ($tahun) | Penulis: $penulis | Status: $status<br>";
    }
}

// --- pengujian ---
echo "1. Cek validasi judul ('OOP PHP'): ";
var_dump(Buku::judulValid("OOP PHP"));
echo "<br>";

echo "2. Cek validasi judul (' '): ";
var_dump(Buku::judulValid(" "));
echo "<br><br>";

echo "Lokasi Perpustakaan: " . Buku::getNamaPerpustakaan() . "<br><br>";

$buku1 = Buku::tambahBuku("Algoritma & Pemrograman", 2024, "Fernanda Putri");
$buku2 = Buku::tambahBuku("Jaringan Komputer", 2023, "Salman Al Shidiq");

echo "3. Hasil Buku::getJumlahDibuat(): " . Buku::getJumlahDibuat() . "<br>";
echo "4. Hasil akses Buku::\$jumlahDibuat: " . Buku::$jumlahDibuat . "<br><br>";

Buku::pinjam($buku1);
echo "5. Pengecekan status masing-masing buku:<br>";
echo "- Status \$buku1: " . Buku::getStatusPeminjaman($buku1) . "<br>";
echo "- Status \$buku2: " . Buku::getStatusPeminjaman($buku2) . "<br><br>";

Buku::tampilkanDetail($buku1);
Buku::tampilkanDetail($buku2);