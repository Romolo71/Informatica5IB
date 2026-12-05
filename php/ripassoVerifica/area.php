<?php
session_start();
// La pagina è accessibile solo se il login ha salvato l’ID in sessione.
if (!isset($_SESSION['utente_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Area riservata</title>
</head>
<body>
    <h1>Ciao, <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?>!</h1>
    <p>Sei nell’area riservata.</p>
    <form action="logout.php" method="post">
        <button type="submit">Esci</button>
    </form>
</body>
</html>
