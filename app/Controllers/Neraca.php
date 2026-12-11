<?php

namespace App\Controllers;

use App\Models\ModelAkuntansi;

class Neraca extends BaseController
{
    public function index()
    {
        $filter = $this->getDateFilter();
        $model  = new ModelAkuntansi();

        return view('laporan/neraca', $filter + $model->getLaporanKeuangan($filter['tglawal'], $filter['tglakhir']));
    }

    public function pdf()
    {
        $filter = $this->getDateFilter();
        $model  = new ModelAkuntansi();

        return $this->renderPdf(
            'pdf/neraca',
            $filter + $model->getLaporanKeuangan($filter['tglawal'], $filter['tglakhir']),
            'laporan-neraca.pdf'
        );
    }
}
