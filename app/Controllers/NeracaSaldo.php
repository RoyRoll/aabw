<?php

namespace App\Controllers;

use App\Models\ModelAkuntansi;

class NeracaSaldo extends BaseController
{
    public function index()
    {
        $filter = $this->getDateFilter();
        $model  = new ModelAkuntansi();

        return view('aktiviti/neracasaldo', $filter + [
            'rows' => $model->getNeracaSaldo($filter['tglawal'], $filter['tglakhir']),
        ]);
    }

    public function pdf()
    {
        $filter = $this->getDateFilter();
        $model  = new ModelAkuntansi();

        return $this->renderPdf('pdf/neracasaldo', $filter + [
            'rows' => $model->getNeracaSaldo($filter['tglawal'], $filter['tglakhir']),
        ], 'neraca-saldo.pdf');
    }
}
