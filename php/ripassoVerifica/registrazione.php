<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrazione</title>
    <script src="script.js" defer></script>
</head>
<body>
    <h1>Registrati</h1>
    <!-- name diventa la chiave di $_POST. id serve a JavaScript. -->
    <form id="registrazione" action="inserisci.php" method="post">
        <p><label>Username (3–20 lettere ASCII, cifre o _)
            <input id="username" name="username" autocomplete="username" required>
        </label></p>
        <button type="button" id="verifica">Verifica disponibilità</button>
        <p id="disponibilita" aria-live="polite"></p>
        <p><label>Password (8–72 byte)
            <input id="password" type="password" name="password" autocomplete="new-password" required>
        </label></p>
        <p id="errore" role="alert"></p>
        <button type="submit">Crea account</button>
    </form>
    <p><a href="index.php">Torna al login</a></p>
</body>
</html>
