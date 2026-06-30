<?php
// Database Setup Script
// This script will create the database and import the schema automatically

$host = 'localhost';
$user = 'root';
$pass = '';

function execute_sql_batch($conn, $sql, $label) {
    if (!$conn->multi_query($sql)) {
        echo "Error executing $label: " . $conn->error . "<br>";
        return false;
    }

    do {
        if ($result = $conn->store_result()) {
            $result->free();
        }
    } while ($conn->more_results() && $conn->next_result());

    if ($conn->error) {
        echo "Error executing $label: " . $conn->error . "<br>";
        return false;
    }

    return true;
}

// Create connection without database
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS inventory_system";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully or already exists.<br>";
} else {
    die("Error creating database: " . $conn->error);
}

// Select the database
$conn->select_db('inventory_system');

// Read and execute the schema file
$schema_file = __DIR__ . '/database_schema.sql';
if (file_exists($schema_file)) {
    $sql = file_get_contents($schema_file);
    if (execute_sql_batch($conn, $sql, 'database schema')) {
        echo "Database schema imported successfully!<br>";
    }
    
    // Migrate legacy warehouse table columns if missing
    $migrations = [
        "ALTER TABLE warehouses ADD COLUMN manager_name VARCHAR(255) NULL AFTER capacity",
        "ALTER TABLE warehouses ADD COLUMN manager_contact VARCHAR(50) NULL AFTER manager_name",
        "ALTER TABLE warehouses ADD COLUMN current_usage DECIMAL(10,2) DEFAULT 0 AFTER manager_contact"
    ];
    foreach ($migrations as $migration) {
        if ($conn->query($migration) === TRUE) {
            echo "Migration applied: " . htmlspecialchars($migration) . "<br>";
        }
    }
    $has_current_capacity = $conn->query("SELECT COUNT(*) AS count FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = 'inventory_system' AND TABLE_NAME = 'warehouses' AND COLUMN_NAME = 'current_capacity'");
    $capacity_row = $has_current_capacity ? $has_current_capacity->fetch_assoc() : ['count' => 0];
    if (intval($capacity_row['count'] ?? 0) > 0) {
        $conn->query("UPDATE warehouses SET current_usage = COALESCE(current_capacity, current_usage, 0) WHERE current_usage IS NULL OR current_usage = 0");
    } else {
        $conn->query("UPDATE warehouses SET current_usage = COALESCE(current_usage, 0) WHERE current_usage IS NULL");
    }
    
    // Run schema alignment migrations for legacy databases
    $migrations_file = __DIR__ . '/migrations.sql';
    if (file_exists($migrations_file)) {
        $migration_sql = file_get_contents($migrations_file);
        if (execute_sql_batch($conn, $migration_sql, 'schema migrations')) {
            echo "Schema alignment migrations applied.<br>";
        }
    }
    
    echo "Setup complete! You can now access the application at: <a href='index.php'>index.php</a>";
} else {
    die("Schema file not found: " . $schema_file);
}

$conn->close();
?>
