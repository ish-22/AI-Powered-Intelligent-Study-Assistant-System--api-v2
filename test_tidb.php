<?php
$options = [
    PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => false,
];
try {
    $pdo = new PDO(
        'mysql:host=gateway01.us-west-2.prod.aws.tidbcloud.com;port=4000;dbname=test',
        'zmMCHpCwBDZSAP1.root',
        'FPg5zvi2OZQn5gFh',
        $options
    );
    echo "Connected successfully!\n";
    $stmt = $pdo->query('SHOW DATABASES');
    print_r($stmt->fetchAll(PDO::FETCH_COLUMN));

    // Create study_assistant database if not exists
    $pdo->exec('CREATE DATABASE IF NOT EXISTS study_assistant');
    echo "Database study_assistant checked/created!\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
