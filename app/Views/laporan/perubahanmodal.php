<?= $this->extend('layout/backend') ?>

<?= $this->section('title') ?>
<title>SIA-IPB &mdash; Perubahan Modal</title>
<?= $this->endSection(); ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header">
        <?= view('laporan/_filter', ['action' => 'perubahanmodal', 'pdfRoute' => 'perubahanmodal/pdf', 'tglawal' => $tglawal, 'tglakhir' => $tglakhir]) ?>
    </div>

    <div class="section-body">
        <div class="card">
            <div class="card-header">
                <h4>Laporan Perubahan Modal</h4>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-striped table-md">
                        <tbody>
                            <tr>
                                <td>Modal Awal</td>
                                <td class="text-right"><?= number_format($modal_awal, 0, ',', '.') ?></td>
                            </tr>
                            <tr>
                                <td><?= $laba_bersih >= 0 ? 'Laba Bersih' : 'Rugi Bersih' ?></td>
                                <td class="text-right"><?= number_format($laba_bersih, 0, ',', '.') ?></td>
                            </tr>
                            <tr>
                                <td>Prive</td>
                                <td class="text-right">(<?= number_format($total_prive, 0, ',', '.') ?>)</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>Modal Akhir</th>
                                <th class="text-right"><?= number_format($modal_akhir, 0, ',', '.') ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>
