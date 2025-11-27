<?php
    if (file_exists(__DIR__ . '/vendor/autoload.php')) {
        require_once __DIR__ . '/vendor/autoload.php';
    }

    use app\DataBase;

    $config = require_once __DIR__ . '/config.php';
    try {
        $db = new DataBase($config);
    } catch (\Throwable $e) {
        // mesaj de eroare 
        http_response_code(500);
        echo '<h1>Database connection error</h1>';
        echo '<p>Please check your database configuration in config.php.</p>';
        exit;
    }

    // obtine înregistrările existente din tabelul amenzi
    try {
        $rows = $db->query('SELECT * FROM amenzi', [], PDO::FETCH_OBJ) ?: [];
    } catch (\Throwable $e) {
        $rows = [];
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // curatarea bazei de data
        $nume = trim((string) filter_input(INPUT_POST, 'nume', FILTER_SANITIZE_SPECIAL_CHARS));
        $faptas = trim((string) filter_input(INPUT_POST, 'faptas', FILTER_SANITIZE_SPECIAL_CHARS));

        if ($nume !== '' && $faptas !== '') {
            $insert = $db->query("INSERT INTO amenzi (nume, faptas) VALUES (:nume, :faptas)", [
                'nume' => $nume,
                'faptas' => $faptas
            ]);

            // retreiterea formularului
            header('Location: ' . $_SERVER['REQUEST_URI']);
            exit;
        }
    }

    require __DIR__ . '/views/amenzi.view.php';
    //inchide conexiunea la baza de date
    $db = null;