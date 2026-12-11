<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SeederTransaksi extends Seeder
{
    public function run()
    {
        $entries = [
            ['KW01', '2025-10-01', 'Setoran modal awal pemilik ke kas', 'Modal Awal', '1101', '3101', 50000000, 1, 5],
            ['KW02', '2025-10-02', 'Pembelian peralatan kantor secara tunai', 'Beli Peralatan', '1201', '1101', 12000000, 5, 4],
            ['KW03', '2025-10-03', 'Pembelian perlengkapan kantor secara kredit', 'Beli Perlengkapan', '1103', '2101', 3500000, 5, 5],
            ['KW04', '2025-10-04', 'Pembayaran sewa kantor 6 bulan di muka', 'Sewa Dibayar Dimuka', '1104', '1101', 6000000, 5, 2],
            ['KW05', '2025-10-05', 'Pembayaran premi asuransi kantor 1 tahun', 'Asuransi Dibayar Dimuka', '1105', '1101', 2400000, 5, 2],
            ['KW06', '2025-10-06', 'Penerimaan pendapatan jasa konsultasi tunai', 'Pendapatan Jasa Tunai', '1101', '4101', 15000000, 1, 5],
            ['KW07', '2025-10-07', 'Tagihan jasa audit klien secara kredit', 'Piutang Jasa Audit', '1102', '4101', 8000000, 5, 5],
            ['KW08', '2025-10-08', 'Pelunasan sebagian utang usaha supplier', 'Bayar Utang Usaha', '2101', '1101', 2000000, 5, 2],
            ['KW09', '2025-10-09', 'Penerimaan pelunasan piutang dari klien', 'Pelunasan Piutang', '1101', '1102', 5000000, 1, 5],
            ['KW10', '2025-10-10', 'Pembayaran biaya iklan media sosial', 'Beban Iklan', '5102', '1101', 1500000, 5, 2],
            ['KW11', '2025-10-11', 'Pembayaran tagihan telepon dan internet kantor', 'Beban Telepon', '5104', '1101', 750000, 5, 2],
            ['KW12', '2025-10-12', 'Pembayaran tagihan listrik kantor', 'Beban Listrik', '5105', '1101', 1200000, 5, 2],
            ['KW13', '2025-10-13', 'Penerimaan pendapatan jasa pembukuan tunai', 'Pendapatan Pembukuan', '1101', '4101', 9500000, 1, 5],
            ['KW14', '2025-10-14', 'Penerimaan uang muka jasa tahun depan', 'Pendapatan Diterima Dimuka', '1101', '2103', 4000000, 1, 5],
            ['KW15', '2025-10-15', 'Pembelian tanah untuk perluasan kantor via hipotek', 'Pembelian Tanah Hipotek', '1203', '2201', 30000000, 5, 5],
            ['KW16', '2025-10-16', 'Penerimaan tambahan investasi dana dari pemilik', 'Investasi Masuk', '1101', '3101', 10000000, 3, 5],
            ['KW17', '2025-10-17', 'Penerimaan jasa pelatihan akuntansi secara kredit', 'Piutang Pelatihan', '1102', '4101', 6500000, 5, 5],
            ['KW18', '2025-10-18', 'Penerimaan pendapatan sewa ruang parkir (luar usaha)', 'Pendapatan Luar Usaha', '1101', '4201', 1800000, 1, 5],
            ['KW19', '2025-10-19', 'Pembayaran gaji karyawan bulan berjalan', 'Beban Gaji Karyawan', '5101', '1101', 7500000, 5, 2],
            ['KW20', '2025-10-20', 'Pengambilan prive oleh pemilik untuk keperluan pribadi', 'Prive Pemilik', '3201', '1101', 2500000, 5, 2],
        ];

        $now = date('Y-m-d H:i:s');

        foreach ($entries as $e) {
            $this->db->table('tbl_transaksi')->insert([
                'kwitansi'   => $e[0],
                'tanggal'    => $e[1],
                'deskripsi'  => $e[2],
                'ketjurnal'  => $e[3],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $idTransaksi = $this->db->insertID();

            $this->db->table('tbl_nilai')->insertBatch([
                [
                    'id_transaksi' => $idTransaksi,
                    'kode_akun3'   => $e[4],
                    'debit'        => $e[6],
                    'kredit'       => 0,
                    'id_status'    => $e[7],
                ],
                [
                    'id_transaksi' => $idTransaksi,
                    'kode_akun3'   => $e[5],
                    'debit'        => 0,
                    'kredit'       => $e[6],
                    'id_status'    => $e[8],
                ],
            ]);
        }
    }
}
