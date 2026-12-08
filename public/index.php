
<?php

require_once __DIR__ . '/../vendor/autoload.php';

\Flight::route('GET /', function () {
    echo 'Bienvenue sur Biblio !';
});

\Flight::start();