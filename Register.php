<?php
session_start();
include('config.php');

$error = "";

if(isset($_POST['Firstname']) && isset($_POST['Password']) && isset($_POST['Lastname'])){
	$First_name = trim($_POST['Firstname']);
	$Last_name = trim($_POST['Lastname']);
	$Password = $_POST['Password'];
	if ($First_name === '' || $Password === '' || $Last_name === '') {
		
		$error = "First name, last name and password are all required.";
    } 
	else
		{
		$sql = "SELECT user_id FROM users WHERE first_name = ? AND last_name = ?";
		$statement = mysqli_prepare($connection, $sql);
		mysqli_stmt_bind_param($statement, "ss", $First_name, $Last_name);
		mysqli_stmt_execute($statement);
		$result = mysqli_stmt_get_result($statement);
		
		if (mysqli_num_rows($result) > 0) {
			$error = "Account name is taken. Try logging in.";
		}
		else {
			
		// new password hashing and saves new account	
		$hashedPassword = password_hash($Password, PASSWORD_DEFAULT);
		
		$sql = "INSERT INTO users (first_name, last_name, password_hash) VALUES (?, ?, ?)";
		$statement = mysqli_prepare($connection, $sql);
		mysqli_stmt_bind_param($statement, "sss", $First_name, $Last_name, $hashedPassword);
		mysqli_stmt_execute($statement);
		
		
	$_SESSION['user_id'] = mysqli_insert_id($connection);			
	$_SESSION['Firstname'] = $First_name;
	$_SESSION['Lastname'] = $Last_name;
	header("Location: Barbershop.php");
	exit;
	}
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
		
		<!-- will pop up a small red box if an error occurs with what happened --> 
		<?php if ($error != "") { ?>
			<p class="form-error"><?php echo $error; ?></p>
		<?php } ?>
		
		
		<label>First Name</label><br>
		<input type="text" id="firstname" name="Firstname" class = "textfield" required><br>
		<br>
		<label>Last Name</label><br>
		<input type="text" id="lastname" name="Lastname" class = "textfield" required><br>
		<br>
		<label>Create Password</label><br>
		<input type="password" id="password" name="Password" class = "textfield" required><br>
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