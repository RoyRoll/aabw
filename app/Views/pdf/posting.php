<?= view('pdf/_header', ['title' => 'Posting (Buku Besar)', 'tglawal' => $tglawal, 'tglakhir' => $tglakhir]) ?>
<?php if ($accounts === []) : ?>
    <p>Belum ada data transaksi.</p>
<?php endif; ?>
<?php foreach ($accounts as $acc) : ?>
    <div class="subtitle"><?= esc($acc['kode_akun3']) ?> - <?= esc($acc['nama_akun3']) ?></div>
    <table>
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
<?php endforeach; ?>
<?= view('pdf/_footer') ?>
