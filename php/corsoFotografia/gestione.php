<?php
$pdo = new PDO(
    "mysql:host=db;dbname=CorsoFotografia;charset=utf8mb4",
    "root", ""
);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

$operat = $_POST["operat"];

if ($operat == "registra") {
    $cognome = $_POST["cognome"];
    $nome = $_POST["nome"];
    $codFIsc = $_POST["codFisc"];
    $email = $_POST["email"];

    $sql = "INSERT INTO Iscrizioni (cognome, nome, codice_fiscale, email) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$cognome, $nome, $codFIsc, $email]);

    echo "Iscrizione registrata correttamente";
}

if ($operat == "visualizza") {
    $sql = "SELECT * FROM Iscrizioni";
    $stmt = $pdo->query($sql);
    $iscritti = $stmt->fetchAll();

    if (count($iscritti) == 0) {
        echo "Nessuna iscrizione trovata";
    } else {
        echo "<table>";
        echo "<tr><th>Cognome</th><th>Nome</th><th>Codice fiscale</th><th>E-mail</th></tr>";
        foreach ($iscritti as $iscritto) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($iscritto["cognome"]) . "</td>";
            echo "<td>" . htmlspecialchars($iscritto["nome"]) . "</td>";
            echo "<td>" . htmlspecialchars($iscritto["codice_fiscale"]) . "</td>";
            echo "<td>" . htmlspecialchars($iscritto["email"]) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
}
