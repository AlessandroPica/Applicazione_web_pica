<?php
$file = 'utenti.json';
$utenti = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

$cf = $_POST['cf'];
$nome = $_POST['nome'];
$cognome = $_POST['cognome'];
$data_nascita = $_POST['data_nascita'];

$gia_registrato = false;
foreach ($utenti as $utente) {
    if ($utente['cf'] == $cf) {
        $gia_registrato = true;
        break;
    }
}

if ($gia_registrato) {
    echo "Utente già registrato.";
} else {
    $utenti[] = [
        'cf' => $cf,
        'nome' => $nome,
        'cognome' => $cognome,
        'data_nascita' => $data_nascita
    ];
    file_put_contents($file, json_encode($utenti));
    echo "Registrazione completata!";
}
?>