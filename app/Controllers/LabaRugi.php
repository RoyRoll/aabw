<?php

namespace App\Controllers;

use App\Models\ModelAkuntansi;

class LabaRugi extends BaseController
{
    public function index()
    {
        $filter = $this->getDateFilter();
        $model  = new ModelAkuntansi();

        return view('laporan/labarugi', $filter + $model->getLaporanKeuangan($filter['tglawal'], $filter['tglakhir']));
    }

    public function pdf()
    {
        $filter = $this->getDateFilter();
        $model  = new ModelAkuntansi();

        return $this->renderPdf(
            'pdf/labarugi',
            $filter + $model->getLaporanKeuangan($filter['tglawal'], $filter['tglakhir']),
            'laporan-laba-rugi.pdf'
        );
    }
}
