<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Пријавни Образац бр. <?php echo $prijava['prijavaId']; ?></title>
</head>
<body style="font-family: 'Times New Roman', serif; background: white; color: black; padding: 45px; line-height: 1.4;" onload="window.print()">
    
    <table style="width: 100%; font-size: 14px;">
        <tr>
            <td>
                <b>Универзитет у Новом Саду</b><br>
                Технички факултет „Михајло Пупин“<br>
                Зрењанин
            </td>
            <td style="text-align: right; vertical-align: top; font-weight: bold;">
                ОБРАЗАЦ: ПР-<?php echo $prijava['prijavaId']; ?>/2026
            </td>
        </tr>
    </table>
    
    <hr style="border: 1.5px solid black; margin: 15px 0 25px 0;">
    
    <center>
        <h2 style="margin-bottom: 30px;">ПРИЈАВНИ ОБРАЗАЦ ЗА УЧЕШЋЕ ФИРМЕ НА ПРОДАЈНОЈ ИЗЛОЖБИ</h2>
    </center>

    <h3 style="background: #ececec; padding: 6px; font-size: 16px; border: 1px solid #aaa;">МАСТЕР ДЕО: Подаци о продајној изложби</h3>
    <table style="width: 100%; font-size: 15px; margin-bottom: 20px;" cellpadding="5">
        <tr>
            <td style="width: 30%;"><b>Назив изложбе:</b></td><td><?php echo htmlspecialchars($prijava['nazivIzlozbe']); ?></td>
        </tr>
        <tr>
            <td><b>Место одржавања:</b></td><td><?php echo htmlspecialchars($prijava['mesto']); ?></td>
        </tr>
        <tr>
            <td><b>Организатор:</b></td><td><?php echo htmlspecialchars($prijava['organizator']); ?></td>
        </tr>
        <tr>
            <td><b>Датум одржавања:</b></td><td><?php echo date('d.m.Y.', strtotime($prijava['datumIzlozbe'])); ?></td>
        </tr>
    </table>

    <h3 style="background: #ececec; padding: 6px; font-size: 16px; border: 1px solid #aaa;">МАСТЕР ДЕО: Подаци о фирми подносиоцу</h3>
    <table style="width: 100%; font-size: 15px; margin-bottom: 25px;" cellpadding="5">
        <tr>
            <td style="width: 30%;"><b>Назив фирме:</b></td><td><?php echo htmlspecialchars($prijava['nazivFirme']); ?></td>
            <td style="width: 15%;"><b>ПИБ број:</b></td><td><?php echo htmlspecialchars($prijava['pib']); ?></td>
        </tr>
        <tr>
            <td><b>Адреса седишта:</b></td><td><?php echo htmlspecialchars($prijava['adresa']); ?></td>
            <td><b>Град:</b></td><td><?php echo htmlspecialchars($prijava['grad']); ?></td>
        </tr>
        <tr>
            <td><b>Контакт телефон:</b></td><td><?php echo htmlspecialchars($prijava['telefon']); ?></td>
            <td><b>Е-маил адреса:</b></td><td><?php echo htmlspecialchars($prijava['email']); ?></td>
        </tr>
        <tr>
            <td><b>Овлашћени координатор:</b></td><td colspan="3"><?php echo htmlspecialchars($prijava['imeKoordinatora'] . " " . $prijava['prezimeKoordinatora']); ?></td>
        </tr>
    </table>

    <h3 style="background: #ececec; padding: 6px; font-size: 16px; border: 1px solid #aaa;">ДЕТАИЛ ДЕО: Списак пријављених производа (Асортиман)</h3>
    <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse; font-size: 14px;">
        <thead>
            <tr style="background: #f5f5f5;">
                <th style="width: 30%;">Назив производа</th>
                <th style="width: 20%;">Категорија</th>
                <th style="width: 15%;">Цена (РСД)</th>
                <th style="width: 10%;">Количина</th>
                <th style="width: 25%;">Опис производа</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $ukupnaVrednost = 0;
            foreach ($prijava['proizvodi'] as $proizvod): 
                $vrednostStavke = $proizvod['cena'] * $proizvod['kolicina'];
                $ukupnaVrednost += $vrednostStavke;
            ?>
            <tr>
                <td><?php echo htmlspecialchars($proizvod['nazivProizvoda']); ?></td>
                <td><?php echo htmlspecialchars($proizvod['kategorija']); ?></td>
                <td style="text-align: right;"><?php echo number_format($proizvod['cena'], 2, ',', '.'); ?></td>
                <td style="text-align: center;"><?php echo $proizvod['kolicina']; ?></td>
                <td><?php echo htmlspecialchars($proizvod['opis']); ?></td>
            </tr>
            <?php endforeach; ?>
            <tr style="font-weight: bold; background: #fafafb;">
                <td colspan="2" style="text-align: right;">УКУПНА ПРОЦЕЊЕНА ВРЕДНОСТ:</td>
                <td colspan="2" style="text-align: right; color:#cc0000; font-size:15px;"><?php echo number_format($ukupnaVrednost, 2, ',', '.'); ?> РСД</td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top: 80px;">
        <table style="width: 100%; font-size: 14px;">
            <tr>
                <td style="text-align: center; width: 40%; vertical-align: bottom;">
                    М.П.
                </td>
                <td style="text-align: center; width: 60%;">
                    <p>_____________________________________</p>
                    <p>Потпис одговорног лица испред Сајма</p>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>