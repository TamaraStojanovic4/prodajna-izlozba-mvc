<?php // app/views/shared/navigacija.php ?>
<nav style="background: #2b3e50; padding: 15px; margin-bottom: 25px; font-family: Arial; border-radius: 4px;">
    <a href="/IZLOZBAVP/IZLOZBAVP/public/prijave/lista" style="color:white; margin-right:20px; text-decoration:none; font-weight:bold;">📋 Листа пријава (Поглед)</a>
    <a href="/IZLOZBAVP/IZLOZBAVP/public/prijave/unos" style="color:white; margin-right:20px; text-decoration:none; font-weight:bold;">📥 Нови Мастер-Detail унос</a>
    <a href="/IZLOZBAVP/IZLOZBAVP/public/prijave/stampa" style="color:white; margin-right:20px; text-decoration:none; font-weight:bold;">🖨️ Општа штампа списка</a>
    <span style="color: #cbd5db; float:right;">Корисник: <b><?php echo htmlspecialchars($_SESSION['korisnik']); ?></b> | <a href="/IZLOZBAVP/IZLOZBAVP/public/odjava" style="color:#ff6b6b; text-decoration:none; margin-left:10px; font-weight:bold;">Излаз ↩</a></span>
</nav>