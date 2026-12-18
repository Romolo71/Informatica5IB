<?php
// Qui tengo il messaggio da mostrare all'utente. All'inizio è vuoto.
$messaggio = "";

// Parto dal fatto che l'utente non ha ancora fatto l'accesso.
$autenticato = false;

// Qui metterò gli articoli scontati. All'inizio l'elenco è vuoto.
$articoli = [];

// Controllo se la form è stata inviata (cioè se ho premuto un pulsante).
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Prendo i dati scritti nella form.
    // Con trim() tolgo gli spazi all'inizio e alla fine.
    $cognome  = trim($_POST["cognome"] ?? "");
    $nome     = trim($_POST["nome"] ?? "");
    $password = $_POST["password"] ?? "";

    // Guardo quale pulsante ho premuto: "accedi" oppure "registra".
    $azione = $_POST["azione"] ?? "";

    // Controllo che i campi siano tutti compilati.
    if ($cognome === "" || $nome === "" || $password === "") {
        $messaggio = "Devi compilare tutti i campi.";
    } else {

        // Provo a lavorare con il database. Se qualcosa va storto, finisco nel catch.
        try {
            // Mi collego al database Supermercato.
            // Scrivo host=db perché con Docker il database sta in un altro container, chiamato "db".
            // Con XAMPP invece scriverei host=localhost.
            $pdo = new PDO("mysql:host=db;dbname=Supermercato;charset=utf8mb4", "root", "");
            // Chiedo a PDO di avvisarmi quando c'è un errore.
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // Chiedo di ricevere le righe come array con i nomi delle colonne.
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            // Cerco se esiste già un utente con questo cognome e nome.
            // Uso i ? al posto dei valori per evitare la SQL injection.
            $sql = "SELECT * FROM Utenti WHERE cognome = ? AND nome = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$cognome, $nome]);

            // Prendo la riga trovata. Se non c'è nessun utente, ottengo false.
            $utente = $stmt->fetch();

            if ($azione === "registra") {
                // --- REGISTRAZIONE ---
                if ($utente) {
                    // L'ho trovato, quindi non lo registro due volte.
                    $messaggio = "Utente già registrato.";
                } else {
                    // Cifro la password: non la salvo mai in chiaro.
                    $hash = password_hash($password, PASSWORD_DEFAULT);

                    // Inserisco il nuovo utente nella tabella.
                    $sql = "INSERT INTO Utenti (cognome, nome, password) VALUES (?, ?, ?)";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$cognome, $nome, $hash]);

                    $messaggio = "Registrazione completata! Ora puoi accedere.";
                }
            } elseif ($azione === "accedi") {
                // --- ACCESSO ---
                // Controllo che l'utente esista E che la password sia giusta.
                // password_verify() confronta la password scritta con quella cifrata.
                if ($utente && password_verify($password, $utente["password"])) {
                    $messaggio = "Accesso riuscito. Benvenuto " . $utente["nome"] . "!";
                    $autenticato = true;

                    // Ora che l'utente è entrato, leggo gli articoli che hanno uno sconto.
                    // Con JOIN unisco le due tabelle usando idArticolo:
                    // se un articolo non è nella tabella Sconti, non compare.
                    // Calcolo anche il prezzo scontato (lo sconto è una percentuale).
                    $sql = "SELECT Articoli.idArticolo, descrizione, marca, categoria, prezzo, sconto,
                                   prezzo - prezzo * sconto / 100 AS prezzoScontato
                            FROM Articoli
                            JOIN Sconti ON Articoli.idArticolo = Sconti.idArticolo
                            ORDER BY descrizione";

                    // Uso query() e non prepare() perché qui non ci sono dati scritti dall'utente.
                    $stmt = $pdo->query($sql);
                    $articoli = $stmt->fetchAll();
                } else {
                    $messaggio = "Dati non corretti.";
                }
            }
        } catch (PDOException $e) {
            // Arrivo qui se il database non risponde o una query è sbagliata.
            $messaggio = "Errore del database: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Supermercato - Accesso</title>
</head>
<body>
    <h1>Supermercato</h1>

    <!-- Mostro il messaggio. Uso htmlspecialchars() per non far eseguire codice HTML. -->
    <p><strong><?= htmlspecialchars($messaggio) ?></strong></p>

    <?php if ($autenticato): ?>

    <!-- L'utente è entrato: gli mostro la tabella degli articoli scontati. -->
    <h2>Articoli in sconto</h2>

    <?php if (count($articoli) === 0): ?>
    <p>Nessun articolo in sconto.</p>
    <?php else: ?>
    <table border="1" cellpadding="6">
        <tr>
            <th>Id</th>
            <th>Descrizione</th>
            <th>Marca</th>
            <th>Categoria</th>
            <th>Prezzo</th>
            <th>Sconto</th>
            <th>Prezzo scontato</th>
        </tr>
        <!-- Ripeto una riga della tabella per ogni articolo trovato. -->
        <!-- Con ?? "" lascio la casella vuota se nel database manca il valore. -->
        <?php foreach ($articoli as $articolo): ?>
        <tr>
            <td><?= htmlspecialchars($articolo["idArticolo"]) ?></td>
            <td><?= htmlspecialchars($articolo["descrizione"] ?? "") ?></td>
            <td><?= htmlspecialchars($articolo["marca"] ?? "") ?></td>
            <td><?= htmlspecialchars($articolo["categoria"] ?? "") ?></td>
            <!-- Con number_format() scrivo i prezzi con due decimali e la virgola. -->
            <td><?= number_format($articolo["prezzo"], 2, ",", ".") ?> €</td>
            <td><?= number_format($articolo["sconto"], 2, ",", ".") ?>%</td>
            <td><?= number_format($articolo["prezzoScontato"], 2, ",", ".") ?> €</td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>

    <!-- Ricarico la pagina da zero, così torno alla form. -->
    <p><a href="index.php">Esci</a></p>

    <?php else: ?>

    <!-- L'utente non è entrato: gli mostro la form. -->
    <!-- Invio i dati a questa stessa pagina. Uso POST così la password non si vede nell'URL. -->
    <form method="post">
        <p>
            <label for="cognome">Cognome:</label>
            <input type="text" id="cognome" name="cognome" maxlength="50" required>
        </p>
        <p>
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" maxlength="50" required>
        </p>
        <p>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </p>

        <!-- Ho due pulsanti con lo stesso name: dal value capisco quale ho premuto. -->
        <button type="submit" name="azione" value="accedi">Accedi</button>
        <button type="submit" name="azione" value="registra">Registrati</button>
    </form>

    <?php endif; ?>
</body>
</html>