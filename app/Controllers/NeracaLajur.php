<?php

namespace App\Controllers;

use App\Models\ModelAkuntansi;

class NeracaLajur extends BaseController
{
    public function index()
    {
        $filter = $this->getDateFilter();
        $model  = new ModelAkuntansi();

        return view('aktiviti/neracalajur', $filter + $model->getNeracaLajur($filter['tglawal'], $filter['tglakhir']));
    }

    public function pdf()
    {
        $filter = $this->getDateFilter();
        $model  = new ModelAkuntansi();

        return $this->renderPdf(
            'pdf/neracalajur',
            $filter + $model->getNeracaLajur($filter['tglawal'], $filter['tglakhir']),
            'neraca-lajur.pdf',
            'landscape'
        );
    }
}
