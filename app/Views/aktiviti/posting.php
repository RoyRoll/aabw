<?= $this->extend('layout/backend') ?>

<?= $this->section('title') ?>
<title>SIA-IPB &mdash; Posting (Buku Besar)</title>
<?= $this->endSection(); ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header">
        <?= view('laporan/_filter', ['action' => 'posting', 'pdfRoute' => 'posting/pdf', 'tglawal' => $tglawal, 'tglakhir' => $tglakhir, 'akunList' => $akunList, 'kode_akun3' => $kode_akun3]) ?>
    </div>

    <div class="section-body">
        <?php if ($accounts === []) : ?>
            <div class="card">
                <div class="card-header"><h4>Posting / Buku Besar</h4></div>
                <div class="card-body p-4"><p class="mb-0">Belum ada data transaksi.</p></div>
            </div>
        <?php endif; ?>

        <?php foreach ($accounts as $acc) : ?>
            <div class="card">
                <div class="card-header">
                    <h4><?= esc($acc['kode_akun3']) ?> &mdash; <?= esc($acc['nama_akun3']) ?></h4>
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-striped table-md">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Keterangan</th>
                                    <th class="text-right">Debit</th>
                                    <th class="text-right">Kredit</th>
                                    <th class="text-right">Saldo Debit</th>
                                    <th class="text-right">Saldo Kredit</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($acc['entries'] as $e) : ?>
                                    <tr>
                                        <td><?= esc($e->tanggal) ?></td>
                                        <td><?= esc($e->ketjurnal ?: $e->deskripsi) ?></td>
                                        <td class="text-right"><?= number_format((float) $e->debit, 0, ',', '.') ?></td>
                                        <td class="text-right"><?= number_format((float) $e->kredit, 0, ',', '.') ?></td>
                                        <td class="text-right"><?= number_format((float) $e->saldo_debit, 0, ',', '.') ?></td>
                                        <td class="text-right"><?= number_format((float) $e->saldo_kredit, 0, ',', '.') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?= $this->endSection(); ?>
