<?php

namespace App\Controllers;

use App\Models\ModelAkuntansi;

class Posting extends BaseController
{
    public function index()
    {
        $filter    = $this->getDateFilter();
        $kodeAkun3 = (string) ($this->request->getGet('kode_akun3') ?? '');
        $model     = new ModelAkuntansi();

        return view('aktiviti/posting', $filter + [
            'kode_akun3' => $kodeAkun3,
        ] + $model->getBukuBesar($filter['tglawal'], $filter['tglakhir'], $kodeAkun3));
    }

    public function pdf()
    {
        $filter    = $this->getDateFilter();
        $kodeAkun3 = (string) ($this->request->getGet('kode_akun3') ?? '');
        $model     = new ModelAkuntansi();

        return $this->renderPdf('pdf/posting', $filter + [
            'kode_akun3' => $kodeAkun3,
        ] + $model->getBukuBesar($filter['tglawal'], $filter['tglakhir'], $kodeAkun3), 'posting-buku-besar.pdf');
    }
}
