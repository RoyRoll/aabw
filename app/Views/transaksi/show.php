<?= $this->extend('layout/backend') ?>

<?= $this->section('title') ?>
<title>SIA-IPB &mdash; Detail Transaksi</title>
<?= $this->endSection(); ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header">
        <a href="<?= site_url('transaksi') ?>" class="btn btn-primary"> Back</a>
    </div>
    <div class="section-body">
        <div class="card">
            <div class="card-header">
                <h4>Detail Transaksi <?= esc($dttransaksi->kwitansi) ?></h4>
            </div>
            <div class="card-body p-4">
                <table class="table table-sm table-borderless mb-4" style="max-width: 500px;">
                    <tr><th style="width:150px">Kwitansi</th><td>: <?= esc($dttransaksi->kwitansi) ?></td></tr>
                    <tr><th>Tanggal</th><td>: <?= esc($dttransaksi->tanggal) ?></td></tr>
                    <tr><th>Deskripsi</th><td>: <?= esc($dttransaksi->deskripsi) ?></td></tr>
                    <tr><th>Ket Jurnal</th><td>: <?= esc($dttransaksi->ketjurnal) ?></td></tr>
                </table>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Akun</th>
                                <th>Nama Akun</th>
                                <th class="text-right">Debit</th>
                                <th class="text-right">Kredit</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($dtnilai as $key => $row) : ?>
                                <tr>
                                    <td><?= $key + 1 ?></td>
                                    <td><?= esc($row->kode_akun3) ?></td>
                                    <td><?= esc($row->nama_akun3 ?? '-') ?></td>
                                    <td class="text-right"><?= number_format((float) $row->debit, 0, ',', '.') ?></td>
                                    <td class="text-right"><?= number_format((float) $row->kredit, 0, ',', '.') ?></td>
                                    <td><?= esc($row->status ?? '-') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>
