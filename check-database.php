<?php

require_once __DIR__ . '/config/connection.php';

$status = 'Koneksi database gagal.';
$details = '';
$success = false;

try {
    $database = new DatabaseConnection();
    $connection = $database->getConnection();

    if ($connection->query('SELECT 1') !== false) {
        $success = true;
        $status = 'Koneksi database berhasil.';
        $details = 'Database: iot-project | Server: ' . $connection->server_info;
    }

    $database->closeConnection();
} catch (Throwable $exception) {
    $details = $exception->getMessage();
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Koneksi Database</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3f4f6; padding: 40px; }
        .result { max-width: 600px; margin: auto; padding: 24px; border-radius: 8px; background: white; box-shadow: 0 2px 10px rgba(0, 0, 0, .08); }
        .success { color: #15803d; }
        .error { color: #b91c1c; }
        p { overflow-wrap: anywhere; }
    </style>
</head>
<body>
    <main class="result">
        <h1 class="<?= $success ? 'success' : 'error' ?>">
            <?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>
        </h1>
        <p><?= htmlspecialchars($details, ENT_QUOTES, 'UTF-8') ?></p>
    </main>
</body>
</html>
