const form = document.querySelector('#registrazione');
const username = document.querySelector('#username');
const password = document.querySelector('#password');
const errore = document.querySelector('#errore');
const disponibilita = document.querySelector('#disponibilita');
const verifica = document.querySelector('#verifica');
const formatoUsername = /^[A-Za-z0-9_]{3,20}$/;

// Ferma l'invio solo se i dati sono fuori formato.
form.addEventListener('submit', (evento) => {
    const bytePassword = new TextEncoder().encode(password.value).length;
    errore.textContent = '';

    if (!formatoUsername.test(username.value)) {
        errore.textContent = 'Scegli uno username di 3–20 lettere ASCII, cifre o _.';
    } else if (bytePassword < 8 || bytePassword > 72 || password.value.includes('\0')) {
        errore.textContent = 'La password deve essere di 8–72 byte e senza caratteri nulli.';
    }

    if (errore.textContent) {
        evento.preventDefault();
    }
});

username.addEventListener('input', () => {
    disponibilita.textContent = '';
});

verifica.addEventListener('click', async () => {
    const nome = username.value;
    if (!formatoUsername.test(nome)) {
        disponibilita.textContent = 'Inserisci prima uno username valido.';
        return;
    }

    verifica.disabled = true;
    disponibilita.textContent = 'Verifica in corso…';

    try {
        // fetch usa GET per default. URLSearchParams codifica il parametro.
        const parametri = new URLSearchParams({ username: nome });
        const risposta = await fetch('verifica.php?' + parametri);
        const dati = await risposta.json();
        if (!risposta.ok) {
            throw new Error(dati.errore);
        }
        if (username.value === nome) {
            disponibilita.textContent = dati.disponibile ? 'Username disponibile.' : 'Username già usato.';
        }
    } catch {
        if (username.value === nome) {
            disponibilita.textContent = 'Impossibile verificare lo username.';
        }
    } finally {
        verifica.disabled = false;
    }
});
