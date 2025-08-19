<?php
// Enhanced FreshFold Booking System
// Compatible with PHP 5.6+ and all modern versions
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

// Error reporting for debugging (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1); // Set to 0 in production
ini_set('log_errors', 1);

// Function to log errors
function logError($message) {
    $logFile = __DIR__ . '/booking_errors.log';
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$timestamp] $message" . PHP_EOL, FILE_APPEND | LOCK_EX);
}

// Function to send JSON response
function sendResponse($success, $message, $data = null) {
    $response = [
        'success' => $success,
        'message' => $message
    ];
    if ($data !== null) {
        $response['data'] = $data;
    }
    echo json_encode($response);
    exit();
}

// Function to validate email
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Function to validate phone number (Indian format)
function isValidPhone($phone) {
    $phone = preg_replace('/[^0-9]/', '', $phone);
    return strlen($phone) === 10 && preg_match('/^[6-9]/', $phone);
}

// Function to sanitize input
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Function to send confirmation email
function sendConfirmationEmail($userEmail, $userName, $bookingId, $pickupDate, $pickupTime, $address, $totalPrice, $services) {
    $fromEmail = "support@freshfold.co.in";
    $fromName = "FreshFold Laundry";
    $subject = "Booking Confirmation - Order #" . $bookingId;
    
    // Build service details for email
    $serviceDetails = "";
    foreach ($services as $serviceName => $items) {
        $serviceDetails .= "<h4>" . htmlspecialchars($serviceName) . "</h4>\n";
        $serviceDetails .= "<ul>\n";
        foreach ($items as $item => $quantity) {
            $serviceDetails .= "<li>" . htmlspecialchars(ucfirst(str_replace('_', ' ', $item))) . ": " . (int)$quantity . "</li>\n";
        }
        $serviceDetails .= "</ul>\n";
    }
    
    // HTML email template
    $emailBody = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <title>Booking Confirmation</title>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background-color: #4CAF50; color: white; padding: 20px; text-align: center; }
            .content { padding: 20px; background-color: #f9f9f9; }
            .booking-details { background-color: white; padding: 15px; margin: 10px 0; border-radius: 5px; }
            .footer { background-color: #333; color: white; padding: 15px; text-align: center; margin-top: 20px; }
            .highlight { color: #4CAF50; font-weight: bold; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>Booking Confirmation</h1>
                <p>Thank you for choosing FreshFold Laundry!</p>
            </div>
            
            <div class='content'>
                <p>Dear <strong>" . htmlspecialchars($userName) . "</strong>,</p>
                
                <p>Your laundry booking has been confirmed. Here are your booking details:</p>
                
                <div class='booking-details'>
                    <h3>Booking Information</h3>
                    <p><strong>Booking ID:</strong> <span class='highlight'>#" . $bookingId . "</span></p>
                    <p><strong>Pickup Date:</strong> " . htmlspecialchars($pickupDate) . "</p>
                    <p><strong>Pickup Time:</strong> " . htmlspecialchars($pickupTime) . "</p>
                    <p><strong>Address:</strong> " . htmlspecialchars($address) . "</p>
                    <p><strong>Total Amount:</strong> <span class='highlight'>₹" . number_format($totalPrice, 2) . "</span></p>
                </div>
                
                <div class='booking-details'>
                    <h3>Services Booked</h3>
                    " . $serviceDetails . "
                </div>
                
                <div class='booking-details'>
                    <h3>What's Next?</h3>
                    <ul>
                        <li>Our team will arrive at your location on the scheduled date and time</li>
                        <li>Please have your laundry ready for pickup</li>
                        <li>We'll process your items with care and return them fresh and clean</li>
                        <li>Payment can be made upon delivery</li>
                    </ul>
                </div>
                
                <p>If you have any questions or need to make changes to your booking, please contact us at:</p>
                <p><strong>Phone:</strong> +91 98460 69833<br>
                <strong>Email:</strong> support@freshfold.co.in</p>
            </div>
            
            <div class='footer'>
                <p>&copy; 2025 FreshFold Laundry. All rights reserved.</p>
                <p>This is an automated message, please do not reply to this email.</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    // Email headers
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: " . $fromName . " <" . $fromEmail . ">" . "\r\n";
    $headers .= "Reply-To: " . $fromEmail . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();
    
    // Send email
    $result = @mail($userEmail, $subject, $emailBody, $headers);
    if (!$result) {
        logError("Failed to send email to: $userEmail");
    }
    return $result;
}

try {
    // Get and decode JSON input
    $input = file_get_contents('php://input');
    if (empty($input)) {
        sendResponse(false, 'No data received');
    }
    
    // Log the received data for debugging
    logError("Received data: " . $input);
    
    $data = json_decode($input, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        logError("JSON decode error: " . json_last_error_msg());
        sendResponse(false, 'Invalid JSON data: ' . json_last_error_msg());
    }
    
    // Log parsed data
    logError("Parsed data: " . print_r($data, true));
    
    // Validate required fields
    $requiredFields = ['name', 'email', 'phone', 'address', 'pickupDate', 'pickupTime', 'totalPrice'];
    foreach ($requiredFields as $field) {
        if (empty($data[$field])) {
            sendResponse(false, "Missing required field: $field");
        }
    }
    
    // Sanitize and validate inputs
    $full_name = sanitizeInput($data['name']);
    $email = sanitizeInput($data['email']);
    $phone = sanitizeInput($data['phone']);
    $address = sanitizeInput($data['address']);
    $pickup_date = sanitizeInput($data['pickupDate']);
    $pickup_time = sanitizeInput($data['pickupTime']);
    $total_price = floatval($data['totalPrice']);
    
    // Validate email format
    if (!isValidEmail($email)) {
        sendResponse(false, 'Invalid email format');
    }
    
    // Validate phone number
    if (!isValidPhone($phone)) {
        sendResponse(false, 'Invalid phone number. Please enter a valid 10-digit Indian mobile number');
    }
    
    // Validate pickup date (must be future date)
    $pickup_timestamp = strtotime($pickup_date);
    if ($pickup_timestamp === false || $pickup_timestamp < strtotime('today')) {
        sendResponse(false, 'Invalid pickup date. Please select a future date');
    }
    
    // Validate total price
    if ($total_price <= 0) {
        sendResponse(false, 'Invalid total price');
    }
    
    // Check if services are provided
    if (empty($data['orderDetails']) || !is_array($data['orderDetails'])) {
        sendResponse(false, 'No services selected');
    }
    
    // Database configuration - Use correct credentials
    $host = "localhost";
    $user = "enterni1_freshfold"; // Using test credentials as they seem to work
    $pass = "djoSZcx4EFbC";
    $dbname = "enterni1_freshfold";
    
    // Create database connection with error handling
    $conn = new mysqli($host, $user, $pass, $dbname);
    
    // Check connection
    if ($conn->connect_error) {
        logError("Database connection failed: " . $conn->connect_error);
        sendResponse(false, 'Database connection failed. Please try again later.');
    }
    
    // Set charset for proper UTF-8 handling
    $conn->set_charset("utf8");
    
    // Check if booking_details table exists
    $tableCheck = $conn->query("SHOW TABLES LIKE 'booking_details'");
    if ($tableCheck->num_rows === 0) {
        logError("Table 'booking_details' does not exist");
        sendResponse(false, 'Database table not found. Please contact support.');
    }
    
    // Prepare base data for insertion
    $columns = ['full_name', 'email', 'phone', 'address', 'pickup_date', 'pickup_time', 'total_price', 'submitted_at'];
    $placeholders = ['?', '?', '?', '?', '?', '?', '?', '?'];
    $values = [$full_name, $email, $phone, $address, $pickup_date, $pickup_time, $total_price, date('Y-m-d H:i:s')];
    $types = 'ssssssds';
    
    // Service mapping
    $serviceMap = [
        'Dry Cleaning' => 'dry_cleaning',
        'Ironing' => 'ironing',
        'Wash + Fold' => 'wash_fold',
        'Drying + Fold' => 'drying_fold',
        'Wash + Dry + Iron' => 'wash_dry_iron',
    ];
    
    $selectedServices = []; // Store selected services for email
    
    // Process services
    foreach ($serviceMap as $serviceLabel => $columnName) {
        if (!empty($data['orderDetails'][$serviceLabel]) && is_array($data['orderDetails'][$serviceLabel])) {
            // Filter out items with quantity 0
            $filteredItems = array_filter($data['orderDetails'][$serviceLabel], function ($qty) {
                return is_numeric($qty) && intval($qty) > 0;
            });
            
            if (!empty($filteredItems)) {
                // Check if column exists in database
                $columnCheck = $conn->query("SHOW COLUMNS FROM booking_details LIKE '$columnName'");
                if ($columnCheck->num_rows > 0) {
                    $columns[] = $columnName;
                    $placeholders[] = '?';
                    $values[] = json_encode($filteredItems);
                    $types .= 's';
                    $selectedServices[$serviceLabel] = $filteredItems;
                }
            }
        }
    }
    
    // Ensure at least one service is selected
    if (empty($selectedServices)) {
        sendResponse(false, 'Please select at least one service with valid quantities');
    }
    
    // Build and prepare SQL statement
    $sql = "INSERT INTO booking_details (" . implode(", ", $columns) . ") VALUES (" . implode(", ", $placeholders) . ")";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        logError("SQL prepare failed: " . $conn->error);
        sendResponse(false, 'Database error. Please try again later.');
    }
    
    // Bind parameters - Check PHP version for compatibility
    if (PHP_VERSION_ID >= 50600) {
        // PHP 5.6+ supports argument unpacking
        $stmt->bind_param($types, ...$values);
    } else {
        // Fallback for older PHP versions
        $ref = array($types);
        for ($i = 0; $i < count($values); $i++) {
            $ref[] = &$values[$i];
        }
        call_user_func_array(array($stmt, 'bind_param'), $ref);
    }
    
    // Execute the statement
    if ($stmt->execute()) {
        $booking_id = $conn->insert_id;
        
        // Close database connection
        $stmt->close();
        $conn->close();
        
        // Send confirmation email
        $emailSent = sendConfirmationEmail($email, $full_name, $booking_id, $pickup_date, $pickup_time, $address, $total_price, $selectedServices);
        
        if ($emailSent) {
            sendResponse(true, 'Booking successfully saved and confirmation email sent!', [
                'booking_id' => $booking_id,
                'email_sent' => true
            ]);
        } else {
            sendResponse(true, 'Booking saved successfully, but failed to send confirmation email.', [
                'booking_id' => $booking_id,
                'email_sent' => false
            ]);
        }
    } else {
        logError("SQL execution failed: " . $stmt->error);
        $stmt->close();
        $conn->close();
        sendResponse(false, 'Failed to save booking. Please try again.');
    }
    
} catch (Exception $e) {
    logError("Exception: " . $e->getMessage() . " | File: " . $e->getFile() . " | Line: " . $e->getLine());
    sendResponse(false, 'An unexpected error occurred: ' . $e->getMessage());
} catch (Error $e) {
    // For PHP 7+ Fatal Error handling
    logError("Fatal Error: " . $e->getMessage() . " | File: " . $e->getFile() . " | Line: " . $e->getLine());
    sendResponse(false, 'An unexpected error occurred: ' . $e->getMessage());
}
?>