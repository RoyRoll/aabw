<?= view('pdf/_header', ['title' => 'Neraca Saldo', 'tglawal' => $tglawal, 'tglakhir' => $tglakhir]) ?>
<table>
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
<?= view('pdf/_footer') ?>
