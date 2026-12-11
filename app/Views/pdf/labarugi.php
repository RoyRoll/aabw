<?= view('pdf/_header', ['title' => 'Laporan Laba Rugi', 'tglawal' => $tglawal, 'tglakhir' => $tglakhir]) ?>
<table>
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
                <td class="pl-4"><?= esc($p->kode_akun3) ?> - <?= esc($p->nama_akun3) ?></td>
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
                <td class="pl-4"><?= esc($b->kode_akun3) ?> - <?= esc($b->nama_akun3) ?></td>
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
<?= view('pdf/_footer') ?>
