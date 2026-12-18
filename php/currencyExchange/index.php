<?php
// Elenco valute di riserva (almeno 5), usato se non risponde
$valute = ["EUR" => "Euro", "USD" => "Dollaro USA", "GBP" => "Sterlina", "JPY" => "Yen", "CHF" => "Franco svizzero"];

// ESTENSIONE: popolo la tendina chiedendo l'elenco a HexaRate
$json = @file_get_contents("https://hexarate.paikama.co/api/currencies");
if ($json) {
    $dati = json_decode($json, true);
    if (isset($dati["data"])) {
        $valute = [];
        foreach ($dati["data"] as $v) {
            $valute[$v["code"]] = $v["name"];
        }
    }
}

// Valori ricevuti dalla form (con default)
$importo = $_GET["importo"] ?? 1;
$base    = $_GET["base"]    ?? "EUR";
$target  = $_GET["target"]  ?? "USD";
$risultato = "";

// Se la form è stata inviata, chiedo il cambio all'API
if (isset($_GET["converti"])) {
    $content = @file_get_contents("https://hexarate.paikama.co/api/rates/".$base."/".$target."/latest");
    $result  = json_decode($content, true);

    if (isset($result["data"]["mid"])) {
        $cambio = $result["data"]["mid"];
        $totale = $importo * $cambio;
        $risultato = "$importo $base = " . round($totale, 2) . " $target (cambio: $cambio)";
    } else {
        $risultato = "Errore nel recupero del cambio.";
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Convertitore di valute</title>
</head>
<body>
    <h1>Convertitore di valute</h1>

    <form method="get">
        Importo:
        <input type="number" name="importo" step="0.01" min="0" value="<?= htmlspecialchars($importo) ?>" required>
        <br><br>

        Da:
        <select name="base">
            <?php foreach ($valute as $codice => $nome): ?>
                <option value="<?= $codice ?>" <?= $codice == $base ? "selected" : "" ?>><?= $codice ?> - <?= $nome ?></option>
            <?php endforeach; ?>
        </select>

        A:
        <select name="target">
            <?php foreach ($valute as $codice => $nome): ?>
                <option value="<?= $codice ?>" <?= $codice == $target ? "selected" : "" ?>><?= $codice ?> - <?= $nome ?></option>
            <?php endforeach; ?>
        </select>
        <br><br>

        <input type="submit" name="converti" value="Converti">
    </form>

    <h2><?= $risultato ?></h2>
</body>
</html>