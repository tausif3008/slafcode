<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<link rel="stylesheet" type="text/css" href="Style.css">
	 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js"  crossorigin="anonymous"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"  crossorigin="anonymous"></script>
	<script src="http://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
	<script src="https://use.fontawesome.com/13a464eedc.js"></script>
</head>
<?php
// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Retrieve the values submitted in the form
    $username = $_POST["username"];
    $password = $_POST["password"];

    // Validate the credentials
    if ($username === "admin" && $password === "admin123") {

        ?>
        <script>
            window.location.href = "https://hotel-sa.co/salafiya/home.php";
        </script>

        <?php   
        exit();
    } else {
        // Display an error message
        echo "Invalid username or password.";
    }
}
?>
<body>
	<section class="login-block">
                    <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-5 login-sec">
                            <h2 class="text-center">Salafiya Education & Welfare Trust, Admin Login</h2>
                            <form  class="login-form modern-form" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                                <fieldset class='float-label-field'>
								  <!-- <label for="txtEmail" >Username</label> -->
								  <!-- <input id="txtEmail" type='text'> -->
                  <input type="text" id="username" name="username" placeholder="Enter username" required>
								</fieldset>

								<fieldset class='float-label-field'>
								  <!-- <label for="txtPassword">Password</label> -->
								  <!-- <input id="txtPassword" type='password'> -->
                  <input type="password" id="password" name="password" placeholder="Enter password" required>
								</fieldset>
                
                
                                <div class="form-check">
								
                                </div>
                                <button type="submit" class="btn btn-login float-right" onclick="login()">Login</button>
								
                            </form>
                        </div>
                        <div class="col-md-7 banner-sec">
                            
                        </div>
                     </div>
                    </div>
                </section>
</body>
<script>
$('head').append('<link href="//fonts.googleapis.com/css?family=Open+Sans:300,400,600" rel="stylesheet" type="text/css">');

$('input').focus(function(event) {
  $(this).closest('.float-label-field').addClass('float').addClass('focus');
})

$('input').blur(function() {
  $(this).closest('.float-label-field').removeClass('focus');
  if (!$(this).val()) {
    $(this).closest('.float-label-field').removeClass('float');
  }
});
</script>
</html>