<?php

namespace App\Controllers;

use App\Models\ModelAkuntansi;

class JurnalUmum extends BaseController
{
    public function index()
    {
        $filter = $this->getDateFilter();
        $model  = new ModelAkuntansi();

        return view('aktiviti/jurnalumum', $filter + [
            'rows' => $model->getJurnalUmum($filter['tglawal'], $filter['tglakhir']),
        ]);
    }

    public function pdf()
    {
        $filter = $this->getDateFilter();
        $model  = new ModelAkuntansi();

        return $this->renderPdf('pdf/jurnalumum', $filter + [
            'rows' => $model->getJurnalUmum($filter['tglawal'], $filter['tglakhir']),
        ], 'jurnal-umum.pdf');
    }
}
