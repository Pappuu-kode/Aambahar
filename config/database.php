<?php

$DB_CONFIG = [
    'host' => getenv('DB_HOST') ?: 'localhost',
    'port' => getenv('DB_PORT') ?: '3306',
    'dbname' => getenv('DB_NAME') ?: 'aambahar_db',
    'username' => getenv('DB_USER') ?: 'root',
    'password' => getenv('DB_PASS') ?: '',
];

function getDbConnection(): PDO {
    global $DB_CONFIG;

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        $DB_CONFIG['host'],
        $DB_CONFIG['port'],
        $DB_CONFIG['dbname']
    );

    try {
        $pdo = new PDO($dsn, $DB_CONFIG['username'], $DB_CONFIG['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        throw new RuntimeException('Database connection failed: ' . $e->getMessage());
    }
}

function getSiteSettings(PDO $pdo): array {
    $stmt = $pdo->prepare('SELECT * FROM site_settings ORDER BY id DESC LIMIT 1');
    $stmt->execute();
    $settings = $stmt->fetch();

    if (!$settings) {
        return [
            'site_name' => 'Aam Bahar',
            'site_email' => 'hello@aambahar.com',
            'whatsapp' => '+8801700000000',
            'delivery_fee' => 60,
            'maintenance_mode' => 0,
        ];
    }

    return $settings;
}
