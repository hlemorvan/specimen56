<?php
try {
    $pdo = new PDO('mysql:host=mysql;dbname=specimen', 'root', 'root');
    $version = $pdo->query('SELECT VERSION()')->fetchColumn();
    echo 'MySQL ' . $version . PHP_EOL;
} catch (PDOException $e) {
    http_response_code(503);
    echo 'Error: ' . $e->getMessage() . PHP_EOL;
}
