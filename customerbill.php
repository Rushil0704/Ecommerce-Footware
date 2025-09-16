<?php
session_start();
error_reporting(0);

// Check if the user is logged in
if (!isset($_SESSION['login'])) {
    // Redirect to the login page or display an appropriate message
    header("Location: login.php");
    exit();
}

// Include your database configuration and any other necessary files
include('includes/config.php');

try {
    // Establish database connection
    $dsn = "mysql:host=" . DB_SERVER . ";dbname=" . DB_NAME;
    $conn = new PDO($dsn, DB_USER, DB_PASS);
    // Set PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get the user ID from the session
    $user_id = $_SESSION['user_id'];

    // SQL query to retrieve orders for the logged-in user along with payment status and order status
    $sql = "SELECT 
    o.id AS orderID,
    p.productName AS productName,
    b.brand_title AS brand,
    p.productPrice AS price,
    o.quantity AS quantity,
    p.shippingCharge AS shipping_charge,
    ((p.productPrice * o.quantity ) + p.shippingCharge) AS totalPrice,
    o.paymentMethod AS paymentStatus,
    o.orderStatus AS orderStatus
FROM
    orders o
INNER JOIN
    products p ON o.productId = p.id
INNER JOIN
    brand b ON p.brand = b.brand_id
WHERE
    o.userId = :user_id
";

    // Prepare the SQL statement
    $stmt = $conn->prepare($sql);

    // Bind the user ID parameter
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);

    // Execute the query
    $stmt->execute();

    // Fetch the results
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Handle database connection errors
    echo "Error: " . $e->getMessage();
    // You can also log the error for further investigation
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Shoes Orders</title>
    <style>
        /* Table Styles */
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto; /* Center the table */
            text-align: center;
        }
        th, td {
            border: 1px solid #dddddd;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        img {
            display: block;
            margin: 20px auto; /* Center the logo */
            height: 80px;
            width: auto;
        }
        h1 {
            text-align: center;
        }

        /* Print Button Styles */
        .print-button {
            background-color: #4CAF50;
            border: none;
            color: white;
            padding: 8px 12px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            margin: 4px 2px;
            cursor: pointer;
            border-radius: 4px;
            display: block;
            margin: 20px auto; /* Center the button */
        }
        .print-button:hover {
            background-color: #45a049;
        }

        /* Printed Report Styles */
        .printed-report {
            margin: 20px auto; /* Center the printed report */
            width: 80%;
        }
        .order-details {
            display: inline-block;
            border: 1px solid #dddddd;
            padding: 20px;
            margin-right: 20px;
            margin-bottom: 20px;
        }
        .order-details h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        @media print {
            .order-details {
                display: block;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="logo.png" alt="Image Shoes Logo">  
        <h1>Image Shoes Orders</h1>
    </div>

    <?php if (!empty($result)) { ?>
    <div class="printed-report">
        <?php foreach ($result as $row) { ?>
        <div class="order-details" id="order_<?php echo $row['orderID']; ?>">
            <h2>Order ID: <?php echo $row['orderID']; ?></h2>
            <p><strong>Product Name:</strong> <?php echo $row['productName']; ?></p>
            <p><strong>Brand:</strong> <?php echo $row['brand']; ?></p>
            <p><strong>Price:</strong> <?php echo $row['price']; ?></p>
            <p><strong>Quantity:</strong> <?php echo $row['quantity']; ?></p>
              <p><strong>Shipping Charge:</strong> <?php echo $row['shipping_charge']; ?></p>
            <p><strong>Total Price:</strong> <?php echo $row['totalPrice']; ?></p>
            <p><strong>Payment Status:</strong> <?php echo $row['paymentStatus']; ?></p>
            <p><strong>Order Status:</strong> <?php echo $row['orderStatus']; ?></p>
            <button class="print-button" onclick="printOrder('order_<?php echo $row['orderID']; ?>')">Print Order</button>
        </div>
        <?php } ?>
    </div>
    <?php } else {
        echo "<p>No results found.</p>";
    } ?>

    <script>
        function printOrder(orderID) {
            var printContents = document.getElementById(orderID).innerHTML;
            var originalContents = document.body.innerHTML;
            document.body.innerHTML = '<div class="header"><img src="logo.png" alt="Image Shoes Logo"><h1>Image Shoes Orders</h1></div><div class="printed-report">' + printContents + '</div>';
            window.print();
            document.body.innerHTML = originalContents;
        }
    </script>
</body>
</html>

<?php
// Close database connection
$conn = null;
?>
