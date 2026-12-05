<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Usa il modulo di registrazione.');
}

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// I controlli PHP valgono anche se JavaScript è disattivato.
if (!is_string($username) || !preg_match('/\A[A-Za-z0-9_]{3,20}\z/', $username)
    || !is_string($password) || strlen($password) < 8 || strlen($password) > 72
    || str_contains($password, "\0")) {
    http_response_code(400);
    exit('Username o password non validi. <a href="registrazione.php">Torna al modulo</a>.');
}

try {
    require __DIR__ . '/connessione.php';

    // Salva solo l’hash. I valori vengono associati ai ? con bind_param.
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $db->prepare('INSERT INTO utenti (username, password_hash) VALUES (?, ?)');
    $stmt->bind_param('ss', $username, $hash); // ss indica due stringhe.
    $stmt->execute();
} catch (mysqli_sql_exception $errore) {
    if ($errore->getCode() === 1062) {
        http_response_code(409);
        exit('Username già usato. <a href="registrazione.php">Torna al modulo</a>.');
    }
    error_log($errore->getMessage());
    http_response_code(500);
    exit('Errore del database. Controlla il terminale del server.');
}

// Dopo il POST, il browser carica la pagina di accesso con GET.
header('Location: index.php?registrato=1', true, 303);
exit;
