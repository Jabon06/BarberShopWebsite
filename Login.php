<?php
session_start();
if(isset($_POST['Firstname']) && isset($_POST['Password']) && isset($_POST['Lastname'])){
	$First_name = $_POST['Firstname'];
	$Last_name = $_POST['Lastname'];
	$Password = $_POST['Password'];
	$hashedPassword = password_hash($Password, PASSWORD_DEFAULT);
	if ($First_name === '' || $Password === '' || $Last_name === '') {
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
$PageTitle = 'Login';
include('loginheader.php');
?>
	<body>
		<header class="header">
		<h1>Login</h1>
		</header>
		<main class = "Sign-in">
		<div class = "center">
		<form id = "login" method = "post">
		<label>First Name</label><br>
		<input type="text" id="firstname" name="Firstname" class = "textfield"><br>
		<br>
		<label>Last Name</label><br>
		<input type="text" id="lastname" name="Lastname" class = "textfield"><br>
		<br>
		<label>Password</label><br>
		<input type="password" id="password" name="Password" class="textfield"><br>
		<br>
		<input type="submit" value="Login" class="button"><br><br>
		<a href="Register.php">Don't have an account? Register here.</a><br><br>
		<a href="Barbershop.php" class = nav_links style="text-decoration: underline; color: blue;">Continue as a guest.</a>
		</form>
		</div>
	</main>
	</body>
<?php
include ('footer.php');
?>
</html>