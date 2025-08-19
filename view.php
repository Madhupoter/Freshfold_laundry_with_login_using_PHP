<?php
// DB config
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "laundry_service";
$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$searchCondition = '';
$params = [];
$types = '';

if (!empty($search)) {
    $searchCondition = "WHERE full_name LIKE ? OR email LIKE ? OR phone LIKE ? OR address LIKE ? OR id LIKE ?";
    $searchTerm = "%$search%";
    $params = [$searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm];
    $types = 'sssss';
}

// Fetch booking data
$sql = "SELECT * FROM booking_details $searchCondition ORDER BY id DESC";
$stmt = $conn->prepare($sql);

if (!empty($search)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

// Service columns
$serviceColumns = [
    'dry_cleaning' => 'Dry Cleaning',
    'ironing' => 'Ironing',
    'wash_fold' => 'Wash + Fold',
    'drying_fold' => 'Drying + Fold',
    'wash_dry_iron' => 'Wash + Dry + Iron'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laundry Bookings</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 20px;
            line-height: 1.6;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 40px;
            font-size: 2.2rem;
            font-weight: 600;
        }

        /* Search */
        .search-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            border: 1px solid #e9ecef;
        }

        .search-form {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .search-input {
            flex: 1;
            padding: 14px 18px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.2s;
        }

        .search-input:focus {
            outline: none;
            border-color: #007bff;
        }

        .search-btn, .clear-btn {
            padding: 14px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            transition: background-color 0.2s;
        }

        .search-btn {
            background: #007bff;
            color: white;
        }

        .clear-btn {
            background: #6c757d;
            color: white;
        }

        .search-btn:hover {
            background: #0056b3;
        }

        .clear-btn:hover {
            background: #545b62;
        }

        /* Results info */
        .results-info {
            text-align: center;
            margin-bottom: 25px;
            color: #495057;
            font-size: 16px;
            font-weight: 500;
        }

        /* Accordion */
        .accordion-item {
            background: white;
            margin-bottom: 15px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            overflow: hidden;
            border: 1px solid #e9ecef;
        }

        .accordion-header {
            background: #f8f9fa;
            padding: 20px 25px;
            cursor: pointer;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background-color 0.2s;
        }

        .accordion-header:hover {
            background: #e9ecef;
        }

        .accordion-header.active {
            background: #007bff;
            color: white;
        }

        .booking-info {
            display: flex;
            gap: 40px;
            align-items: center;
            flex-wrap: wrap;
        }

        .info-item {
            font-size: 15px;
            min-width: 120px;
        }

        .info-label {
            font-weight: 600;
            color: #6c757d;
            margin-bottom: 4px;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-value {
            font-size: 16px;
            font-weight: 500;
            color: #2c3e50;
        }

        .accordion-header.active .info-label {
            color: rgba(255,255,255,0.8);
        }

        .accordion-header.active .info-value {
            color: white;
        }

        .price {
            background: #28a745;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 16px;
        }

        .accordion-header.active .price {
            background: rgba(255,255,255,0.2);
        }

        .accordion-icon {
            font-size: 16px;
            transition: transform 0.3s;
            margin-left: 10px;
        }

        .accordion-header.active .accordion-icon {
            transform: rotate(180deg);
        }

        .accordion-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .accordion-content.active {
            max-height: 1000px;
        }

        .accordion-body {
            padding: 20px;
        }

        /* Customer details */
        .customer-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .detail-item {
            background: #f8f9fa;
            padding: 12px;
            border-radius: 5px;
            border-left: 3px solid #007bff;
        }

        .detail-label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .detail-value {
            font-weight: bold;
            color: #333;
        }

        /* Services */
        .services-section {
            background: #fff;
            border: 1px solid #e9ecef;
            border-radius: 5px;
            padding: 15px;
        }

        .services-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #333;
            border-bottom: 1px solid #e9ecef;
            padding-bottom: 8px;
        }

        .service-type {
            margin-bottom: 15px;
        }

        .service-type h4 {
            color: #007bff;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .service-items {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 8px;
        }

        .service-item {
            background: #f8f9fa;
            padding: 8px 12px;
            border-radius: 4px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
        }

        .item-quantity {
            background: #28a745;
            color: white;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: bold;
        }

        .no-results {
            text-align: center;
            color: #666;
            margin-top: 50px;
            font-size: 16px;
        }

        @media (max-width: 768px) {
            .search-form {
                flex-direction: column;
            }

            .booking-info {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }

            .customer-details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Laundry Service Bookings</h1>

        <!-- Search -->
        <div class="search-box">
            <form class="search-form" method="GET">
                <input 
                    type="text" 
                    name="search" 
                    class="search-input" 
                    placeholder="Search by name, email, phone, address, or booking ID..."
                    value="<?php echo htmlspecialchars($search); ?>"
                >
                <button type="submit" class="search-btn">Search</button>
                <?php if (!empty($search)): ?>
                    <a href="?" class="clear-btn">Clear</a>
                <?php endif; ?>
            </form>
        </div>

        <?php if (!empty($search)): ?>
            <div class="results-info">
                <?php 
                $totalResults = $result->num_rows;
                echo $totalResults > 0 
                    ? "Found $totalResults result" . ($totalResults > 1 ? 's' : '') . " for \"" . htmlspecialchars($search) . "\""
                    : "No results found for \"" . htmlspecialchars($search) . "\"";
                ?>
            </div>
        <?php endif; ?>

        <?php if ($result && $result->num_rows > 0): ?>
            <?php $index = 0; ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="accordion-item">
                    <div class="accordion-header" onclick="toggleAccordion(<?php echo $index; ?>)">
                        <div class="booking-info">
                            <div class="info-item">
                                <div class="info-label">ID:</div>
                                <div>#<?php echo $row['id']; ?></div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Customer:</div>
                                <div><?php echo htmlspecialchars($row['full_name']); ?></div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Date:</div>
                                <div><?php echo date('M j, Y', strtotime($row['pickup_date'])); ?></div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Phone:</div>
                                <div><?php echo htmlspecialchars($row['phone']); ?></div>
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div class="price">$<?php echo number_format($row['total_price'], 2); ?></div>
                            <div class="accordion-icon">▼</div>
                        </div>
                    </div>
                    
                    <div class="accordion-content" id="content-<?php echo $index; ?>">
                        <div class="accordion-body">
                            <div class="customer-details">
                                <div class="detail-item">
                                    <div class="detail-label">Full Name</div>
                                    <div class="detail-value"><?php echo htmlspecialchars($row['full_name']); ?></div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Email</div>
                                    <div class="detail-value"><?php echo htmlspecialchars($row['email']); ?></div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Phone</div>
                                    <div class="detail-value"><?php echo htmlspecialchars($row['phone']); ?></div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Address</div>
                                    <div class="detail-value"><?php echo htmlspecialchars($row['address']); ?></div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Pickup Date</div>
                                    <div class="detail-value"><?php echo date('F j, Y', strtotime($row['pickup_date'])); ?></div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Pickup Time</div>
                                    <div class="detail-value"><?php echo date('g:i A', strtotime($row['pickup_time'])); ?></div>
                                </div>
                            </div>

                            <?php
                            $hasServices = false;
                            foreach ($serviceColumns as $column => $label) {
                                if (!empty($row[$column])) {
                                    $hasServices = true;
                                    break;
                                }
                            }
                            ?>

                            <?php if ($hasServices): ?>
                                <div class="services-section">
                                    <div class="services-title">Services Ordered</div>
                                    
                                    <?php foreach ($serviceColumns as $column => $label): ?>
                                        <?php if (!empty($row[$column])): ?>
                                            <?php
                                            $serviceData = json_decode($row[$column], true);
                                            if ($serviceData && is_array($serviceData)):
                                            ?>
                                                <div class="service-type">
                                                    <h4><?php echo $label; ?></h4>
                                                    <div class="service-items">
                                                        <?php foreach ($serviceData as $item => $quantity): ?>
                                                            <?php if ($quantity > 0): ?>
                                                                <div class="service-item">
                                                                    <span><?php echo htmlspecialchars($item); ?></span>
                                                                    <span class="item-quantity"><?php echo $quantity; ?></span>
                                                                </div>
                                                            <?php endif; ?>
                                                        <?php endforeach; ?>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php $index++; ?>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="no-results">
                <?php echo !empty($search) ? 'No bookings found matching your search.' : 'No bookings found.'; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function toggleAccordion(index) {
            const header = document.querySelectorAll('.accordion-header')[index];
            const content = document.getElementById('content-' + index);
            
            header.classList.toggle('active');
            content.classList.toggle('active');
            
            // Close other accordions
            document.querySelectorAll('.accordion-header').forEach((otherHeader, otherIndex) => {
                if (otherIndex !== index) {
                    otherHeader.classList.remove('active');
                    document.getElementById('content-' + otherIndex).classList.remove('active');
                }
            });
        }
    </script>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>