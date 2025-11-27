<?php

   // Încarcă autoload Composer dacă există
   if (file_exists(__DIR__ . '/vendor/autoload.php')) {
        require_once __DIR__ . '/vendor/autoload.php';
    }

    // Configurația bazei de date
    $config = require_once __DIR__ . '/config.php';

    try {
        // Conectare la baza de date
        $db = new \app\DataBase($config);
    } catch (\Throwable $e) {
        // Eroare conexiune → cod 500 + mesaj
        http_response_code(500);
        echo '<h1>Database connection error</h1>';
        echo '<p>Unable to connect to the database. Check configuration and try again.</p>';
        exit;
    }

    // Include view-ul principal
    require __DIR__ . '/views/index.view.php';

    // Închide conexiunea
    $db = null;
