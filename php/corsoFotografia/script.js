// Mando i dati a gestione.php con POST e scrivo la risposta nella pagina.
function invia(dati) {
    fetch("gestione.php", { method: "POST", body: dati })
        .then(risposta => risposta.text())
        .then(testo => {
            document.getElementById("risultato").innerHTML = testo;
        })
        .catch(() => {
            document.getElementById("risultato").innerHTML = "Errore di collegamento di comunicazione server";
        });
}

// Pulsante REGISTRA ISCRIZIONE
document.getElementById("bottonReg").onclick = function () {
    const cognome = document.getElementById("cognome").value;
    const nome = document.getElementById("nome").value;
    const codFisc = document.getElementById("codFisc").value;
    const email = document.getElementById("email").value;

    if (cognome === "" || nome === "" || codFisc === "" || email === "") {
        document.getElementById("risultato").innerHTML = "Compila tutti i campi";
        return;
    }

    const dati = new FormData(document.getElementById("formIscrivi"));
    dati.append("operat", "registra");
    invia(dati);
};

// Pulsante VISUALIZZA ISCRITTI
document.getElementById("bottonVis").onclick = function () {
    const dati = new FormData();
    dati.append("operat", "visualizza");
    invia(dati);
};
