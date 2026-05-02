<?php
/**
 * Database Setup Script
 * Run this once to set up the database
 */

// Load environment
$env_file = __DIR__ . '/.env';
if (!file_exists($env_file)) {
    die('ERROR: .env file not found. Please create it first.');
}

$env = parse_ini_file($env_file);
$host = $env['DB_HOST'] ?? '127.0.0.1';
$user = $env['DB_USER'] ?? 'root';
$pass = $env['DB_PASS'] ?? '';
$db_name = $env['DB_NAME'] ?? 'reservation';

// Connect without database first
try {
    $pdo = new PDO("mysql:host={$host}", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    
    echo "✓ Connected to MySQL\n";
    
    // Read and execute schema
    $schema = file_get_contents(__DIR__ . '/schema.sql');
    
    // Split by semicolon and execute each statement
    $statements = array_filter(array_map('trim', explode(';', $schema)));
    
    foreach ($statements as $sql) {
        if (!empty($sql)) {
            $pdo->exec($sql);
            echo "✓ Executed: " . substr($sql, 0, 50) . "...\n";
        }
    }
    
    echo "\n✅ Database setup complete!\n";
    echo "Database: {$db_name}\n";
    echo "Tables created: users, resources, reservations\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
