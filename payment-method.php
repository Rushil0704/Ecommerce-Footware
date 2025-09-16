<?php
session_start();
error_reporting(0);
include('includes/config.php');

if (strlen($_SESSION['login']) == 0) {
    header('location:login.php');
    exit();
}

$userId = $_SESSION['user_id'];
$userEmail = $_SESSION['login'];

// Fetch only product total (not including shipping)
$result = mysqli_query($con, "SELECT SUM(products.productPrice * orders.quantity) AS total 
    FROM orders 
    JOIN products ON products.id = orders.productId 
    WHERE orders.userId='$userId' AND orders.paymentMethod IS NULL");

$row = mysqli_fetch_assoc($result);
$totalAmount = $row['total'] ?? 0;
$amountInPaise = $totalAmount * 100; // Razorpay uses paise

$shippingCharge = 50; // This is ignored in Razorpay, but maybe used for COD or DB

if (isset($_POST['submit']) && $_POST['paymethod'] == 'COD') {
    // You can optionally include shipping here
    mysqli_query($con, "UPDATE orders SET paymentMethod='COD' WHERE userId='$userId' AND paymentMethod IS NULL");
    unset($_SESSION['cart']);
    header('location:order-history.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Image shoes | Payment Method</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/main.css">

<!-- Customizable CSS -->
	<link rel="stylesheet" href="assets/css/green.css">
	<link rel="stylesheet" href="assets/css/owl.carousel.css">
	<link rel="stylesheet" href="assets/css/owl.transitions.css">
	<!--<link rel="stylesheet" href="assets/css/owl.theme.css">-->
	<link href="assets/css/lightbox.css" rel="stylesheet">
	<link rel="stylesheet" href="assets/css/animate.min.css">
	<!-- <link rel="stylesheet" href="assets/css/rateit.css"> -->
	<link rel="stylesheet" href="assets/css/bootstrap-select.min.css">

	<!-- Demo Purpose Only. Should be removed in production -->
	<link rel="stylesheet" href="assets/css/config.css">

	<link href="assets/css/green.css" rel="alternate stylesheet" title="Green color">
	<link href="assets/css/blue.css" rel="alternate stylesheet" title="Blue color">
	<link href="assets/css/red.css" rel="alternate stylesheet" title="Red color">
	<link href="assets/css/orange.css" rel="alternate stylesheet" title="Orange color">
	<link href="assets/css/dark-green.css" rel="alternate stylesheet" title="Darkgreen color">
    <link rel="stylesheet" href="assets/css/main.css">
	<link rel="stylesheet" href="assets/css/font-awesome.min.css">
	<link href='http://fonts.googleapis.com/css?family=Roboto:300,400,500,700' rel='stylesheet' type='text/css'>
	<!-- <link rel="shortcut icon" href="assets/images/favicon.ico"> -->
	<link rel="icon" href="./admin/assets/images/img.jpg">
	<link rel="stylesheet" href="assets/css/gharni.css">


    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>

<body>
    <header>
    <?php include('includes/top-header.php'); ?>
		<!-- ============================================== TOP MENU : END ============================================== -->
		<?php include('includes/main-header.php'); ?>
		<!-- ============================================== NAVBAR ============================================== -->
		<?php include('includes/menu-bar.php'); ?>
    </header>

    <div class="container mt-5">
        <h2>Choose Payment Method</h2>
        <form name="payment" method="post">
            <input type="radio" name="paymethod" value="COD" checked> Cash On Delivery<br><br>
            <input type="radio" name="paymethod" value="Razorpay" id="razorpay-radio"> Razorpay<br><br>

            <button type="submit" name="submit" class="btn btn-primary" id="cod-button">Submit</button>
            <button type="button" class="btn btn-success" id="rzp-button" style="display:none;">Pay with Razorpay</button>
        </form>
    </div>

    <script>
        const razorpayRadio = document.getElementById('razorpay-radio');
        const rzpButton = document.getElementById('rzp-button');
        const codButton = document.getElementById('cod-button');

        razorpayRadio.addEventListener('change', () => {
            rzpButton.style.display = 'inline-block';
            codButton.style.display = 'none';
        });

        document.querySelector("input[value='COD']").addEventListener('change', () => {
            rzpButton.style.display = 'none';
            codButton.style.display = 'inline-block';
        });

        rzpButton.onclick = function(e) {
            var options = {
                "key": "rzp_test_I3hrYZLksBDq0u", // Replace with your Razorpay Key ID
                "amount": "<?php echo $amountInPaise; ?>", // in paise
                "currency": "INR",
                "name": "Image Shoes",
                "description": "Order Payment",
                "handler": function(response) {
                    fetch('verify-payment.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            payment_id: response.razorpay_payment_id
                        })
                    }).then(res => res.json())
                      .then(data => {
                          if (data.success) {
                              window.location.href = 'order-history.php';
                          } else {
                              alert("Payment verification failed.");
                          }
                      });
                },
                "prefill": {
                    "email": "<?php echo $userEmail; ?>"
                },
                "theme": {
                    "color": "#528FF0"
                }
            };
            var rzp1 = new Razorpay(options);
            rzp1.open();
            e.preventDefault();
        }
    </script>

    <?php include('includes/footer.php'); ?>
    <script src="assets/js/bootstrap.min.js"></script>
</body>

</html>
