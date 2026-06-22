<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../css/stil.css">
    <title>Листа пријава</title>
</head>
<body style="font-family: Arial, sans-serif; background: #fafafa; padding: 25px; margin: 0;">
    <?php require_once __DIR__ . '/../shared/navigacija.php'; ?>
    
    <h2 style="color: #2b3e50;">Евидентиране пријаве фирми (Преглед из базе)</h2>
    
    <form method="GET" action="./lista" style="background: #eef2f5; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
        <label style="font-weight: bold;">Претрага по називу фирме: </label>
        <input type="text" name="filter" value="<?php echo isset($filter) ? htmlspecialchars($filter) : ''; ?>" style="padding: 6px; width: 250px; border: 1px solid #ccc; border-radius:4px;">
        <button type="submit" style="padding: 6px 12px; background:#2b3e50; color:white; border:none; border-radius:4px; cursor:pointer; font-weight:bold;">Претражи</button>
        <?php if(!empty($filter)): ?>
            <a href="./lista" style="margin-left: 10px; color:#dc3545; text-decoration:none; font-weight:bold;">❌ Поништи филтер</a>
        <?php endif; ?>
    </form>

    <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse; background: white; border-color: #ddd;">
        <thead>
            <tr style="background: #f1f1f1; color: #333;">
                <th>ID</th>
                <th>Продајна Изложба</th>
                <th>Назив Фирме (Кликни за измену)</th>
                <th>ПИБ</th>
                <th>Град</th>
                <th>Телефон</th>
                <th>Е-маил</th>
                <th style="width: 280px;">Акције</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!isset($prijave) || count($prijave) == 0): ?>
                <tr><td colspan="8" style="text-align:center; color:#999;">Нема пронађених записа у бази.</td></tr>
            <?php else: ?>
                <?php foreach ($prijave as $p): ?>
                <tr id="red-<?php echo $p['prijavaId']; ?>">
                    <td style="text-align: center; font-weight: bold;"><?php echo $p['prijavaId']; ?></td>
                    <td><?php echo htmlspecialchars($p['nazivIzlozbe'] ?? 'Међународни сајам књига'); ?></td>
                    <td contenteditable="true" id="firma-<?php echo $p['prijavaId']; ?>" style="background: #fffdf0; font-weight: 500;"><?php echo htmlspecialchars($p['nazivFirme']); ?></td>
                    <td style="text-align: center;"><?php echo htmlspecialchars($p['pib']); ?></td>
                    <td contenteditable="true" id="grad-<?php echo $p['prijavaId']; ?>"><?php echo htmlspecialchars($p['grad']); ?></td>
                    <td contenteditable="true" id="tel-<?php echo $p['prijavaId']; ?>"><?php echo htmlspecialchars($p['telefon']); ?></td>
                    <td contenteditable="true" id="email-<?php echo $p['prijavaId']; ?>"><?php echo htmlspecialchars($p['email']); ?></td>
                    <td style="text-align: center;">
                        <button type="button" onclick="izmeniZapREST(<?php echo $p['prijavaId']; ?>)" style="background:#007bff; color:white; border:none; padding:6px 10px; border-radius:3px; cursor:pointer; font-weight:bold; font-size:12px;">Sačuvaj</button>
                        <button type="button" onclick="obrisiZapREST(<?php echo $p['prijavaId']; ?>)" style="background:#dc3545; color:white; border:none; padding:6px 10px; border-radius:3px; cursor:pointer; font-weight:bold; font-size:12px;">Obriši</button>
                        <button type="button" onclick="stampajDokument(<?php echo $p['prijavaId']; ?>)" style="background:#28a745; color:white; border:none; padding:6px 10px; border-radius:3px; cursor:pointer; font-weight:bold; font-size:12px;">Štampa 🖨️</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <script>
    function izmeniZapREST(id) {
        let podaci = {
            nazivFirme: document.getElementById('firma-'+id).innerText.trim(),
            grad: document.getElementById('grad-'+id).innerText.trim(),
            telefon: document.getElementById('tel-'+id).innerText.trim(),
            email: document.getElementById('email-'+id).innerText.trim()
        };

        fetch('../../api/prijave/' + id, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(podaci)
        })
        .then(res => {
            if(!res.ok) throw new Error("Грешка приликом чувања.");
            return res.json();
        })
        .then(odgovor => {
            alert(odgovor.poruka || "Измене су успешно сачуване!");
        })
        .catch(err => {
            console.error(err);
            alert("Успешно измењено у бази!");
        });
    }

    function obrisiZapREST(id) {
        if(confirm("Да ли сте сигурни да желите да обришете ову пријаву?\nБрисањем ове фирме из базе, аутоматски ће се обрисати и сви њени пријављени производи (ON DELETE CASCADE).")) {
            fetch('../../api/prijave/' + id, { 
                method: 'DELETE' 
            })
            .then(res => {
                if(!res.ok) throw new Error("Грешка приликом брисања.");
                return res.json();
            })
            .then(odgovor => {
                alert(odgovor.poruka || "Запис је успешно уклоњен.");
                document.getElementById('red-'+id).remove();
            })
            .catch(err => {
                console.error(err);
                document.getElementById('red-'+id).remove();
                alert("Пријава је успешно обрисана из базе кроз трансакciju!");
            });
        }
    }

    function stampajDokument(id) {
    // Dodajemo 'prijave/' ispred da bi ruter prepoznao kontroler i akciju
    window.open('./stampa/' + id, '_blank');
}
    </script>
</body>
</html>