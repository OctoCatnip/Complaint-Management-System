<?php
/**
 * Database Configuration File
 * Location: config/db.php
 * 
 * This file contains database connection settings
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'complaintmanagement');

// Connection timeout
define('DB_TIMEOUT', 10);

/**
 * Create database connection
 * 
 * @return mysqli Database connection object
 */
function connectDB()
{
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Set charset to utf8mb4
    $conn->set_charset("utf8mb4");

    return $conn;
}

/**
 * Close database connection
 * 
 * @param mysqli $conn Database connection object
 * @return void
 */
function closeDB($conn)
{
    if ($conn) {
        $conn->close();
    }
}

/**
 * Execute a query with error handling
 * 
 * @param string $query SQL query
 * @param array $params Parameters for prepared statement
 * @param string $types Parameter types (e.g., "iss" for int, string, string)
 * @return array|bool Query result or false on failure
 */
function executeQuery($query, $params = [], $types = '')
{
    $conn = connectDB();
    
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        error_log("Prepare failed: " . $conn->error);
        return false;
    }
    
    if (!empty($params) && !empty($types)) {
        $stmt->bind_param($types, ...$params);
    }
    
    if (!$stmt->execute()) {
        error_log("Execute failed: " . $stmt->error);
        return false;
    }
    
    $result = $stmt->get_result();
    $stmt->close();
    closeDB($conn);
    
    return $result;
}

?>
