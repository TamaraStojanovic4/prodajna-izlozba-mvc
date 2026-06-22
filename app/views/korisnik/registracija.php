<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Регистрација Оператера | Евиденција Изложби</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f0f2f5; padding-top: 60px; margin: 0;">
    
    <div style="width: 360px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0px 4px 15px rgba(0,0,0,0.1);">
        <h2 style="text-align: center; color: #2b3e50; margin-bottom: 25px;">Регистрација новог оператера</h2>
        
        <?php 
        if (session_status() == PHP_SESSION_NONE) session_start();
        if (isset($_SESSION['greska'])) {
            echo "<div style='background:#ffe3e3; color:#cc0000; padding:10px; border-radius:4px; margin-bottom:15px; font-size:14px; border:1px solid #ffb3b3;'>".$_SESSION['greska']."</div>";
            unset($_SESSION['greska']);
        }
        if (isset($_SESSION['uspeh'])) {
            echo "<div style='background:#d4edda; color:#155724; padding:10px; border-radius:4px; margin-bottom:15px; font-size:14px; border:1px solid #c3e6cb;'>".$_SESSION['uspeh']."</div>";
            unset($_SESSION['uspeh']);
        }
        ?>
        
        <form action="./registracija" method="POST" onsubmit="return validirajRegistraciju()">
            <label style="font-size: 14px; font-weight: bold; color: #555;">Корисничко име:</label><br>
            <input type="text" name="korisnickoIme" id="korisnickoIme" placeholder="нпр. jovan123" style="width:100%; padding:10px; margin:6px 0 16px 0; border:1px solid #ccc; border-radius:4px; box-sizing: border-box;"><br>
            
            <label style="font-size: 14px; font-weight: bold; color: #555;">Лозинка:</label><br>
            <input type="password" name="lozinka" id="lozinka" placeholder="Минимум 6 карактера" style="width:100%; padding:10px; margin:6px 0 16px 0; border:1px solid #ccc; border-radius:4px; box-sizing: border-box;"><br>
            
            <label style="font-size: 14px; font-weight: bold; color: #555;">Поновите лозинку:</label><br>
            <input type="password" id="lozinkaPotvrda" placeholder="Поновите унос" style="width:100%; padding:10px; margin:6px 0 20px 0; border:1px solid #ccc; border-radius:4px; box-sizing: border-box;"><br>
            
            <button type="submit" style="width:100%; padding:11px; background:#007bff; color:white; border:none; border-radius:4px; font-size:16px; font-weight:bold; cursor:pointer; margin-bottom: 15px;">Региструј се</button>
        </form>
        
        <div style="text-align: center; font-size: 14px;">
            <a href="./prijava" style="color: #2b3e50; text-decoration: none; font-weight: bold;">← Назад на пријаву</a>
        </div>
    </div>

    <script src="../../js/validacija_registracije.js"></script>
</body>
</html>