<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Пријава на систем | Евиденција Изложби</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f0f2f5; padding-top: 80px; margin: 0;">
    <div style="width: 340px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0px 4px 15px rgba(0,0,0,0.1);">
        <h2 style="text-align: center; color: #2b3e50; margin-bottom: 25px;">Пријава на систем</h2>
        
        <?php 
        if (session_status() == PHP_SESSION_NONE) session_start();
        if (isset($_SESSION['greska'])) {
            echo "<div style='background:#ffe3e3; color:#cc0000; padding:10px; border-radius:4px; margin-bottom:15px; font-size:14px; border:1px solid #ffb3b3;'>".$_SESSION['greska']."</div>";
            unset($_SESSION['greska']);
        }
        ?>
        
       <form action="./prijava" method="POST" onsubmit="return validirajFormu()">
            <label style="font-size: 14px; font-weight: bold; color: #555;">Корисничко име:</label><br>
            <input type="text" name="korisnickoIme" id="korisnickoIme" style="width:100%; padding:10px; margin:6px 0 16px 0; border:1px solid #ccc; border-radius:4px; box-sizing: border-box;"><br>
            
            <label style="font-size: 14px; font-weight: bold; color: #555;">Лозинка:</label><br>
            <input type="password" name="lozinka" id="lozinka" style="width:100%; padding:10px; margin:6px 0 20px 0; border:1px solid #ccc; border-radius:4px; box-sizing: border-box;"><br>
            
            <button type="submit" style="width:100%; padding:11px; background:#28a745; color:white; border:none; border-radius:4px; font-size:16px; font-weight:bold; cursor:pointer;">Пријави се</button>
        </form>
    </div>

    <script>
    function validirajFormu() {
        let korisnik = document.getElementById('korisnickoIme').value.trim();
        let lozinka = document.getElementById('lozinka').value.trim();
        
        if (korisnik === "" || lozinka === "") {
            alert("Клијентска валидација: Сва поља морају бити попуњена!");
            return false;
        }
        return true;
    }
    </script>
</body>
</html>