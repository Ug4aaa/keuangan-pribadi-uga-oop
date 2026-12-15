<?php

class Keuangan {
    // Property dengan encapsulation (private)
    private $daftarTransaksi = [];
    private $saldoAwal;

    // Constructor untuk inisialisasi data awal
    public function __construct($dataSesi = [], $saldoAwal = 0) {
        $this->daftarTransaksi = $dataSesi;
        $this->saldoAwal = $saldoAwal;
    }

    // Function 1: Validasi dan tambah transaksi baru (menggunakan if & switch-case)
    public function tambahTransaksi($keterangan, $nominal, $jenis, $kategori) {
        // Logika/Validasi 1: Cek input kosong atau nominal tidak valid
        if (empty(trim($keterangan)) || $nominal <= 0) {
            return [
                'status' => false,
                'pesan'  => 'Keterangan tidak boleh kosong dan nominal harus lebih dari 0!'
            ];
        }

        // Logika 2: Menentukan label atau catatan khusus berdasarkan kategori (switch-case)
        $catatanKategori = '';
        switch ($kategori) {
            case 'Makan':
                $catatanKategori = 'Konsumsi Harian';
                break;
            case 'Transportasi':
                $catatanKategori = 'Mobilitas';
                break;
            case 'Gaji/Uang Saku':
                $catatanKategori = 'Pemasukan Rutin';
                break;
            case 'Belanja':
                $catatanKategori = 'Kebutuhan / Gaya Hidup';
                break;
            default:
                $catatanKategori = 'Lain-lain';
                break;
        }

        // Logika/Validasi 3: Cek apakah saldo cukup jika melakukan pengeluaran
        $saldoSekarang = $this->hitungSaldoAkhir();
        if ($jenis == 'keluar' && $nominal > $saldoSekarang) {
            return [
                'status' => false,
                'pesan'  => 'Gagal! Saldo saat ini tidak mencukupi untuk pengeluaran tersebut.'
            ];
        }

        // Simpan ke dalam array transaksi
        $this->daftarTransaksi[] = [
            'tanggal'    => date('d-m-Y H:i'),
            'keterangan' => htmlspecialchars($keterangan),
            'nominal'    => (int)$nominal,
            'jenis'      => $jenis,
            'kategori'   => $kategori,
            'catatan'    => $catatanKategori
        ];

        return [
            'status' => true,
            'pesan'  => 'Data transaksi berhasil dicatat.'
        ];
    }

    // Function 2: Menghitung total pemasukan atau pengeluaran menggunakan perulangan (foreach)
    public function hitungTotal($jenisDicari) {
        $total = 0;
        foreach ($this->daftarTransaksi as $item) {
            if ($item['jenis'] == $jenisDicari) {
                $total += $item['nominal'];
            }
        }
        return $total;
    }

    // Function 3: Menghitung sisa saldo akhir
    public function hitungSaldoAkhir() {
        $masuk = $this->hitungTotal('masuk');
        $keluar = $this->hitungTotal('keluar');
        return ($this->saldoAwal + $masuk) - $keluar;
    }

    // Function 4: Mengambil seluruh daftar transaksi (Getter)
    public function getSemuaTransaksi() {
        return $this->daftarTransaksi;
    }

    // Function 5: Evaluasi kondisi keuangan (Logika tambahan untuk status kesehatan dompet)
    public function cekStatusKeuangan() {
        $saldo = $this->hitungSaldoAkhir();
        if ($saldo >= 500000) {
            return ['Aman', 'success'];
        } elseif ($saldo > 0 && $saldo < 500000) {
            return ['Menipis, harap berhemat', 'warning'];
        } else {
            return ['Kosong / Belum ada saldo', 'danger'];
        }
    }
}
?>