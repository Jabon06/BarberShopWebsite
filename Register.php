<?php
session_start();
if(isset($_POST['Firstname']) && isset($_POST['Password']) && isset($_POST['Lastname'])){
	$First_name = $_POST['Firstname'];
	$Last_name = $_POST['Lastname'];
	$Password = $_POST['Password'];
	if ($First_name === '' || $Password === '' || $Last_name === '') {
		$hashedPassword = password_hash($Password, PASSWORD_DEFAULT);
        $error = "Both username and password are required.";
		echo "<script>alert('$error');</script>";
    } 
	else
		{
	$_SESSION['Firstname'] = $First_name;
	$_SESSION['Lastname'] = $Last_name;
	$_SESSION['Password'] = $hashedPassword;
	header("Location: Barbershop.php");
	exit;
	}
}
?>

<?php
$PageTitle = 'Register';
include('loginheader.php');
?>
<body>
	<header class="header">
	<h1>Register</h1>
	</header>
	<main class = "Sign-in">
		<div class = "center">
		<form id = "Register" method = "post">
		<label>First Name</label><br>
		<input type="text" id="firstname" name="Firstname" class = "textfield"><br>
		<br>
		<label>Last Name</label><br>
		<input type="text" id="lastname" name="Lastname" class = "textfield"><br>
		<br>
		<label>Create Password</label><br>
		<input type="password" id="password" name="Password" class = "textfield"><br>
		<br>
		<input type="submit" value="Register" class="button"><br><br>
		<a href="Login.php">Have an account? Login Here.</a>
		</form>
		</div>
	</main>
</body>
<?php
include ('footer.php');
?>
</html>