<?= $this->extend('layout/backend') ?>

<?= $this->section('title') ?>
<title>SIA-IPB &mdash; Arus Kas</title>
<?= $this->endSection(); ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header">
        <?= view('laporan/_filter', ['action' => 'aruskas', 'pdfRoute' => 'aruskas/pdf', 'tglawal' => $tglawal, 'tglakhir' => $tglakhir]) ?>
    </div>

    <div class="section-body">
        <div class="card">
            <div class="card-header">
                <h4>Laporan Arus Kas</h4>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-striped table-md">
                        <tbody>
                            <tr><th colspan="2">Arus Kas dari Aktivitas Operasional</th></tr>
                            <?php foreach ($penerimaan as $r) : ?>
                                <tr>
                                    <td class="pl-4"><?= esc($r->tanggal) ?> &mdash; <?= esc($r->deskripsi) ?> (Penerimaan)</td>
                                    <td class="text-right"><?= number_format($r->nominal, 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php foreach ($pengeluaran as $r) : ?>
                                <tr>
                                    <td class="pl-4"><?= esc($r->tanggal) ?> &mdash; <?= esc($r->deskripsi) ?> (Pengeluaran)</td>
                                    <td class="text-right">(<?= number_format($r->nominal, 0, ',', '.') ?>)</td>
                                </tr>
                            <?php endforeach; ?>
                            <tr>
                                <th>Arus Kas Bersih Aktivitas Operasional</th>
                                <th class="text-right"><?= number_format($arus_operasional, 0, ',', '.') ?></th>
                            </tr>

                            <tr><th colspan="2">Arus Kas dari Aktivitas Investasi</th></tr>
                            <?php foreach ($investasi_masuk as $r) : ?>
                                <tr>
                                    <td class="pl-4"><?= esc($r->tanggal) ?> &mdash; <?= esc($r->deskripsi) ?> (Investasi Masuk)</td>
                                    <td class="text-right"><?= number_format($r->nominal, 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php foreach ($investasi_keluar as $r) : ?>
                                <tr>
                                    <td class="pl-4"><?= esc($r->tanggal) ?> &mdash; <?= esc($r->deskripsi) ?> (Investasi Keluar)</td>
                                    <td class="text-right">(<?= number_format($r->nominal, 0, ',', '.') ?>)</td>
                                </tr>
                            <?php endforeach; ?>
                            <tr>
                                <th>Arus Kas Bersih Aktivitas Investasi</th>
                                <th class="text-right"><?= number_format($arus_investasi, 0, ',', '.') ?></th>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>Kenaikan / (Penurunan) Kas Bersih</th>
                                <th class="text-right"><?= number_format($kenaikan_kas, 0, ',', '.') ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>
