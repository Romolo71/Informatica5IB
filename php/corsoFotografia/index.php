<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Corso di fotografia</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Corso di fotografia</h1>

    <form id="formIscrivi">
        <label for="cognome">Cognome</label>
        <input type="text" id="cognome" name="cognome">

        <label for="nome">Nome</label>
        <input type="text" id="nome" name="nome">

        <label for="codFisc">Codice fiscale</label>
        <input type="text" id="codFisc" name="codFisc" maxlength="16">

        <label for="email">E-mail</label>
        <input type="email" id="email" name="email">

        <div class="pulsanti">
            <button type="button" id="bottonReg">REGISTRA ISCRIZIONE</button>
            <button type="button" id="bottonVis">VISUALIZZA ISCRITTI</button>
        </div>
    </form>

    <!-- Qui JavaScript scrive i messaggi e l'elenco degli iscritti -->
    <div id="risultato"></div>

    <script src="script.js"></script>
</body>
</html>
