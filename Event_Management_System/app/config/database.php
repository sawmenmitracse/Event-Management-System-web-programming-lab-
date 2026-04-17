<?php

declare(strict_types=1);

function dbConfig(): array
{
    return [
        'host' => '127.0.0.1',
        'port' => '3306',
        'database' => 'event_management_system',
        'username' => 'root',
        'password' => '',
    ];
}

function db(): PDO
{
    static $pdo;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $config = dbConfig();
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        $config['host'],
        $config['port'],
        $config['database']
    );

    try {
        $pdo = new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    } catch (PDOException $exception) {
        http_response_code(500);
        echo '<h1>Database Connection Error</h1>';
        echo '<p>Please create the <strong>event_management_system</strong> database in phpMyAdmin and import <strong>database/schema-mysql.sql</strong>.</p>';
        echo '<p>Details: ' . htmlspecialchars($exception->getMessage()) . '</p>';
        exit;
    }

    return $pdo;
}

function initializeDatabase(): void
{
    $pdo = db();

    $pdo->exec(<<<'SQL'
        CREATE TABLE IF NOT EXISTS users (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(150) NOT NULL,
            email VARCHAR(190) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            role ENUM('organizer', 'participant') NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    SQL);

    $pdo->exec(<<<'SQL'
        CREATE TABLE IF NOT EXISTS events (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            organizer_id INT UNSIGNED NOT NULL,
            title VARCHAR(200) NOT NULL,
            category VARCHAR(100) NOT NULL,
            location VARCHAR(200) NOT NULL,
            capacity INT UNSIGNED NOT NULL,
            start_datetime DATETIME NOT NULL,
            end_datetime DATETIME NOT NULL,
            description TEXT NOT NULL,
            status ENUM('scheduled', 'open', 'closed', 'canceled') NOT NULL DEFAULT 'scheduled',
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT fk_events_organizer
                FOREIGN KEY (organizer_id) REFERENCES users(id) ON DELETE CASCADE,
            CONSTRAINT chk_events_capacity CHECK (capacity > 0)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    SQL);

    $pdo->exec(<<<'SQL'
        CREATE TABLE IF NOT EXISTS registrations (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            event_id INT UNSIGNED NOT NULL,
            participant_id INT UNSIGNED NOT NULL,
            registered_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT uq_event_participant UNIQUE (event_id, participant_id),
            CONSTRAINT fk_registrations_event
                FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
            CONSTRAINT fk_registrations_participant
                FOREIGN KEY (participant_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    SQL);

}
