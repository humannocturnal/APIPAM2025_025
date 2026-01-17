<?php
// Database setup script
$host = 'localhost';
$user = 'root';
$pass = '';

try {
    // Connect to MySQL
    $conn = new mysqli($host, $user, $pass);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    echo "Connected successfully to MySQL<br>";
    
    // Read SQL file
    $sql = file_get_contents('database.sql');
    
    // Execute multi query
    if ($conn->multi_query($sql)) {
        echo "Database imported successfully!<br>";
        
        // Clear all results
        do {
            if ($result = $conn->store_result()) {
                $result->free();
            }
        } while ($conn->more_results() && $conn->next_result());
        
        echo "<br>Setup completed! You can now close this page.<br>";
        echo "<a href='test.php'>Test API Connection</a>";
    } else {
        echo "Error importing database: " . $conn->error;
    }
    
    $conn->close();
    
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>
