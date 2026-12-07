<?php

$host = getenv('DB_HOST') ?: 'gateway01.us-west-2.prod.aws.tidbcloud.com';
$port = getenv('DB_PORT') ?: '4000';
$username = getenv('DB_USERNAME') ?: 'zmMCHpCwBDZSAP1.root';
$password = getenv('DB_PASSWORD');
$caPath = __DIR__ . DIRECTORY_SEPARATOR . 'isrgrootx1.pem';

if ($password === false || $password === '') {
    fwrite(STDERR, "Set DB_PASSWORD as an environment variable before running this script.\n");
    exit(1);
}

if (!file_exists($caPath)) {
    fwrite(STDERR, "Missing TiDB CA certificate: {$caPath}\n");
    exit(1);
}

$options = [
    PDO::MYSQL_ATTR_SSL_CA => $caPath,
    PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => true,
];

try {
    $pdo = new PDO(
        "mysql:host={$host};port={$port};dbname=test",
        $username,
        $password,
        $options
    );

    echo "Connected successfully!\n";

    $databases = $pdo->query('SHOW DATABASES')->fetchAll(PDO::FETCH_COLUMN);
    echo "Available databases:\n";
    print_r($databases);

    $pdo->exec('CREATE DATABASE IF NOT EXISTS `study_assistant`');
    echo "Database `study_assistant` checked/created!\n";
} catch (Throwable $e) {
    fwrite(STDERR, "Error: " . $e->getMessage() . "\n");
    exit(1);
}
