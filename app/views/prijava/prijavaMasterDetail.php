<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="./css/stil.css">
    <title>Нови Мастер-Detail Унос</title>
</head>
<body style="font-family: Arial, sans-serif; background: #fafafa; padding: 25px; margin: 0;">
    <?php require_once __DIR__ . '/../shared/navigacija.php'; ?>

    <h2 style="color: #2b3e50;">Нова пријава учешћа на изложби (Master-Detail)</h2>
    
    <div style="background: white; padding: 20px; border: 1px solid #ddd; border-radius: 6px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
        <h3 style="color: #007bff; margin-top: 0; border-bottom: 1px solid #eee; padding-bottom: 8px;">1. МАСТЕР ДЕО (Подаци о изложби и фирми)</h3>
        <label style="font-weight:bold;">Изаберите продајну изложбу из шифарника:</label><br>
        <select id="izlozbaId" style="width: 350px; padding: 8px; margin: 8px 0 15px 0; border:1px solid #ccc; border-radius:4px;">
            <?php foreach ($izlozbe as $i): ?>
                <option value="<?php echo $i['izlozbaId']; ?>"><?php echo htmlspecialchars($i['nazivIzlozbe']) . " (".$i['mesto'].")"; ?></option>
            <?php endforeach; ?>
        </select>

        <table cellpadding="6" style="width:100%;">
            <tr>
                <td style="width:15%;">Назив фирме:</td><td><input type="text" id="nazivFirme" style="width:90%; padding:6px;"></td>
                <td style="width:15%;">ПИБ (9 цифара):</td><td><input type="text" id="pib" style="width:90%; padding:6px;" maxlength="9"></td>
            </tr>
            <tr>
                <td>Адреса:</td><td><input type="text" id="adresa" style="width:90%; padding:6px;"></td>
                <td>Град:</td><td><input type="text" id="grad" style="width:90%; padding:6px;"></td>
            </tr>
            <tr>
                <td>Телефон:</td><td><input type="text" id="telefon" style="width:90%; padding:6px;"></td>
                <td>Е-маил:</td><td><input type="email" id="email" style="width:90%; padding:6px;"></td>
            </tr>
            <tr>
                <td>Име координатора:</td><td><input type="text" id="imeKoordinatora" style="width:90%; padding:6px;"></td>
                <td>Презиме координатора:</td><td><input type="text" id="prezimeKoordinatora" style="width:90%; padding:6px;"></td>
            </tr>
        </table>
    </div>

    <div style="background: white; padding: 20px; border: 1px solid #ddd; border-radius: 6px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
        <h3 style="color: #28a745; margin-top: 0; border-bottom: 1px solid #eee; padding-bottom: 8px;">2. ДЕТАИЛ ДЕО (Унос појединачних производа фирме)</h3>
        <table cellpadding="6" style="width:100%;">
            <tr>
                <td style="width:15%;">Назив производа:</td><td><input type="text" id="pNaziv" style="width:90%; padding:6px;"></td>
                <td style="width:15%;">Категорија:</td><td><input type="text" id="pKat" placeholder="Храна, уметност, алати..." style="width:90%; padding:6px;"></td>
            </tr>
            <tr>
                <td>Цена (РСД):</td><td><input type="number" id="pCena" style="width:90%; padding:6px;" step="0.01"></td>
                <td>Количина:</td><td><input type="number" id="pKol" style="width:90%; padding:6px;"></td>
            </tr>
            <tr>
                <td>Кратак опис:</td><td colspan="3"><input type="text" id="pOpis" style="width:96%; padding:6px;"></td>
            </tr>
        </table><br>
        <button type="button" onclick="dodajStavkuJS()" style="padding: 8px 15px; background: #28a745; color: white; border: none; border-radius:4px; font-weight:bold; cursor: pointer;">Dodaj proizvod u donju listu ↓</button>
    </div>

    <h3 style="color: #333;">Тренутне ставке у документу за слање:</h3>
    <table border="1" id="tabelaProizvoda" cellpadding="8" cellspacing="0" style="width:100%; border-collapse: collapse; background: white; border-color:#ccc; margin-bottom:25px;">
        <thead>
            <tr style="background:#f9f9f9; text-align:left;">
                <th>Назив производа</th><th>Категорија</th><th>Цена (дин)</th><th>Количина</th><th>Опис</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>

    <button type="button" onclick="posaljiSvePrekoRESTPoziva()" style="padding: 14px; background: #2b3e50; color: white; font-size: 16px; font-weight: bold; border: none; border-radius: 6px; cursor: pointer; width: 100%; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">💾 СЛАТИ ЦЕО ДОКУМЕНТ НА СЕРВЕР (REST - Базна Трансакција)</button>

    <script>
    let nizStavkiProizvoda = [];

    function dodajStavkuJS() {
        let naziv = document.getElementById('pNaziv').value.trim();
        let kat = document.getElementById('pKat').value.trim();
        let cena = document.getElementById('pCena').value.trim();
        let kol = document.getElementById('pKol').value.trim();
        let opis = document.getElementById('pOpis').value.trim();

        if(!naziv || !kat || !cena || !kol) {
            alert("Клијентска валидација: Сва основна поља о производу су обавезна!");
            return;
        }

        let proizvod = { nazivProizvoda: naziv, kategorija: kat, cena: parseFloat(cena), kolicina: parseInt(kol), opis: opis };
        nizStavkiProizvoda.push(proizvod);

        let tbody = document.getElementById('tabelaProizvoda').getElementsByTagName('tbody')[0];
        let noviRed = tbody.insertRow();
        noviRed.innerHTML = `<td>${naziv}</td><td>${kat}</td><td>${cena}</td><td>${kol}</td><td>${opis}</td>`;
        
        document.getElementById('pNaziv').value = '';
        document.getElementById('pKat').value = '';
        document.getElementById('pCena').value = '';
        document.getElementById('pKol').value = '';
        document.getElementById('pOpis').value = '';
    }

    function posaljiSvePrekoRESTPoziva() {
        let izlozbaId = document.getElementById('izlozbaId').value;
        let nazivFirme = document.getElementById('nazivFirme').value.trim();
        let pib = document.getElementById('pib').value.trim();

        if(!nazivFirme || !pib || !document.getElementById('adresa').value.trim()) {
            alert("Клијентска валидација: Подаци о фирми (Мастер део) морају бити попуњени!");
            return;
        }
        if(pib.length !== 9 || isNaN(pib)) {
            alert("Клијентска валидација: ПИБ мора садржати тачно 9 цифара!");
            return;
        }
        if(nizStavkiProizvoda.length === 0) {
            alert("Клијентска валидација: Документ мора садржати барем један производ у детаљима (Detail део)!");
            return;
        }

        let kompletnaPrijavaJSON = {
            izlozbaId: parseInt(izlozbaId),
            nazivFirme: nazivFirme,
            pib: pib,
            adresa: document.getElementById('adresa').value.trim(),
            grad: document.getElementById('grad').value.trim(),
            telefon: document.getElementById('telefon').value.trim(),
            email: document.getElementById('email').value.trim(),
            imeKoordinatora: document.getElementById('imeKoordinatora').value.trim(),
            prezimeKoordinatora: document.getElementById('prezimeKoordinatora').value.trim(),
            stavke: nizStavkiProizvoda // PROMENJENO SA 'proizvodi' NA 'stavke' DA SE POKLAPA SA BACKEND-OM
        };

        // POPRAVLJENA PUTANJA SA DVETAČKE (../) DA NE IDE NA NEPOSTOJEĆI SUB-FOLDER
        fetch('../api/prijave', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(kompletnaPrijavaJSON)
        })
        .then(res => {
            // Ako server vrati bilo šta što nije čist JSON (npr. HTML grešku), hvatamo tekst
            return res.text().then(tekst => {
                try {
                    return JSON.parse(tekst);
                } catch(e) {
                    throw new Error(tekst); // Baca grešku sa sirovim PHP ispisom
                }
            });
        })
        .then(odgovor => {
            if(odgovor.status === 'greska') {
                alert("Обавештење: " + odgovor.poruka);
            } else {
                alert(odgovor.poruka);
                window.location.href = './lista'; // Sigurno preusmeravanje na listu prijava
            }
        })
        .catch(greska => {
            alert("Системска грешка на серверу:\n" + greska.message.replace(/<[^>]*>/g, ''));
        });
    }
    </script>
</body>
</html>