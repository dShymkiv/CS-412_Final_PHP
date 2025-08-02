<?php
/**
 * Database Configuration
 * Local MySQL connection settings
 */

// Database connection constants
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3307');
define('DB_NAME', 'medicare_db');
define('DB_USER', 'root');
define('DB_PASS', 'root');

/**
 * Get database connection
 * @return PDO
 */
function getDBConnection() {
    static $pdo = null;
    
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $pdo = new PDO($dsn, DB_USER, DB_PASS);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
    
    return $pdo;
}

/**
 * Initialize database tables
 * Creates all necessary tables if they don't exist
 */
function initializeDatabase() {
    try {
        $pdo = getDBConnection();
        
        // Check if tables already exist
        $stmt = $pdo->query("SHOW TABLES LIKE 'Role'");
        if ($stmt->rowCount() > 0) {
            return; // Tables already exist
        }
        
        // Run migrations if tables don't exist
        $migrationsDir = __DIR__ . '/../database/migrations/';
        $migrationFiles = glob($migrationsDir . '*.sql');
        sort($migrationFiles);
        
        foreach ($migrationFiles as $migrationFile) {
            $sql = file_get_contents($migrationFile);
            $statements = explode(';', $sql);
            
            foreach ($statements as $statement) {
                $statement = trim($statement);
                if (!empty($statement) && !preg_match('/^(--|\/\*)/', $statement)) {
                    $pdo->exec($statement);
                }
            }
        }
        
    } catch (PDOException $e) {
        die("Database initialization failed: " . $e->getMessage());
    }
}

/**
 * Test database connection
 * @return bool
 */
function testDatabaseConnection() {
    try {
        $pdo = getDBConnection();
        $pdo->query("SELECT 1");
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * Get database statistics
 * @return array
 */
function getDatabaseStats() {
    try {
        $pdo = getDBConnection();
        
        $stats = [];
        
        // Count users
        $stmt = $pdo->query("SELECT COUNT(*) FROM `User`");
        $stats['total_users'] = $stmt->fetchColumn();
        
        // Count patients
        $stmt = $pdo->query("SELECT COUNT(*) FROM Patient");
        $stats['total_patients'] = $stmt->fetchColumn();
        
        // Count appointments
        $stmt = $pdo->query("SELECT COUNT(*) FROM Appointment");
        $stats['total_appointments'] = $stmt->fetchColumn();
        
        // Count products
        $stmt = $pdo->query("SELECT COUNT(*) FROM products");
        $stats['total_products'] = $stmt->fetchColumn();
        
        // Count orders
        $stmt = $pdo->query("SELECT COUNT(*) FROM orders");
        $stats['total_orders'] = $stmt->fetchColumn();
        
        return $stats;
        
    } catch (PDOException $e) {
        return ['error' => $e->getMessage()];
    }
}

/**
 * Backup database
 * @param string $backupPath
 * @return bool
 */
function backupDatabase($backupPath = null) {
    if ($backupPath === null) {
        $backupPath = __DIR__ . '/../backups/medicare_backup_' . date('Y-m-d_H-i-s') . '.sql';
    }
    
    // Create backups directory if it doesn't exist
    $backupDir = dirname($backupPath);
    if (!is_dir($backupDir)) {
        mkdir($backupDir, 0755, true);
    }
    
    $command = sprintf(
        'mysqldump -h %s -P %s -u %s -p%s %s > %s',
        DB_HOST,
        DB_PORT,
        DB_USER,
        DB_PASS,
        DB_NAME,
        $backupPath
    );
    
    exec($command, $output, $returnCode);
    
    return $returnCode === 0;
}

/**
 * Restore database from backup
 * @param string $backupPath
 * @return bool
 */
function restoreDatabase($backupPath) {
    if (!file_exists($backupPath)) {
        return false;
    }
    
    $command = sprintf(
        'mysql -h %s -P %s -u %s -p%s %s < %s',
        DB_HOST,
        DB_PORT,
        DB_USER,
        DB_PASS,
        DB_NAME,
        $backupPath
    );
    
    exec($command, $output, $returnCode);
    
    return $returnCode === 0;
}

/**
 * Get database connection info
 * @return array
 */
function getDatabaseInfo() {
    return [
        'host' => DB_HOST,
        'port' => DB_PORT,
        'database' => DB_NAME,
        'username' => DB_USER,
        'charset' => 'utf8mb4'
    ];
}

// Auto-initialize database on first load
if (!defined('DB_INITIALIZED')) {
    define('DB_INITIALIZED', true);
    // Uncomment the line below to auto-initialize database
    // initializeDatabase();
}
?> 