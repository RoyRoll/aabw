<?= view('pdf/_header', ['title' => 'Laporan Neraca', 'tglawal' => $tglawal, 'tglakhir' => $tglakhir]) ?>
<table>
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
                <td class="pl-4"><?= esc($a->kode_akun3) ?> - <?= esc($a->nama_akun3) ?></td>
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
                <td class="pl-4"><?= esc($k->kode_akun3) ?> - <?= esc($k->nama_akun3) ?></td>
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
<?= view('pdf/_footer') ?>
