<?php
function getPDO(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        // Cargar la configuración
        $config = require __DIR__ . '/config.php';
        $db = $config['db'];

        try {
            // Construir DSN incluyendo el puerto
            $dsn = "mysql:host={$db['host']};port={$db['port']};dbname={$db['name']};charset=utf8";

            $pdo = new PDO($dsn, $db['user'], $db['password']);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        } catch (PDOException $e) {
            die("Error de conexión a la base de datos: " . $e->getMessage());
        }
    }

    return $pdo;
}
?>
