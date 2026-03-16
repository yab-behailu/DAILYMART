	<?php
require_once("includes/db_connection.php");
require_once("includes/session.php");
require_once("includes/functions.php");
require_once("includes/validation_functions.php");
require_once("curl_helper.php");
require_once("countries.php");

if (isset($_POST['submit'])) {
    // Process the form
    $prefix = $_POST["prefix"];
    $check = check_account(str_replace(" ", "", $prefix . $_POST["mobile"]));
    if ($check) {
        $required_fields = array("mobile");

        if (isset($_POST["mobile"])) {
            // Attempt Login

            $mobile = trim(str_replace(" ", "", $prefix . $_POST["mobile"]));
            $message = rand(1000, 9999);
			$message1 = "Dear Customer ".$message." is your PIN number to reset password for your Daily Mini Mart online shopping app";
            $query = "UPDATE [dbo].[customer] SET ";
            $query .= "[message] = '{$message}' ";
            $query .= "WHERE [mobile_number] = '{$mobile}'; ";

            $result = sqlsrv_query($connection, $query);

            if ($result) {
              //  $action = "GET";
              //  $url = "http://172.16.32.42/sms/main/send_sms_code";
              //  $parameters = array("phone_number" => "$mobile", "message" => "$message1", "type" => "general");
              //  $result = CurlHelper::perform_http_request($action, $url, $parameters);
                //echo print_r($result);

               // redirect_to("otp-confirm_forget.php?mobile=" . $mobile . "&message=" . $message . "&from=forget");
            } else {
                $_SESSION["art_error"] = "Please try again.";
            }

        } else {
            //Failure
            $_SESSION["art_error"] = "Please Fill All Fields.";
        }
    } else {
        $_SESSION["art_error"] = 'This Mobile Number is not regsitered so please sign up first.';
        redirect_to('register.php');
    }
}
?>
	<!DOCTYPE html>
	<html lang="en">

	<head>
	    <meta charset="utf-8">
	    <meta name="viewport"
	        content="width=device-width, initial-scale=1, maximum-scale=1, viewport-fit=cover, shrink-to-fit=no">
	    <meta name="description" content="Daily Mart">
	    <meta http-equiv="X-UA-Compatible" content="IE=edge">
	    <meta name="theme-color" content="#100DD1">
	    <meta name="apple-mobile-web-app-capable" content="yes">
	    <meta name="apple-mobile-web-app-status-bar-style" content="black">
	    <!-- The above tags *must* come first in the head, any other head content must come *after* these tags-->
	    <!-- Title-->
	    <title>Daily Mart</title>

	    <!-- Stylesheet-->
	    <link rel="stylesheet" href="style.css">
	    <!-- Web App Manifest-->
	    <link rel="manifest" href="manifest.json">
	</head>

	<body>
	    <!-- Preloader-->
	    <div class="preloader" id="preloader">
	        <div class="spinner-grow text-secondary" role="status">
	            <div class="sr-only">Loading...</div>
	        </div>
	    </div>
	    <!-- Login Wrapper Area-->
	    <div class="login-wrapper d-flex align-items-center justify-content-center text-center">
	        <div class="container">
	            <div class="row justify-content-center">
	                <div class="col-12 col-sm-9 col-md-7 col-lg-6 col-xl-5">
	                    <img class="big-logo" src="account/images/logo.png" alt="">
	                    <!-- Register Form-->
	                    <div class="register-form mt-5 px-4">
	                        <p id="at_m" class="bg-warning p-3 d-none"><?php echo art_message(); ?></p>
	                        <div id="info-v" style="display:none;" class='d-none p-3 bg-light'
	                            style='border-left: 1px solid orange; border-top: 1px solid #EEE; border-bottom: 1px solid #EEE; border-right: 1px solid #EEE;'>
	                            <i class="fa fa-info-circle" style="color: orange;" aria-hidden="true"></i>
	                            <div style="font-size: 10px;" class="mt-4 mb-2">
	                                Please note that, you can request password reset code for verified phone number only.
	                                When registering in our Daily Mini Mart online Shopping each user is asked to validate
	                                the number of their mobile phone they specified during registration. The number is
	                                validated by means of an SMS sent to the phone number specified during registration.
	                                <br><br>Thus to validate your phone number please click the below button.
	                            </div>
	                            <!-- <a href="otp-confirm.php?mobile=<?php echo $mobile ?>&message=<?php echo $message ?>" class="px-0 btn btn-block btn-warning mt-1" style="background: green !important; border: 0px;">Validate Phone Number</a> -->
	                            <div style="font-size: 10px;" class="mt-4 mb-2">
	                                By validate your phone number you will a member of Daily Mini Mart Club that gives you
	                                points each time you shop from us, which can be converted to cash vouchers for future
	                                shopping as a reward!
	                            </div>
	                            <!-- <a class="px-0 btn btn-block btn-warning mt-1" style="background: orange !important; border: 0px;">Skip Validation</a> -->
	                        </div>
                            
	                        <form action="#" method="post">
	                            <div class="form-group text-left mb-4"><span><?php echo $lang['mobileNumber']; ?></span>
	                                <div class="otp-form mt-3 ">
	                                    <div class="mb-6 d-flex">
	                                        <select class="form-select" id="country-select" name="prefix"
	                                            aria-label="Default select example" style="height:40px !important;">
	                                            <!-- <option value="">+251</option> -->
	                                            <?php 
                                            $defaultCountry = "ET"; $id = ""; $name = ""; $classes = "";
                                            foreach($countryArray as $code => $country) {
                                                $countryName = ucwords(strtolower($country["name"])); // Making it look good
                                                echo "<option value='+".$country["code"]."' ".(($code==strtoupper($defaultCountry))?"selected id='default'":"")." data-descr='".$countryName."'></option>";
                                            }
                                        ?>
	                                        </select>
	                                        <input class="form-control pl-0" name="mobile" id="mobile" type="text" required
	                                            placeholder="9 1100 0000">
	                                    </div>
	                                </div>
	                            </div>
	                            <!-- <input name="submit" class="btn btn-warning w-100" type="submit"
	                                value="<?php echo $lang['resetPassword']; ?>"
	                                style="background-color: #a6ce39;border-color: #a6ce39;"> -->
	                            <input type="hidden" name="flag" id="flag" value="0">
                                <a name="submit" id="sub-btn" class="btn btn-warning w-100" style="background-color: #a6ce39;border-color: #a6ce39;" onclick="pwreset();"><?php echo $lang['resetPassword']; ?></a>
	                        </form>

	                    </div>
	                    <div class="login-meta-data">
	                        <p class="mt-3 mb-0"><a class="ml-1" href="login.php">Sign In</a></p>
	                    </div>
	                </div>
	            </div>
	        </div>
	    </div>
	    <!-- All JavaScript Files-->
	    <script src="js/jquery.js"></script>
	    <script src="js/bootstrap.bundle.min.js"></script>
	    <script src="js/jquery.min.js"></script>
	    <script src="js/waypoints.min.js"></script>
	    <script src="js/jquery.easing.min.js"></script>
	    <script src="js/owl.carousel.min.js"></script>
	    <script src="js/jquery.counterup.min.js"></script>
	    <script src="js/jquery.countdown.min.js"></script>
	    <script src="js/default/jquery.passwordstrength.js"></script>
	    <script src="js/wow.min.js"></script>
	    <script src="js/jarallax.min.js"></script>
	    <script src="js/jarallax-video.min.js"></script>
	    <script src="js/default/dark-mode-switch.js"></script>
	    <script src="js/default/active.js"></script>
	    <script src="js/pwa.js"></script>
	    <script>
	    document.getElementById('mobile').addEventListener('input', function(e) {
	        var x = e.target.value.replace(/\D/g, '').match(/(\d{0,2})(\d{0,4})(\d{0,4})/);
	        e.target.value = !x[2] ? x[1] : '' + x[1] + ' ' + x[2] + (x[3] ? ' ' + x[3] : '');
	    });

	    function pwreset() {
			
	        var prefix = $('#country-select').val();
	        var mobile = $('#mobile').val();
	        if (mobile.length == 0) {
	            $('#at_m').html("Please input mobile number.");
	            $('#at_m').attr("class", "d-block p-3 bg-warning text-dark");
	            return;
	        }
	        var flag = $('#flag').val();
	        // console.log(prefix);
	        // console.log(mobile);
	        // console.log(flag);
	        if (flag != 1) {
	            $.ajax({
	                url: "pwreset.php",
	                data: {
	                    prefix: prefix,
	                    mobile: mobile,
	                    flag: flag,
	                },
	                method: "POST",
	                success: function(rt) {
	                    var result = JSON.parse(rt);
	                    // console.log(rt);
	                    if (result.found == 2) {
	                        // NOT VALIDATED PHONE
	                        // console.log('not v');
	                        $('#info-v').attr("class", "d-block p-3 bg-light");
	                        $('#sub-btn').html("Validate and Reset Password");
	                        $('#flag').attr('value', '1');
                        } else if (result.found == 4) {
	                        window.location = "register.php";
	                    } else {
	                        // VALIDATED PHONE
	                        // console.log('validated');
	                        window.location = "pwresetcheck.php?mobile=" + mobile + "&prefix=" + prefix +
	                            "&flag='0'";
	                    }
	                }
	            });
	        } else {
	            window.location = "pwresetcheck.php?mobile=" + mobile + "&prefix=" + prefix + "&flag='1'";
	        }
	    }

	    function focus() {
	        console.log('focus');
	        [].forEach.call(this.options, function(o) {
	            o.textContent = o.getAttribute('value') + ' - ' + o.getAttribute('data-descr') + '';
	        });
	    }

	    function blur() {
	        console.log('blur');
	        [].forEach.call(this.options, function(o) {
	            console.log(o);
	            o.textContent = o.getAttribute('value');
	        });
	    }

	    [].forEach.call(document.querySelectorAll('#country-select'), function(s) {
	        s.addEventListener('focus', focus);
	        s.addEventListener('click', focus);
	        s.addEventListener('blur', blur);
	        s.addEventListener('change', blur);
	        s.addEventListener('focusout', blur);
	        s.addEventListener('hashchange', blur);
	        blur.call(s);
	    });
	    </script>
		
	</body>

	</html>