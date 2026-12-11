<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SeederPenyesuaian extends Seeder
{
    public function run()
    {
        $adjustments = [
            ['2026-12-31', 'Penyesuaian pemakaian perlengkapan kantor akhir periode', 'AJP Perlengkapan', '5108', '1103', 1200000],
            ['2026-12-31', 'Penyesuaian beban sewa kantor bulan Desember', 'AJP Beban Sewa', '5106', '1104', 1000000],
            ['2026-12-31', 'Penyesuaian penyusutan peralatan kantor', 'AJP Penyusutan', '5107', '1202', 500000],
            ['2026-12-31', 'Penyesuaian gaji karyawan yang masih harus dibayar', 'AJP Utang Gaji', '5101', '2102', 800000],
        ];

        $now = date('Y-m-d H:i:s');

        foreach ($adjustments as $adj) {
            $this->db->table('tbl_penyesuaian')->insert([
                'tanggal'    => $adj[0],
                'deskripsi'  => $adj[1],
                'ketjurnal'  => $adj[2],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $idPenyesuaian = $this->db->insertID();

            $this->db->table('tbl_nilaipenyesuaian')->insertBatch([
                [
                    'id_penyesuaian' => $idPenyesuaian,
                    'kode_akun3'     => $adj[3],
                    'debit'          => $adj[5],
                    'kredit'         => 0,
                    'id_status'      => 5,
                ],
                [
                    'id_penyesuaian' => $idPenyesuaian,
                    'kode_akun3'     => $adj[4],
                    'debit'          => 0,
                    'kredit'         => $adj[5],
                    'id_status'      => 5,
                ],
            ]);
        }
    }
}
