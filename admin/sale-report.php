<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "shopping";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch categories for dropdown
$sql_categories = "SELECT * FROM category";
$result_categories = $conn->query($sql_categories);

// Fetch brands for dropdown
$sql_brands = "SELECT * FROM brand";
$result_brands = $conn->query($sql_brands);

// Fetch subcategories for dropdown
$sql_subcategories = "SELECT * FROM subcategory";
$result_subcategories = $conn->query($sql_subcategories);

// Fetch sales data
$date_start = isset($_GET['date_start']) ? $_GET['date_start'] : date("Y-m-d", strtotime(date("Y-m-d") . " -7 days"));
$date_end = isset($_GET['date_end']) ? $_GET['date_end'] : date("Y-m-d");
$category = isset($_GET['category']) ? $_GET['category'] : "";
$brand = isset($_GET['brand']) ? $_GET['brand'] : "";
$subcat = isset($_GET['subcategory']) ? $_GET['subcategory'] : "";
$sql = "SELECT o.id, p.productName, p.productCompany, o.quantity, p.productPrice, o.orderDate, o.paymentMethod,
               (o.quantity * p.productPrice) AS total
        FROM orders o
        INNER JOIN products p ON o.productId = p.id
        WHERE date(o.orderDate) BETWEEN '{$date_start}' AND '{$date_end}'";

if ($category !== "") {
    $sql .= " AND p.category = '{$category}'";
}
if ($brand !== "") {
    $sql .= " AND p.brand = '{$brand}'";
}
if ($subcat !== "") {
    $sql .= " AND p.subCategory = '{$subcat}'";
}

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Report</title>
    <style>
        /* Styles go here */
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 900px;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        form {
            margin-bottom: 20px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between; /* Add space between form elements */
        }

        .form-group {
            width: calc(50% - 10px); /* Set width for each form group */
            margin-bottom: 20px; /* Add space between form groups */
        }

        label {
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
        }

        input[type="date"],
        input[type="number"],
        select {
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ced4da;
            width: 100%; /* Make inputs fill the entire width */
        }

        button[type="submit"],
        button#printBTN {
            padding: 10px 20px;
            border: none;
            background-color: #007bff;
            color: #fff;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        button[type="submit"]:hover,
        button#printBTN:hover {
            background-color: #0056b3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ced4da;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        tr:hover {
            background-color: #e9ecef;
        }

        header {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            position: sticky;
            top: 0;
            background-color: #fff;
            z-index: 999;
            padding: 10px 0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        h1 {
            margin: 10px 0;
            font-size: 24px;
            color: #333;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        img {
            height: 40px; /* Adjust the height as needed */
            z-index: 2;
        }

        #printBTN {
            padding: 10px 20px;
            border: none;
            background-color: #28a745;
            color: #fff;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s ease;
            margin-top: 10px;
        }

        #printBTN:hover {
            background-color: #218838;
        }

        @media print {
            /* Add print styles here */
            header, img, h1 {
                display: block !important;
            }

            #printBTN {
                display: none;
            }
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<header>
    <!-- You can replace 'logo.png' with the path to your logo image -->
    <img src="productimages/logo.png" alt="Image Shoes Logo">
    <h1>Image Shoes Sales Report</h1>
</header>
<div class="container">
    <form action="" method="GET">
        <div class="form-group">
            <label for="date_start">Start Date:</label>
            <input type="date" id="date_start" name="date_start" value="<?php echo $date_start; ?>">
        </div>
        <div class="form-group">
            <label for="date_end">End Date:</label>
            <input type="date" id="date_end" name="date_end" value="<?php echo $date_end; ?>">
        </div>
        <div class="form-group">
            <label for="category">Category:</label>
            <select name="category" id="category">
                <option value="">All Categories</option>
                <?php while ($row = $result_categories->fetch_assoc()): ?>
                    <option value="<?php echo $row['id']; ?>" <?php echo $category == $row['id'] ? 'selected' : ''; ?>><?php echo $row['categoryName']; ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="brand">Brand:</label>
            <select name="brand" id="brand">
                <option value="">All Brands</option>
                <?php while ($row = $result_brands->fetch_assoc()): ?>
                    <option value="<?php echo $row['brand_id']; ?>" <?php echo $brand == $row['brand_id'] ? 'selected' : ''; ?>><?php echo $row['brand_title']; ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="subcategory">Subcategory:</label>
            <select name="subcategory" id="subcategory">
                <option value="">All Subcategories</option>
                <?php while ($row = $result_subcategories->fetch_assoc()): ?>
                    <option value="<?php echo $row['id']; ?>" <?php echo $subcat == $row['id'] ? 'selected' : ''; ?>><?php echo $row['subcategory']; ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <button type="submit">Filter</button>
            <button id="printBTN">Print Report</button>
        </div>
    </form>
    <table>
        <tr>
            <th>Order ID</th>
            <th>Product Name</th>
            <th>Product Company</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Total</th>
            <th>Order Date</th>
            <th>Payment Method</th>
        </tr>
        <?php
        if ($result) {
            while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['productName']; ?></td>
                    <td><?php echo $row['productCompany']; ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td><?php echo $row['productPrice']; ?></td>
                    <td><?php echo $row['total']; ?></td>
                    <td><?php echo $row['orderDate']; ?></td>
                    <td><?php echo $row['paymentMethod']; ?></td>
                </tr>
            <?php endwhile;
        } else {
            echo "<tr><td colspan='8'>No data found</td></tr>";
        }
        ?>
    </table>
</div>

<script>
    $(function(){
        $('#printBTN').click(function(){
            window.print();
        });
    });
</script>
</body>
</html>
