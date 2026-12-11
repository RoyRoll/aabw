<?= $this->extend('layout/backend') ?>

<?= $this->section('title') ?>
<title>SIA-IPB &mdash; Laba Rugi</title>
<?= $this->endSection(); ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header">
        <?= view('laporan/_filter', ['action' => 'labarugi', 'pdfRoute' => 'labarugi/pdf', 'tglawal' => $tglawal, 'tglakhir' => $tglakhir]) ?>
    </div>

    <div class="section-body">
        <div class="card">
            <div class="card-header">
                <h4>Laporan Laba Rugi</h4>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-striped table-md">
                        <thead>
                            <tr>
                                <th>Keterangan</th>
                                <th class="text-right">Jumlah</th>
                                <th class="text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><th colspan="3">Pendapatan</th></tr>
                            <?php foreach ($pendapatan as $p) : ?>
                                <tr>
                                    <td class="pl-4"><?= esc($p->kode_akun3) ?> &mdash; <?= esc($p->nama_akun3) ?></td>
                                    <td class="text-right"><?= number_format($p->jumlah, 0, ',', '.') ?></td>
                                    <td></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr>
                                <th>Total Pendapatan</th>
                                <td></td>
                                <th class="text-right"><?= number_format($total_pendapatan, 0, ',', '.') ?></th>
                            </tr>

                            <tr><th colspan="3">Beban</th></tr>
                            <?php foreach ($beban as $b) : ?>
                                <tr>
                                    <td class="pl-4"><?= esc($b->kode_akun3) ?> &mdash; <?= esc($b->nama_akun3) ?></td>
                                    <td class="text-right"><?= number_format($b->jumlah, 0, ',', '.') ?></td>
                                    <td></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr>
                                <th>Total Beban</th>
                                <td></td>
                                <th class="text-right"><?= number_format($total_beban, 0, ',', '.') ?></th>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="2"><?= $laba_bersih >= 0 ? 'Laba Bersih' : 'Rugi Bersih' ?></th>
                                <th class="text-right"><?= number_format($laba_bersih, 0, ',', '.') ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>
