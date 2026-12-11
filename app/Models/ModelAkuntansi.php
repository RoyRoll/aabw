<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelAkuntansi extends Model
{
    public function getJurnalUmum(?string $tglawal = null, ?string $tglakhir = null): array
    {
        $builder = $this->db->table('tbl_nilai n')
            ->select('t.id_transaksi, t.kwitansi, t.tanggal, t.deskripsi, t.ketjurnal, n.kode_akun3, a.nama_akun3, n.debit, n.kredit')
            ->join('tbl_transaksi t', 't.id_transaksi = n.id_transaksi')
            ->join('akun3s a', 'a.kode_akun3 = n.kode_akun3', 'left')
            ->orderBy('t.tanggal', 'ASC')
            ->orderBy('t.id_transaksi', 'ASC')
            ->orderBy('n.id_nilai', 'ASC');

        $this->applyDateRange($builder, 't.tanggal', $tglawal, $tglakhir);

        return $builder->get()->getResult();
    }

    public function getBukuBesar(?string $tglawal = null, ?string $tglakhir = null, ?string $kodeAkun3 = null): array
    {
        $akunList = $this->db->table('akun3s')
            ->orderBy('kode_akun3', 'ASC')
            ->get()
            ->getResult();

        $builder = $this->db->table('tbl_nilai n')
            ->select('t.tanggal, t.kwitansi, t.deskripsi, t.ketjurnal, n.kode_akun3, a.nama_akun3, a.kode_akun1, n.debit, n.kredit')
            ->join('tbl_transaksi t', 't.id_transaksi = n.id_transaksi')
            ->join('akun3s a', 'a.kode_akun3 = n.kode_akun3', 'left')
            ->orderBy('n.kode_akun3', 'ASC')
            ->orderBy('t.tanggal', 'ASC')
            ->orderBy('n.id_nilai', 'ASC');

        $this->applyDateRange($builder, 't.tanggal', $tglawal, $tglakhir);

        if ($kodeAkun3 !== null && $kodeAkun3 !== '') {
            $builder->where('n.kode_akun3', $kodeAkun3);
        }

        $rows = $builder->get()->getResult();

        $grouped = [];
        foreach ($rows as $row) {
            $kode = (string) $row->kode_akun3;
            if (! isset($grouped[$kode])) {
                $grouped[$kode] = [
                    'kode_akun3' => $kode,
                    'nama_akun3' => $row->nama_akun3 ?? '-',
                    'kode_akun1' => (string) ($row->kode_akun1 ?? '1'),
                    'saldo'      => 0.0,
                    'entries'    => [],
                ];
            }

            $debit  = (float) $row->debit;
            $kredit = (float) $row->kredit;

            // Normal debit for Aktiva (1), Beban (5), and Prive (3201)
            $isNormalDebit = in_array((string) ($row->kode_akun1 ?? ''), ['1', '5'], true) || $kode === '3201';
            $grouped[$kode]['saldo'] += $isNormalDebit ? ($debit - $kredit) : ($kredit - $debit);

            $saldoVal = $grouped[$kode]['saldo'];
            $entry    = clone $row;
            if ($isNormalDebit) {
                $entry->saldo_debit  = $saldoVal >= 0 ? $saldoVal : 0.0;
                $entry->saldo_kredit = $saldoVal < 0 ? abs($saldoVal) : 0.0;
            } else {
                $entry->saldo_kredit = $saldoVal >= 0 ? $saldoVal : 0.0;
                $entry->saldo_debit  = $saldoVal < 0 ? abs($saldoVal) : 0.0;
            }

            $grouped[$kode]['entries'][] = $entry;
        }

        return [
            'akunList' => $akunList,
            'accounts' => $grouped,
        ];
    }

    public function getNeracaSaldo(?string $tglawal = null, ?string $tglakhir = null): array
    {
        $rows = $this->aggregateByAccount('tbl_nilai', 'tbl_transaksi', 'id_transaksi', $tglawal, $tglakhir);
        $result = [];

        foreach ($rows as $row) {
            $net = (float) $row->total_debit - (float) $row->total_kredit;
            if (abs($net) < 0.0001 && (float) $row->total_debit == 0.0 && (float) $row->total_kredit == 0.0) {
                continue;
            }
            $result[] = (object) [
                'kode_akun3' => $row->kode_akun3,
                'nama_akun3' => $row->nama_akun3,
                'kode_akun1' => $row->kode_akun1,
                'kode_akun2' => $row->kode_akun2,
                'debit'      => $net >= 0 ? $net : 0.0,
                'kredit'     => $net < 0 ? abs($net) : 0.0,
            ];
        }

        return $result;
    }

    public function getNeracaLajur(?string $tglawal = null, ?string $tglakhir = null): array
    {
        $nsRows  = $this->aggregateByAccount('tbl_nilai', 'tbl_transaksi', 'id_transaksi', $tglawal, $tglakhir);
        $ajpRows = $this->aggregateByAccount('tbl_nilaipenyesuaian', 'tbl_penyesuaian', 'id_penyesuaian', $tglawal, $tglakhir);

        $nsMap = [];
        foreach ($nsRows as $r) {
            $nsMap[(string) $r->kode_akun3] = $r;
        }

        $ajpMap = [];
        foreach ($ajpRows as $r) {
            $ajpMap[(string) $r->kode_akun3] = $r;
        }

        $akunList = $this->db->table('akun3s')
            ->orderBy('kode_akun3', 'ASC')
            ->get()
            ->getResult();

        $rows = [];
        $totals = [
            'ns_debit'  => 0.0, 'ns_kredit'  => 0.0,
            'ajp_debit' => 0.0, 'ajp_kredit' => 0.0,
            'nsd_debit' => 0.0, 'nsd_kredit' => 0.0,
            'lr_debit'  => 0.0, 'lr_kredit'  => 0.0,
            'nr_debit'  => 0.0, 'nr_kredit'  => 0.0,
        ];

        foreach ($akunList as $akun) {
            $kode = (string) $akun->kode_akun3;
            $nsNet  = isset($nsMap[$kode]) ? ((float) $nsMap[$kode]->total_debit - (float) $nsMap[$kode]->total_kredit) : 0.0;
            $ajpNet = isset($ajpMap[$kode]) ? ((float) $ajpMap[$kode]->total_debit - (float) $ajpMap[$kode]->total_kredit) : 0.0;

            if (abs($nsNet) < 0.0001 && abs($ajpNet) < 0.0001) {
                continue;
            }

            $nsdNet = $nsNet + $ajpNet;
            $kode1  = (string) $akun->kode_akun1;

            $item = (object) [
                'kode_akun3' => $akun->kode_akun3,
                'nama_akun3' => $akun->nama_akun3,
                'kode_akun1' => $kode1,
                'kode_akun2' => (string) $akun->kode_akun2,
                'ns_debit'   => $nsNet >= 0 ? $nsNet : 0.0,
                'ns_kredit'  => $nsNet < 0 ? abs($nsNet) : 0.0,
                'ajp_debit'  => $ajpNet >= 0 ? $ajpNet : 0.0,
                'ajp_kredit' => $ajpNet < 0 ? abs($ajpNet) : 0.0,
                'nsd_debit'  => $nsdNet >= 0 ? $nsdNet : 0.0,
                'nsd_kredit' => $nsdNet < 0 ? abs($nsdNet) : 0.0,
                'lr_debit'   => 0.0,
                'lr_kredit'  => 0.0,
                'nr_debit'   => 0.0,
                'nr_kredit'  => 0.0,
            ];

            if (in_array($kode1, ['4', '5'], true)) {
                $item->lr_debit  = $item->nsd_debit;
                $item->lr_kredit = $item->nsd_kredit;
            } else {
                $item->nr_debit  = $item->nsd_debit;
                $item->nr_kredit = $item->nsd_kredit;
            }

            foreach ($totals as $k => $v) {
                $totals[$k] += $item->$k;
            }

            $rows[] = $item;
        }

        $labaBersih = $totals['lr_kredit'] - $totals['lr_debit'];

        return [
            'rows'        => $rows,
            'totals'      => $totals,
            'laba_bersih' => $labaBersih,
        ];
    }

    public function getLaporanKeuangan(?string $tglawal = null, ?string $tglakhir = null): array
    {
        $lajur = $this->getNeracaLajur($tglawal, $tglakhir);

        $pendapatan = [];
        $beban      = [];
        $aktiva     = [];
        $kewajiban  = [];
        $modalItems = [];
        $priveItems = [];

        $totalPendapatan = 0.0;
        $totalBeban      = 0.0;
        $totalAktiva     = 0.0;
        $totalKewajiban  = 0.0;
        $modalAwal       = 0.0;
        $totalPrive      = 0.0;

        foreach ($lajur['rows'] as $row) {
            $netDebit  = $row->nsd_debit - $row->nsd_kredit; // positive = debit, negative = credit
            $netKredit = -$netDebit;

            switch ($row->kode_akun1) {
                case '4':
                    $pendapatan[] = (object) ['kode_akun3' => $row->kode_akun3, 'nama_akun3' => $row->nama_akun3, 'jumlah' => $netKredit];
                    $totalPendapatan += $netKredit;
                    break;
                case '5':
                    $beban[] = (object) ['kode_akun3' => $row->kode_akun3, 'nama_akun3' => $row->nama_akun3, 'jumlah' => $netDebit];
                    $totalBeban += $netDebit;
                    break;
                case '1':
                    $aktiva[] = (object) ['kode_akun3' => $row->kode_akun3, 'nama_akun3' => $row->nama_akun3, 'jumlah' => $netDebit];
                    $totalAktiva += $netDebit;
                    break;
                case '2':
                    $kewajiban[] = (object) ['kode_akun3' => $row->kode_akun3, 'nama_akun3' => $row->nama_akun3, 'jumlah' => $netKredit];
                    $totalKewajiban += $netKredit;
                    break;
                case '3':
                    if ($row->kode_akun2 === '32' || (string) $row->kode_akun3 === '3201') {
                        $priveItems[] = (object) ['kode_akun3' => $row->kode_akun3, 'nama_akun3' => $row->nama_akun3, 'jumlah' => $netDebit];
                        $totalPrive += $netDebit;
                    } else {
                        $modalItems[] = (object) ['kode_akun3' => $row->kode_akun3, 'nama_akun3' => $row->nama_akun3, 'jumlah' => $netKredit];
                        $modalAwal += $netKredit;
                    }
                    break;
            }
        }

        $labaBersih = $totalPendapatan - $totalBeban;
        $modalAkhir = $modalAwal + $labaBersih - $totalPrive;

        return [
            'pendapatan'            => $pendapatan,
            'total_pendapatan'      => $totalPendapatan,
            'beban'                 => $beban,
            'total_beban'           => $totalBeban,
            'laba_bersih'           => $labaBersih,
            'modal_items'           => $modalItems,
            'modal_awal'            => $modalAwal,
            'prive_items'           => $priveItems,
            'total_prive'           => $totalPrive,
            'modal_akhir'           => $modalAkhir,
            'aktiva'                => $aktiva,
            'total_aktiva'          => $totalAktiva,
            'kewajiban'             => $kewajiban,
            'total_kewajiban'       => $totalKewajiban,
            'total_kewajiban_modal' => $totalKewajiban + $modalAkhir,
        ];
    }

    public function getArusKas(?string $tglawal = null, ?string $tglakhir = null): array
    {
        $builder = $this->db->table('tbl_nilai n')
            ->select('t.tanggal, t.deskripsi, s.id_status, s.status, a.kode_akun3, a.nama_akun3, n.debit, n.kredit')
            ->join('tbl_transaksi t', 't.id_transaksi = n.id_transaksi')
            ->join('tbl_status s', 's.id_status = n.id_status')
            ->join('akun3s a', 'a.kode_akun3 = n.kode_akun3', 'left')
            ->whereIn('n.id_status', [1, 2, 3, 4])
            ->orderBy('t.tanggal', 'ASC');

        $this->applyDateRange($builder, 't.tanggal', $tglawal, $tglakhir);

        $rows = $builder->get()->getResult();

        $penerimaan      = [];
        $pengeluaran     = [];
        $investasiMasuk  = [];
        $investasiKeluar = [];

        $totPenerimaan      = 0.0;
        $totPengeluaran     = 0.0;
        $totInvestasiMasuk  = 0.0;
        $totInvestasiKeluar = 0.0;

        foreach ($rows as $row) {
            $nominal = (float) $row->debit > 0 ? (float) $row->debit : (float) $row->kredit;
            $row->nominal = $nominal;

            switch ((int) $row->id_status) {
                case 1:
                    $penerimaan[] = $row;
                    $totPenerimaan += $nominal;
                    break;
                case 2:
                    $pengeluaran[] = $row;
                    $totPengeluaran += $nominal;
                    break;
                case 3:
                    $investasiMasuk[] = $row;
                    $totInvestasiMasuk += $nominal;
                    break;
                case 4:
                    $investasiKeluar[] = $row;
                    $totInvestasiKeluar += $nominal;
                    break;
            }
        }

        $arusOperasional = $totPenerimaan - $totPengeluaran;
        $arusInvestasi   = $totInvestasiMasuk - $totInvestasiKeluar;

        return [
            'penerimaan'            => $penerimaan,
            'pengeluaran'           => $pengeluaran,
            'investasi_masuk'       => $investasiMasuk,
            'investasi_keluar'      => $investasiKeluar,
            'total_penerimaan'      => $totPenerimaan,
            'total_pengeluaran'     => $totPengeluaran,
            'total_investasi_masuk' => $totInvestasiMasuk,
            'total_investasi_keluar'=> $totInvestasiKeluar,
            'arus_operasional'      => $arusOperasional,
            'arus_investasi'        => $arusInvestasi,
            'kenaikan_kas'          => $arusOperasional + $arusInvestasi,
        ];
    }

    private function aggregateByAccount(
        string $detailTable,
        string $headerTable,
        string $joinKey,
        ?string $tglawal,
        ?string $tglakhir
    ): array {
        $builder = $this->db->table($detailTable . ' d')
            ->select('a.kode_akun3, a.nama_akun3, a.kode_akun1, a.kode_akun2, COALESCE(SUM(d.debit), 0) AS total_debit, COALESCE(SUM(d.kredit), 0) AS total_kredit')
            ->join($headerTable . ' h', "h.$joinKey = d.$joinKey")
            ->join('akun3s a', 'a.kode_akun3 = d.kode_akun3')
            ->groupBy('a.kode_akun3, a.nama_akun3, a.kode_akun1, a.kode_akun2')
            ->orderBy('a.kode_akun3', 'ASC');

        $this->applyDateRange($builder, 'h.tanggal', $tglawal, $tglakhir);

        return $builder->get()->getResult();
    }

    private function applyDateRange($builder, string $column, ?string $tglawal, ?string $tglakhir): void
    {
        if ($tglawal !== null && $tglawal !== '') {
            $builder->where("$column >=", $tglawal);
        }
        if ($tglakhir !== null && $tglakhir !== '') {
            $builder->where("$column <=", $tglakhir);
        }
    }
}
