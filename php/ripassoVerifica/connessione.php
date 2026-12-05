<?php
// Modifica queste quattro impostazioni in base al tuo MySQL locale.
$host = '127.0.0.1';
$utenteDb = 'root';
$passwordDb = '';
$nomeDb = 'verifica_php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli($host, $utenteDb, $passwordDb, $nomeDb);
$db->set_charset('utf8mb4');
