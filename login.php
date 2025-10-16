<?php
$file = 'utenti.json';
$utenti = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

$cf = $_POST['cf'];
$trovato = false;

foreach ($utenti as $utente) {
    if ($utente['cf'] == $cf) {
        $trovato = true;
        break;
    }
}

if ($trovato) {
    echo "Login riuscito!";
} else {
    echo "Utente non trovato.";
}
?>



