<?php
// Database setup script
echo "Setting up ShopMaster database...\n";

// Database configuration
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'shopmaster';

try {
    // Connect to MySQL without database
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$database`");
    echo "✓ Database '$database' created successfully\n";
    
    // Select database
    $pdo->exec("USE `$database`");
    
    // Read and execute schema
    $schema = file_get_contents('database/schema.sql');
    
    // Split by semicolon and execute each statement
    $statements = explode(';', $schema);
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement)) {
            try {
                $pdo->exec($statement);
            } catch (PDOException $e) {
                // Skip errors for statements that might already exist
                if (strpos($e->getMessage(), 'already exists') === false) {
                    echo "Warning: " . $e->getMessage() . "\n";
                }
            }
        }
    }
    
    echo "✓ Database schema imported successfully\n";
    echo "✓ Sample data inserted\n";
    echo "\n🎉 Database setup complete!\n";
    echo "You can now access your application at: http://localhost:8000\n";
    echo "Admin login: admin@shopmaster.com / admin123\n";
    
} catch (PDOException $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "\n";
    echo "\nPlease check:\n";
    echo "1. MySQL is running\n";
    echo "2. Username and password are correct\n";
    echo "3. MySQL is accessible from PHP\n";
}
?>
