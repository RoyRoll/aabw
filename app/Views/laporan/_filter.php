<form action="<?= site_url($action) ?>" method="get" class="form-inline w-100">
    <div class="form-group mr-2 mb-2">
        <label class="mr-2">Tanggal Awal</label>
        <input type="date" name="tglawal" class="form-control" value="<?= esc($tglawal ?? '') ?>">
    </div>
    <div class="form-group mr-2 mb-2">
        <label class="mr-2">Tanggal Akhir</label>
        <input type="date" name="tglakhir" class="form-control" value="<?= esc($tglakhir ?? '') ?>">
    </div>
    <?php if (! empty($akunList ?? null)) : ?>
        <div class="form-group mr-2 mb-2">
            <label class="mr-2">Akun</label>
            <select name="kode_akun3" class="form-control">
                <option value="">Semua Akun</option>
                <?php foreach ($akunList as $a) : ?>
                    <option value="<?= esc($a->kode_akun3) ?>" <?= ($kode_akun3 ?? '') == $a->kode_akun3 ? 'selected' : '' ?>>
                        <?= esc($a->kode_akun3) ?> | <?= esc($a->nama_akun3) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    <?php endif; ?>
    <button type="submit" class="btn btn-primary mr-2 mb-2"><i class="fas fa-filter"></i> Tampilkan</button>
    <?php
    $pdfParams = array_filter([
        'tglawal'    => $tglawal ?? '',
        'tglakhir'   => $tglakhir ?? '',
        'kode_akun3' => $kode_akun3 ?? '',
    ], static fn ($v) => $v !== '');
    $pdfUrl = site_url($pdfRoute) . ($pdfParams !== [] ? '?' . http_build_query($pdfParams) : '');
    ?>
    <a href="<?= $pdfUrl ?>" target="_blank" class="btn btn-danger mb-2"><i class="fas fa-file-pdf"></i> Export PDF</a>
</form>
