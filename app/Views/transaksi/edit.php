<?= $this->extend('layout/backend') ?>

<?= $this->section('title') ?>
<title>SIA-IPB &mdash; Edit Transaksi</title>
<?= $this->endSection(); ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header">
        <a href="<?= site_url('transaksi') ?>" class="btn btn-primary"> Back</a>
    </div>
    <div class="section-body">
        <div class="card">
            <div class="card-header">
                <h4>Edit Data Transaksi</h4>
            </div>
            <div class="card-body p-4">
                <form method="post" action="<?= site_url('transaksi/' . $dttransaksi->id_transaksi) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="PUT">

                    <div class="form-group">
                        <label>Kwitansi</label>
                        <input type="text" class="form-control" name="kwitansi" value="<?= esc($dttransaksi->kwitansi) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" class="form-control" name="tanggal" value="<?= esc($dttransaksi->tanggal) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <input type="text" class="form-control" name="deskripsi" value="<?= esc($dttransaksi->deskripsi) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Keterangan Jurnal</label>
                        <input type="text" class="form-control" name="ketjurnal" value="<?= esc($dttransaksi->ketjurnal) ?>" required>
                    </div>

                    <div class="box-body">
                        <table class="table table-bordered" id="tableloop">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Akun</th>
                                    <th>Debit</th>
                                    <th>Kredit</th>
                                    <th>Status</th>
                                    <th>
                                        <button type="button" class="btn btn-primary btn-sm btn-block" id="Barisbaru"><i class="fa fa-plus"></i> Add Baris</button>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($dtnilai as $key => $item) : ?>
                                    <tr>
                                        <td class="text-center"><?= $key + 1 ?></td>
                                        <td>
                                            <select class="form-control" name="kode_akun3[]" required>
                                                <option value="">Pilih Data</option>
                                                <?php foreach ($dtakun3 as $akun) : ?>
                                                    <option value="<?= $akun->kode_akun3 ?>" <?= $item->kode_akun3 == $akun->kode_akun3 ? 'selected' : '' ?>>
                                                        <?= $akun->kode_akun3 ?> | <?= esc($akun->nama_akun3) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </td>
                                        <td><input type="number" name="debit[]" class="form-control debit" value="<?= $item->debit ?>" required></td>
                                        <td><input type="number" name="kredit[]" class="form-control kredit" value="<?= $item->kredit ?>" required></td>
                                        <td>
                                            <select class="form-control" name="id_status[]" required>
                                                <option value="">Pilih Data</option>
                                                <?php foreach ($dtstatus as $st) : ?>
                                                    <option value="<?= $st->id_status ?>" <?= $item->id_status == $st->id_status ? 'selected' : '' ?>>
                                                        <?= esc($st->status) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-sm btn-warning HapusBaris" title="Hapus Baris"><i class="fas fa-times"></i></button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Update</button>
                        <button type="reset" class="btn btn-secondary"> Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>
