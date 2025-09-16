<?php
session_start();
error_reporting(0);
include('includes/config.php');

if (strlen($_SESSION['login']) == 0) {
	header('location:login.php');
} else {
	if (isset($_POST['update'])) {
		$name = $_POST['name'];
		$contactno = $_POST['contactno'];
		$query = mysqli_query($con, "UPDATE users SET name='$name', contactno='$contactno' WHERE id='" . $_SESSION['user_id'] . "'");
		if ($query) {
			echo "<script>alert('Your info has been updated');</script>";
		}
	}

	date_default_timezone_set('Asia/Kolkata'); // Change according timezone
	$currentTime = date('d-m-Y h:i:s A', time());

	if (isset($_POST['submit'])) {
    // Raw password before encryption
    $plain_newpass = $_POST['newpass'];

    // Check if password meets the strength requirements
    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{7,12}$/', $plain_newpass)) {
        echo "<script>alert('Password must be at least 8 characters long and include uppercase, lowercase, number, and special character.');</script>";
    } else {
        $current_password = md5($_POST['cpass']);
        $new_password = md5($_POST['newpass']);
        $confirm_password = md5($_POST['cnfpass']);

        // Check if current password matches
        $sql = mysqli_query($con, "SELECT password FROM users WHERE password='$current_password' AND id='" . $_SESSION['user_id'] . "'");
        $num = mysqli_num_rows($sql);

        if ($num > 0) {
            // Update password
            $query = mysqli_query($con, "UPDATE users SET password='$new_password', updationDate='$currentTime' WHERE id='" . $_SESSION['user_id'] . "'");
            if ($query) {
                echo "<script>alert('Password Changed Successfully!');</script>";
            } else {
                echo "<script>alert('Failed to update password. Please try again.');</script>";
            }
        } else {
            echo "<script>alert('Current Password does not match!');</script>";
        }
    }
}
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<!-- Meta -->
	<meta charset="utf-8">
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
	<meta name="description" content="">
	<meta name="author" content="">
	<meta name="keywords" content="MediaCenter, Template, eCommerce">
	<meta name="robots" content="all">

	<title>My Account</title>

	<!-- Bootstrap Core CSS -->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">

	<!-- Customizable CSS -->
	<link rel="stylesheet" href="assets/css/main.css">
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
	<link rel="stylesheet" href="assets/css/font-awesome.min.css">
	<link rel="stylesheet" href="assets/css/gharni.css">
	<link href='http://fonts.googleapis.com/css?family=Roboto:300,400,500,700' rel='stylesheet' type='text/css'>
	<!-- <link rel="shortcut icon" href="assets/images/favicon.ico"> -->
	<link rel="icon" href="./admin/assets/images/img.jpg">
	<script type="text/javascript">
	function valid() {
		let current = document.chngpwd.cpass.value;
		let newpass = document.chngpwd.newpass.value;
		let confirmpass = document.chngpwd.cnfpass.value;

		let passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{7,12}$/;

		if (current === "") {
			alert("Current Password field is empty!");
			document.chngpwd.cpass.focus();
			return false;
		}
		if (newpass === "") {
			alert("New Password field is empty!");
			document.chngpwd.newpass.focus();
			return false;
		}
		if (confirmpass === "") {
			alert("Confirm Password field is empty!");
			document.chngpwd.cnfpass.focus();
			return false;
		}
		if (newpass !== confirmpass) {
			alert("New Password and Confirm Password do not match!");
			document.chngpwd.cnfpass.focus();
			return false;
		}
		if (!passwordRegex.test(newpass)) {
			alert("Password must be at least 8 characters long and include uppercase, lowercase, number, and special character.");
			document.chngpwd.newpass.focus();
			return false;
		}
		return true;
	}
</script>
	</script>

</head>

<body class="cnt-home">
	<header class="header-style-1">

		<!-- ============================================== TOP MENU ============================================== -->
		<?php include('includes/top-header.php'); ?>
		<!-- ============================================== TOP MENU : END ============================================== -->
		<?php include('includes/main-header.php'); ?>
		<!-- ============================================== NAVBAR ============================================== -->
		<?php include('includes/menu-bar.php'); ?>
		<!-- ============================================== NAVBAR : END ============================================== -->

	</header>
	<!-- ============================================== HEADER : END ============================================== -->
	<div class="breadcrumb">
		<div class="container">
			<div class="breadcrumb-inner">
				<ul class="list-inline list-unstyled">
					<li><a href="index.php">Home</a></li>
					<li class='active'>Checkout</li>
				</ul>
			</div><!-- /.breadcrumb-inner -->
		</div><!-- /.container -->
	</div><!-- /.breadcrumb -->

	<div class="body-content outer-top-bd">
		<div class="container">
			<div class="checkout-box inner-bottom-sm">
				<div class="row">
					<div class="col-md-8">
						<div class="panel-group checkout-steps" id="accordion">
							<!-- checkout-step-01  -->
							<div class="panel panel-default checkout-step-01">

								<!-- panel-heading -->
								<div class="panel-heading">
									<h4 class="unicase-checkout-title">
										<a data-toggle="collapse" class="" data-parent="#accordion" href="#collapseOne">
											<span>1</span>My Profile
										</a>
									</h4>
								</div>
								<!-- panel-heading -->

								<div id="collapseOne" class="panel-collapse collapse in">

									<!-- panel-body  -->
									<div class="panel-body">
										<div class="row">
											<h4>Personal info</h4>
											<div class="col-md-12 col-sm-12 already-registered-login">

												<?php
												$query = mysqli_query($con, "select * from users where id='" . $_SESSION['user_id'] . "'");
												while ($row = mysqli_fetch_array($query)) {
												?>

													<form class="register-form" role="form" method="post">
														<div class="form-group">
															<label class="info-title" for="name">Name<span>*</span></label>
															<input type="text" class="form-control unicase-form-control text-input" value="<?php echo $row['name']; ?>" id="name" name="name" required="required">
														</div>



														<div class="form-group">
															<label class="info-title" for="exampleInputEmail1">Email Address <span>*</span></label>
															<input type="email" class="form-control unicase-form-control text-input" id="exampleInputEmail1" value="<?php echo $row['email']; ?>" readonly>
														</div>
														<div class="form-group">
															<label class="info-title" for="Contact No.">Contact No. <span>*</span></label>
															<input type="text" class="form-control unicase-form-control text-input" id="contactno" name="contactno" required="required" value="<?php echo $row['contactno']; ?>" maxlength="10">
														</div>
														<button type="submit" name="update" class="btn-upper btn btn-primary checkout-page-button">Update</button>
													</form>
												<?php } ?>
											</div>
											<!-- already-registered-login -->

										</div>
									</div>
									<!-- panel-body  -->

								</div><!-- row -->
							</div>
							<!-- checkout-step-01  -->
							<!-- checkout-step-02  -->
							<div class="panel panel-default checkout-step-02">
								<div class="panel-heading">
									<h4 class="unicase-checkout-title">
										<a data-toggle="collapse" class="collapsed" data-parent="#accordion" href="#collapseTwo">
											<span>2</span>Change Password
										</a>
									</h4>
								</div>
								<div id="collapseTwo" class="panel-collapse collapse">
									<div class="panel-body">

										<form class="register-form" role="form" method="post" name="chngpwd" onSubmit="return valid();">
											<div class="form-group">
												<label class="info-title" for="Current Password">Current Password<span>*</span></label>
												<input type="password" class="form-control unicase-form-control text-input" id="cpass" name="cpass" minlength='7' maxlength='12' required="required">
											</div>



											<div class="form-group">
												<label class="info-title" for="New Password">New Password <span>*</span></label>
												<input type="password" class="form-control unicase-form-control text-input" id="newpass" name="newpass" minlength='7' maxlength='12'>
											</div>
											<div class="form-group">
												<label class="info-title" for="Confirm Password">Confirm Password <span>*</span></label>
												<input type="password" class="form-control unicase-form-control text-input" id="cnfpass" name="cnfpass" minlength='7' maxlength='12' required="required">
											</div>
											<button type="submit" name="submit" class="btn-upper btn btn-primary checkout-page-button">Change </button>
										</form>




									</div>
								</div>
							</div>
							<!-- checkout-step-02  -->

						</div><!-- /.checkout-steps -->
					</div>
					<?php include('includes/myaccount-sidebar.php'); ?>
				</div><!-- /.row -->
			</div><!-- /.checkout-box -->
			<?php include('includes/brands-slider.php'); ?>

		</div>
	</div>
	<?php include('includes/footer.php'); ?>
	<script src="assets/js/jquery-1.11.1.min.js"></script>

	<script src="assets/js/bootstrap.min.js"></script>

	<script src="assets/js/bootstrap-hover-dropdown.min.js"></script>
	<script src="assets/js/owl.carousel.min.js"></script>

	<script src="assets/js/echo.min.js"></script>
	<script src="assets/js/jquery.easing-1.3.min.js"></script>
	<script src="assets/js/bootstrap-slider.min.js"></script>
	<script src="assets/js/jquery.rateit.min.js"></script>
	<script type="text/javascript" src="assets/js/lightbox.min.js"></script>
	<script src="assets/js/bootstrap-select.min.js"></script>
	<script src="assets/js/wow.min.js"></script>
	<script src="assets/js/scripts.js"></script>

	<!-- For demo purposes – can be removed on production -->

	<script src="switchstylesheet/switchstylesheet.js"></script>

	<script>
		$(document).ready(function() {
			$(".changecolor").switchstylesheet({
				seperator: "color"
			});
			$('.show-theme-options').click(function() {
				$(this).parent().toggleClass('open');
				return false;
			});
		});

		$(window).bind("load", function() {
			$('.show-theme-options').delay(2000).trigger('click');
		});
	</script>
</body>

</html>
<?php  ?>