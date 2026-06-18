// Czekamy aż cała strona się załaduje, zanim podłączymy się do elementów
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('.form-box form');
    const password = document.querySelector('input[name="password"]');
    const password2 = document.querySelector('input[name="password2"]');
    const username = document.querySelector('input[name="username"]');

    // Tworzymy element <p> do wyświetlania komunikatu o zgodności haseł
    const matchMsg = document.createElement('p');
    matchMsg.style.fontSize = '13px';
    matchMsg.style.marginTop = '6px';
    password2.parentNode.appendChild(matchMsg);

    // Funkcja porównująca hasła na żywo (bez przeładowania strony)
    function checkPasswordsMatch() {
        if (password2.value === '') {
            matchMsg.textContent = '';
            return;
        }
        if (password.value === password2.value) {
            matchMsg.textContent = '✓ Hasła są identyczne';
            matchMsg.style.color = '#9f9';
        } else {
            matchMsg.textContent = '✗ Hasła nie są identyczne';
            matchMsg.style.color = '#f99';
        }
    }

    // Nasłuchujemy na każdą zmianę (każdy wpisany znak) w obu polach hasła
    password.addEventListener('input', checkPasswordsMatch);
    password2.addEventListener('input', checkPasswordsMatch);

    // Licznik znaków przy nazwie użytkownika
    const usernameMsg = document.createElement('p');
    usernameMsg.style.fontSize = '12px';
    usernameMsg.style.color = '#888';
    usernameMsg.style.marginTop = '4px';
    username.parentNode.appendChild(usernameMsg);

    username.addEventListener('input', function () {
        usernameMsg.textContent = username.value.length + ' / 100 znaków';
    });
});