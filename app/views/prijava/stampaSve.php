<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Штампа Регистра Пријава</title>
</head>
<body style="font-family: Arial, sans-serif; background: white; color: black; padding: 40px;" onload="window.print()">
    <div style="text-align: center; margin-bottom: 30px;">
        <h2 style="letter-spacing: 1px; margin-bottom: 5px;">ИЗВЕШТАЈ: РЕГИСТАР АКТИВНИХ ПРИЈАВА ЗА ПРОДАЈНЕ ИЗЛОЖБЕ</h2>
        <span style="font-size: 13px; color:#555;">Датум генерисања документа: <?php echo date('d.m.Y. H:i'); ?></span>
    </div>
    <hr style="border: 1px solid #000;">
    
    <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse; margin-top: 25px;">
        <thead>
            <tr style="background: #f2f2f2; font-size: 14px;">
                <th>Системски ID</th>
                <th>Продајна изложба</th>
                <th>Фирма учесник</th>
                <th>ПИБ</th>
                <th>Седиште (Град)</th>
                <th>Контакт телефон</th>
                <th>Е-маил адреса</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($prijave as $p): ?>
            <tr style="font-size: 13px;">
                <td style="text-align:center; font-weight:bold;"><?php echo $p['prijavaId']; ?></td>
                <td><?php echo htmlspecialchars($p['nazivIzlozbe']); ?></td>
                <td><?php echo htmlspecialchars($p['nazivFirme']); ?></td>
                <td style="text-align:center;"><?php echo htmlspecialchars($p['pib']); ?></td>
                <td><?php echo htmlspecialchars($p['grad']); ?></td>
                <td><?php echo htmlspecialchars($p['telefon']); ?></td>
                <td><?php echo htmlspecialchars($p['email']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div style="margin-top: 70px; float: right; text-align: center; font-size: 14px;">
        <p>M.П.</p><br><br>
        <p>_____________________________________</p>
        <p>Потпис шефа одсека за евиденцију</p>
    </div>
</body>
</html>