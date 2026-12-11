<?= $this->extend('layout/backend') ?>

<?= $this->section('title') ?>
<title>SIA-IPB &mdash; Neraca Saldo</title>
<?= $this->endSection(); ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header">
        <?= view('laporan/_filter', ['action' => 'neracasaldo', 'pdfRoute' => 'neracasaldo/pdf', 'tglawal' => $tglawal, 'tglakhir' => $tglakhir]) ?>
    </div>

    <div class="section-body">
        <div class="card">
            <div class="card-header">
                <h4>Neraca Saldo</h4>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-striped table-md">
                        <thead>
                            <tr>
                                <th>Kode Akun</th>
                                <th>Nama Akun</th>
                                <th class="text-right">Debit</th>
                                <th class="text-right">Kredit</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $totDebit = 0; $totKredit = 0; ?>
                            <?php foreach ($rows as $r) : ?>
                                <?php $totDebit += $r->debit; $totKredit += $r->kredit; ?>
                                <tr>
                                    <td><?= esc($r->kode_akun3) ?></td>
                                    <td><?= esc($r->nama_akun3) ?></td>
                                    <td class="text-right"><?= number_format($r->debit, 0, ',', '.') ?></td>
                                    <td class="text-right"><?= number_format($r->kredit, 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="2" class="text-right">Total</th>
                                <th class="text-right"><?= number_format($totDebit, 0, ',', '.') ?></th>
                                <th class="text-right"><?= number_format($totKredit, 0, ',', '.') ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>
