<?= view('pdf/_header', ['title' => 'Laporan Perubahan Modal', 'tglawal' => $tglawal, 'tglakhir' => $tglakhir]) ?>
<table>
    <tbody>
        <tr>
            <td>Modal Awal</td>
            <td class="text-right"><?= number_format($modal_awal, 0, ',', '.') ?></td>
        </tr>
        <tr>
            <td><?= $laba_bersih >= 0 ? 'Laba Bersih' : 'Rugi Bersih' ?></td>
            <td class="text-right"><?= number_format($laba_bersih, 0, ',', '.') ?></td>
        </tr>
        <tr>
            <td>Prive</td>
            <td class="text-right">(<?= number_format($total_prive, 0, ',', '.') ?>)</td>
        </tr>
    </tbody>
    <tfoot>
        <tr>
            <th>Modal Akhir</th>
            <th class="text-right"><?= number_format($modal_akhir, 0, ',', '.') ?></th>
        </tr>
    </tfoot>
</table>
<?= view('pdf/_footer') ?>
