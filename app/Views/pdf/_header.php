<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title) ?></title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #222; }
        .header { text-align: center; margin-bottom: 14px; border-bottom: 1.5px solid #333; padding-bottom: 8px; }
        .header h2 { margin: 0 0 4px; font-size: 15px; }
        .header p { margin: 0; font-size: 11px; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th, td { border: 1px solid #bbb; padding: 5px 6px; }
        th { background-color: #f2f4f8; text-align: left; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .pl-4 { padding-left: 18px; }
        .subtitle { margin: 8px 0 4px; font-weight: bold; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <h2><?= esc($title) ?></h2>
        <p>
            Sistem Informasi Akuntansi - AKN SV-IPB
            <?php if (! empty($tglawal) || ! empty($tglakhir)) : ?>
                | Periode: <?= esc($tglawal ?: '-') ?> s/d <?= esc($tglakhir ?: '-') ?>
            <?php endif; ?>
        </p>
    </div>
