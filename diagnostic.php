<?php
// Diagnostic script to help troubleshoot the booking system
// Run this script to check your database setup and configuration

header('Content-Type: text/html; charset=utf-8');

echo "<h2>FreshFold Laundry System Diagnostic</h2>";
echo "<style>body{font-family:Arial,sans-serif;margin:40px;} .success{color:green;} .error{color:red;} .warning{color:orange;} .info{color:blue;}</style>";

// Check PHP version
echo "<h3>1. PHP Version Check</h3>";
$phpVersion = phpversion();
echo "<p class='info'>Current PHP Version: $phpVersion</p>";

if (version_compare($phpVersion, '5.3.0', '>=')) {
    echo "<p class='success'>✓ PHP version is compatible</p>";
} else {
    echo "<p class='error'>✗ PHP version is too old. Minimum required: 5.3.0</p>";
}

// Check required extensions
echo "<h3>2. Required Extensions</h3>";
$extensions = array('mysqli', 'json');
foreach ($extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "<p class='success'>✓ $ext extension is loaded</p>";
    } else {
        echo "<p class='error'>✗ $ext extension is missing</p>";
    }
}

// Test database connection
echo "<h3>3. Database Connection Test</h3>";
$host = "localhost";
$user = "enterni1_freshfold";
$pass = "djoSZcx4EFbC";
$dbname = "enterni1_freshfold";
try {
    $conn = new mysqli($host, $user, $pass, $dbname);
    
    if ($conn->connect_error) {
        echo "<p class='error'>✗ Database connection failed: " . $conn->connect_error . "</p>";
    } else {
        echo "<p class='success'>✓ Database connection successful</p>";
        echo "<p class='info'>Database: $dbname</p>";
        
        // Check if table exists
        echo "<h3>4. Table Structure Check</h3>";
        $result = $conn->query("SHOW TABLES LIKE 'booking_details'");
        if ($result && $result->num_rows > 0) {
            echo "<p class='success'>✓ Table 'booking_details' exists</p>";
            
            // Check table structure
            $result = $conn->query("DESCRIBE booking_details");
            if ($result) {
                echo "<h4>Table Structure:</h4>";
                echo "<table border='1' style='border-collapse:collapse;'>";
                echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['Field']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Type']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Null']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Key']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Default']) . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            }
            
            // Check for recent entries
            echo "<h4>Recent Bookings (Last 5):</h4>";
            $result = $conn->query("SELECT id, full_name, email, pickup_date, total_price, booking_date FROM booking_details ORDER BY id DESC LIMIT 5");
            if ($result && $result->num_rows > 0) {
                echo "<table border='1' style='border-collapse:collapse;'>";
                echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Pickup Date</th><th>Total</th><th>Booking Date</th></tr>";
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                    echo "<td>" . $row['pickup_date'] . "</td>";
                    echo "<td>₹" . $row['total_price'] . "</td>";
                    echo "<td>" . $row['booking_date'] . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<p class='info'>No bookings found in the database.</p>";
            }
            
        } else {
            echo "<p class='error'>✗ Table 'booking_details' does not exist</p>";
            echo "<p class='warning'>Please run the database setup script first.</p>";
        }
        
        $conn->close();
    }
} catch (Exception $e) {
    echo "<p class='error'>✗ Database error: " . $e->getMessage() . "</p>";
}

// Check file permissions
echo "<h3>5. File Permissions</h3>";
$files = array('send.php', 'diagnostic.php');
foreach ($files as $file) {
    if (file_exists($file)) {
        $perms = fileperms($file);
        echo "<p class='info'>$file permissions: " . sprintf('%o', $perms & 0777) . "</p>";
        if (is_readable($file)) {
            echo "<p class='success'>✓ $file is readable</p>";
        } else {
            echo "<p class='error'>✗ $file is not readable</p>";
        }
    } else {
        echo "<p class='warning'>? $file not found</p>";
    }
}

// Check error logs
echo "<h3>6. Error Log Check</h3>";
$errorLog = ini_get('error_log');
if ($errorLog && file_exists($errorLog)) {
    echo "<p class='info'>Error log location: $errorLog</p>";
    $errors = file_get_contents($errorLog);
    $recentErrors = array_slice(explode("\n", $errors), -10);
    echo "<h4>Recent Errors:</h4>";
    echo "<pre style='background:#f5f5f5;padding:10px;'>";
    foreach ($recentErrors as $error) {
        if (trim($error)) {
            echo htmlspecialchars($error) . "\n";
        }
    }
    echo "</pre>";
} else {
    echo "<p class='warning'>Error log not found or not configured</p>";
}

echo "<h3>7. Test Form Submission</h3>";
echo "<p class='info'>You can test the form submission by sending a POST request to process_booking.php with the following parameters:</p>";
echo "<ul>";
echo "<li>laundry_order = 1</li>";
echo "<li>name = Test User</li>";
echo "<li>email = test@example.com</li>";
echo "<li>phone = 1234567890</li>";
echo "<li>address = Test Address</li>";
echo "<li>pickupDate = " . date('Y-m-d', strtotime('+1 day')) . "</li>";
echo "<li>pickupTime = 09:00-10:00</li>";
echo "<li>orderDetails = {\"Wash + Fold\":{\"Shirt\":2}}</li>";
echo "<li>totalPrice = 50.00</li>";
echo "</ul>";

echo "<hr>";
echo "<p><strong>If you're still getting a 409 error after running this diagnostic:</strong></p>";
echo "<ol>";
echo "<li>Check if there's a unique constraint preventing duplicate bookings</li>";
echo "<li>Try using a different email address</li>";
echo "<li>Check your server's error logs for more details</li>";
echo "<li>Contact your hosting provider if database issues persist</li>";
echo "</ol>";
?>