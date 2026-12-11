<?= $this->extend('layout/backend') ?>

<?= $this->section('title') ?>
<title>SIA-IPB &mdash; Neraca</title>
<?= $this->endSection(); ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header">
        <?= view('laporan/_filter', ['action' => 'neraca', 'pdfRoute' => 'neraca/pdf', 'tglawal' => $tglawal, 'tglakhir' => $tglakhir]) ?>
    </div>

    <div class="section-body">
        <div class="card">
            <div class="card-header">
                <h4>Laporan Neraca</h4>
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
                            <tr><th colspan="3">Aktiva</th></tr>
                            <?php foreach ($aktiva as $a) : ?>
                                <tr>
                                    <td class="pl-4"><?= esc($a->kode_akun3) ?> &mdash; <?= esc($a->nama_akun3) ?></td>
                                    <td class="text-right"><?= number_format($a->jumlah, 0, ',', '.') ?></td>
                                    <td></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr>
                                <th>Total Aktiva</th>
                                <td></td>
                                <th class="text-right"><?= number_format($total_aktiva, 0, ',', '.') ?></th>
                            </tr>

                            <tr><th colspan="3">Kewajiban &amp; Modal</th></tr>
                            <?php foreach ($kewajiban as $k) : ?>
                                <tr>
                                    <td class="pl-4"><?= esc($k->kode_akun3) ?> &mdash; <?= esc($k->nama_akun3) ?></td>
                                    <td class="text-right"><?= number_format($k->jumlah, 0, ',', '.') ?></td>
                                    <td></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr>
                                <td class="pl-4">Modal Akhir</td>
                                <td class="text-right"><?= number_format($modal_akhir, 0, ',', '.') ?></td>
                                <td></td>
                            </tr>
                            <tr>
                                <th>Total Kewajiban &amp; Modal</th>
                                <td></td>
                                <th class="text-right"><?= number_format($total_kewajiban_modal, 0, ',', '.') ?></th>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>
