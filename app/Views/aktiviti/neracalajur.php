<?= $this->extend('layout/backend') ?>

<?= $this->section('title') ?>
<title>SIA-IPB &mdash; Neraca Lajur</title>
<?= $this->endSection(); ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header">
        <?= view('laporan/_filter', ['action' => 'neracalajur', 'pdfRoute' => 'neracalajur/pdf', 'tglawal' => $tglawal, 'tglakhir' => $tglakhir]) ?>
    </div>

    <div class="section-body">
        <div class="card">
            <div class="card-header">
                <h4>Neraca Lajur</h4>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-sm">
                        <thead>
                            <tr>
                                <th rowspan="2">Kode</th>
                                <th rowspan="2">Nama Akun</th>
                                <th colspan="2" class="text-center">Neraca Saldo</th>
                                <th colspan="2" class="text-center">Penyesuaian</th>
                                <th colspan="2" class="text-center">NSD</th>
                                <th colspan="2" class="text-center">Laba Rugi</th>
                                <th colspan="2" class="text-center">Neraca</th>
                            </tr>
                            <tr>
                                <th class="text-right">D</th><th class="text-right">K</th>
                                <th class="text-right">D</th><th class="text-right">K</th>
                                <th class="text-right">D</th><th class="text-right">K</th>
                                <th class="text-right">D</th><th class="text-right">K</th>
                                <th class="text-right">D</th><th class="text-right">K</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $r) : ?>
                                <tr>
                                    <td><?= esc($r->kode_akun3) ?></td>
                                    <td><?= esc($r->nama_akun3) ?></td>
                                    <td class="text-right"><?= number_format($r->ns_debit, 0, ',', '.') ?></td>
                                    <td class="text-right"><?= number_format($r->ns_kredit, 0, ',', '.') ?></td>
                                    <td class="text-right"><?= number_format($r->ajp_debit, 0, ',', '.') ?></td>
                                    <td class="text-right"><?= number_format($r->ajp_kredit, 0, ',', '.') ?></td>
                                    <td class="text-right"><?= number_format($r->nsd_debit, 0, ',', '.') ?></td>
                                    <td class="text-right"><?= number_format($r->nsd_kredit, 0, ',', '.') ?></td>
                                    <td class="text-right"><?= number_format($r->lr_debit, 0, ',', '.') ?></td>
                                    <td class="text-right"><?= number_format($r->lr_kredit, 0, ',', '.') ?></td>
                                    <td class="text-right"><?= number_format($r->nr_debit, 0, ',', '.') ?></td>
                                    <td class="text-right"><?= number_format($r->nr_kredit, 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="2" class="text-right">Jumlah</th>
                                <th class="text-right"><?= number_format($totals['ns_debit'], 0, ',', '.') ?></th>
                                <th class="text-right"><?= number_format($totals['ns_kredit'], 0, ',', '.') ?></th>
                                <th class="text-right"><?= number_format($totals['ajp_debit'], 0, ',', '.') ?></th>
                                <th class="text-right"><?= number_format($totals['ajp_kredit'], 0, ',', '.') ?></th>
                                <th class="text-right"><?= number_format($totals['nsd_debit'], 0, ',', '.') ?></th>
                                <th class="text-right"><?= number_format($totals['nsd_kredit'], 0, ',', '.') ?></th>
                                <th class="text-right"><?= number_format($totals['lr_debit'], 0, ',', '.') ?></th>
                                <th class="text-right"><?= number_format($totals['lr_kredit'], 0, ',', '.') ?></th>
                                <th class="text-right"><?= number_format($totals['nr_debit'], 0, ',', '.') ?></th>
                                <th class="text-right"><?= number_format($totals['nr_kredit'], 0, ',', '.') ?></th>
                            </tr>
                            <tr>
                                <th colspan="8" class="text-right"><?= $laba_bersih >= 0 ? 'Laba Bersih' : 'Rugi Bersih' ?></th>
                                <th class="text-right"><?= $laba_bersih >= 0 ? number_format($laba_bersih, 0, ',', '.') : '0' ?></th>
                                <th class="text-right"><?= $laba_bersih < 0 ? number_format(abs($laba_bersih), 0, ',', '.') : '0' ?></th>
                                <th class="text-right"><?= $laba_bersih < 0 ? number_format(abs($laba_bersih), 0, ',', '.') : '0' ?></th>
                                <th class="text-right"><?= $laba_bersih >= 0 ? number_format($laba_bersih, 0, ',', '.') : '0' ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>
