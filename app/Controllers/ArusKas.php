<?php

namespace App\Controllers;

use App\Models\ModelAkuntansi;

class ArusKas extends BaseController
{
    public function index()
    {
        $filter = $this->getDateFilter();
        $model  = new ModelAkuntansi();

        return view('laporan/aruskas', $filter + $model->getArusKas($filter['tglawal'], $filter['tglakhir']));
    }

    public function pdf()
    {
        $filter = $this->getDateFilter();
        $model  = new ModelAkuntansi();

        return $this->renderPdf(
            'pdf/aruskas',
            $filter + $model->getArusKas($filter['tglawal'], $filter['tglakhir']),
            'laporan-arus-kas.pdf'
        );
    }
}
