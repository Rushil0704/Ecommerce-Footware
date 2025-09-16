<?php
session_start();
include('include/config.php');
if(strlen($_SESSION['alogin'])==0)
{	
    header('location:index.php');
}
else{
    date_default_timezone_set('Asia/Kolkata');
    $currentTime = date('d-m-Y h:i:s A', time());

    if(isset($_POST['submit']))
    {
        $sql = mysqli_query($con, "SELECT password FROM admin WHERE password='".md5($_POST['password'])."' && username='".$_SESSION['alogin']."'");
        $num = mysqli_fetch_array($sql);
        if($num > 0)
        {
            $con = mysqli_query($con, "UPDATE admin SET password='".md5($_POST['newpassword'])."', updationDate='$currentTime' WHERE username='".$_SESSION['alogin']."'");
            $_SESSION['msg'] = "Password Changed Successfully !!";
			 header('location:index.php');
			// alert("Password changes successfully");
        }
        else
        {
            $_SESSION['msg'] = "Old Password does not match !!";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Admin | Change Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="bootstrap/css/bootstrap-responsive.min.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">
    <link href="images/icons/css/font-awesome.css" rel="stylesheet">
    <link href='http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600' rel='stylesheet'>

    <script type="text/javascript">
    function valid()
    {
        let currentPwd = document.chngpwd.password.value;
        let newPwd = document.chngpwd.newpassword.value;
        let confirmPwd = document.chngpwd.confirmpassword.value;

        // Regex for all passwords
        let pwdRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{7,12}$/;

        if(currentPwd === "") {
            alert("Current Password field is empty!");
            document.chngpwd.password.focus();
            return false;
        }
        if(currentPwd.length < 7 || currentPwd.length > 12 || !pwdRegex.test(currentPwd)) {
            alert("Current Password must be 7–12 characters and contain:\n- At least 1 uppercase\n- At least 1 lowercase\n- At least 1 number\n- At least 1 special character");
            document.chngpwd.password.focus();
            return false;
        }

        if(newPwd === "") {
            alert("New Password field is empty!");
            document.chngpwd.newpassword.focus();
            return false;
        }
        if(newPwd.length < 7 || newPwd.length > 12 || !pwdRegex.test(newPwd)) {
            alert("New Password must be 7–12 characters and contain:\n- At least 1 uppercase\n- At least 1 lowercase\n- At least 1 number\n- At least 1 special character");
            document.chngpwd.newpassword.focus();
            return false;
        }

        if(confirmPwd === "") {
            alert("Confirm Password field is empty!");
            document.chngpwd.confirmpassword.focus();
            return false;
        }
        if(confirmPwd !== newPwd) {
            alert("New Password and Confirm Password do not match!");
            document.chngpwd.confirmpassword.focus();
            return false;
        }

        return true;
    }
    </script>
</head>
<body>
<?php include('include/header.php');?>

<div class="wrapper">
    <div class="container">
        <div class="row">
            <?php include('include/sidebar.php');?>				
            <div class="span9">
                <div class="content">
                    <div class="module">
                        <div class="module-head">
                            <h3>Admin Change Password</h3>
                        </div>
                        <div class="module-body">
                            <?php if(isset($_POST['submit'])) { ?>
                                <div class="alert alert-success">
                                    <button type="button" class="close" data-dismiss="alert">×</button>
                                    <?php echo htmlentities($_SESSION['msg']); ?><?php echo htmlentities($_SESSION['msg']=""); ?>
                                </div>
                            <?php } ?>
                            <br />

                            <form class="form-horizontal row-fluid" name="chngpwd" method="post" onSubmit="return valid();">

                                <div class="control-group">
                                    <label class="control-label" for="basicinput">Current Password</label>
                                    <div class="controls">
                                        <input type="password" placeholder="Enter your current Password" name="password" class="span8 tip" minlength="7" maxlength="12" required>
                                    </div>
                                </div>

                                <div class="control-group">
                                    <label class="control-label" for="basicinput">New Password</label>
                                    <div class="controls">
                                        <input type="password" placeholder="Enter your new Password" name="newpassword" class="span8 tip" minlength="7" maxlength="12" required>
                                    </div>
                                </div>

                                <div class="control-group">
                                    <label class="control-label" for="basicinput">Confirm Password</label>
                                    <div class="controls">
                                        <input type="password" placeholder="Re-enter your new Password" name="confirmpassword" class="span8 tip" minlength="7" maxlength="12" required>
                                    </div>
                                </div>

                                <div class="control-group">
                                    <div class="controls">
                                        <button type="submit" name="submit" class="btn">Submit</button>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
                </div><!--/.content-->
            </div><!--/.span9-->
        </div>
    </div><!--/.container-->
</div><!--/.wrapper-->

<?php include('include/footer.php');?>

<script src="scripts/jquery-1.9.1.min.js"></script>
<script src="scripts/jquery-ui-1.10.1.custom.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
<script src="scripts/flot/jquery.flot.js"></script>
</body>
</html>
<?php } ?>
