// public/js/validacija_registracije.js

function validirajRegistraciju() {
    let korisnik = document.getElementById('korisnickoIme').value.trim();
    let lozinka = document.getElementById('lozinka').value.trim();
    let lozinkaPotvrda = document.getElementById('lozinkaPotvrda').value.trim();
    
    // 1. Провера празног уноса
    if (korisnik === "" || lozinka === "" || lozinkaPotvrda === "") {
        alert("Клијентска валидација: Сва поља су обавезна за регистрацију!");
        return false;
    }
    
    // 2. Провера дужине лозинке
    if (lozinka.length < 6) {
        alert("Клијентска валидација: Лозинка мора имати најмање 6 карактера!");
        return false;
    }
    
    // 3. Провера поклапања лозинки
    if (lozinka !== lozinkaPotvrda) {
        alert("Клијентска валидација: Лозинке се не поклапају!");
        return false;
    }
    
    return true;
}