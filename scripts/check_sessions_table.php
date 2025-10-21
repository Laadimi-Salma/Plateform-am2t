<?php

try {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=am2t;charset=utf8mb4", "root", "", array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
    $stmt = $pdo->query("SHOW TABLES LIKE 'sessions'");
    $rows = $stmt->fetchAll(PDO::FETCH_NUM);
    if ($rows) {
        echo "FOUND\n";
        foreach ($rows as $r) { echo $r[0]."\n"; }
    } else {
        echo "NOT FOUND\n";
    }
} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
