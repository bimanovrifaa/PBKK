<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #0F172A; }
        h2 { color: #123B72; margin-bottom: 4px; }
        .meta { color: #64748B; margin-bottom: 14px; font-size: 9px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #123B72; color: #ffffff; padding: 6px; text-align: left; font-size: 9px; }
        td { border: 1px solid #CBD5E1; padding: 5px; }
        tr:nth-child(even) td { background: #F8FAFC; }
    </style>
</head>
<body>
    <h2>TIKETIN &mdash; <?= esc($title) ?></h2>
    <div class="meta">Dicetak pada: <?= esc($generatedAt) ?> &bull; Total Data: <?= count($rows) ?> baris</div>
    <table>
        <thead>
            <tr>
                <?php foreach ($headers as $h): ?>
                    <th><?= esc($h) ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <?php foreach ($row as $val): ?>
                        <td><?= esc((string) ($val ?? '-')) ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
