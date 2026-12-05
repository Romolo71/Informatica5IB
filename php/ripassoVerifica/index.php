<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Accesso</title>
</head>
<body>
    <h1>Accedi</h1>
    <?php if (isset($_GET['registrato'])): ?>
        <p>Registrazione completata. Ora puoi accedere.</p>
    <?php endif; ?>
    <!-- POST invia le credenziali nel corpo della richiesta. -->
    <form action="login.php" method="post">
        <p><label>Username <input name="username" autocomplete="username" required></label></p>
        <p><label>Password <input type="password" name="password" autocomplete="current-password" required></label></p>
        <button type="submit">Accedi</button>
    </form>
    <p><a href="registrazione.php">Registrati</a></p>
</body>
</html>
