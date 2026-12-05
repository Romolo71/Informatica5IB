<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    http_response_code(405);
    echo json_encode(['errore' => 'Usa una richiesta GET.']);
    exit;
}

// Con GET il parametro arriva dall’URL in $_GET.
$username = $_GET['username'] ?? '';
if (!is_string($username) || !preg_match('/\A[A-Za-z0-9_]{3,20}\z/', $username)) {
    http_response_code(400);
    echo json_encode(['errore' => 'Username non valido.']);
    exit;
}

try {
    require __DIR__ . '/connessione.php';
    $stmt = $db->prepare('SELECT id FROM utenti WHERE username = ?');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $stmt->store_result();

    // Restituisce un booleano JSON che JavaScript può leggere.
    echo json_encode(['disponibile' => $stmt->num_rows === 0]);
} catch (mysqli_sql_exception $errore) {
    error_log($errore->getMessage());
    http_response_code(500);
    echo json_encode(['errore' => 'Verifica non disponibile.']);
}
