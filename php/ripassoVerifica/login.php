<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Usa il modulo di accesso.');
}

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
if (
    !is_string($username) || !preg_match('/\A[A-Za-z0-9_]{3,20}\z/', $username)
    || !is_string($password) || strlen($password) > 72 || str_contains($password, "\0")
) {
    http_response_code(400);
    exit('Dati di accesso non validi. <a href="index.php">Riprova</a>.');
}

try {
    require __DIR__ . '/connessione.php';

    // bind_result collega le colonne alle variabili che fetch riempie.
    $stmt = $db->prepare('SELECT id, username, password_hash FROM utenti WHERE username = ?');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $stmt->bind_result($id, $nomeSalvato, $hash);
    $trovato = $stmt->fetch();
} catch (mysqli_sql_exception $errore) {
    error_log($errore->getMessage());
    http_response_code(500);
    exit('Errore del database. Controlla il terminale del server.');
}

if (!$trovato || !password_verify($password, $hash)) {
    http_response_code(403);
    exit('Username o password errati. <a href="index.php">Riprova</a>.');
}

// Avvia la sessione prima di inviare HTML e cambia ID dopo l’accesso.
session_start();
session_regenerate_id(true);
$_SESSION['utente_id'] = $id;
$_SESSION['username'] = $nomeSalvato;

header('Location: area.php', true, 303);
exit;
