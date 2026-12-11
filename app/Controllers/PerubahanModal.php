<?php

namespace App\Controllers;

use App\Models\ModelAkuntansi;

class PerubahanModal extends BaseController
{
    public function index()
    {
        $filter = $this->getDateFilter();
        $model  = new ModelAkuntansi();

        return view('laporan/perubahanmodal', $filter + $model->getLaporanKeuangan($filter['tglawal'], $filter['tglakhir']));
    }

    public function pdf()
    {
        $filter = $this->getDateFilter();
        $model  = new ModelAkuntansi();

        return $this->renderPdf(
            'pdf/perubahanmodal',
            $filter + $model->getLaporanKeuangan($filter['tglawal'], $filter['tglakhir']),
            'laporan-perubahan-modal.pdf'
        );
    }
}
