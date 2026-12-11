<?= view('pdf/_header', ['title' => 'Laporan Arus Kas', 'tglawal' => $tglawal, 'tglakhir' => $tglakhir]) ?>
<table>
    <tbody>
        <tr><th colspan="2">Arus Kas dari Aktivitas Operasional</th></tr>
        <?php foreach ($penerimaan as $r) : ?>
            <tr>
                <td class="pl-4"><?= esc($r->tanggal) ?> - <?= esc($r->deskripsi) ?> (Penerimaan)</td>
                <td class="text-right"><?= number_format($r->nominal, 0, ',', '.') ?></td>
            </tr>
        <?php endforeach; ?>
        <?php foreach ($pengeluaran as $r) : ?>
            <tr>
                <td class="pl-4"><?= esc($r->tanggal) ?> - <?= esc($r->deskripsi) ?> (Pengeluaran)</td>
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
                <td class="pl-4"><?= esc($r->tanggal) ?> - <?= esc($r->deskripsi) ?> (Investasi Masuk)</td>
                <td class="text-right"><?= number_format($r->nominal, 0, ',', '.') ?></td>
            </tr>
        <?php endforeach; ?>
        <?php foreach ($investasi_keluar as $r) : ?>
            <tr>
                <td class="pl-4"><?= esc($r->tanggal) ?> - <?= esc($r->deskripsi) ?> (Investasi Keluar)</td>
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
<?= view('pdf/_footer') ?>
