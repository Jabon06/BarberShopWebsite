<?php
session_start();
include('config.php');

$error = "";

if(isset($_POST['Firstname']) && isset($_POST['Password']) && isset($_POST['Lastname'])){
	$First_name = trim($_POST['Firstname']);
	$Last_name = trim($_POST['Lastname']);
	$Password = $_POST['Password'];
	
	if ($First_name === '' || $Password === '' || $Last_name === '') {
        $error = "Both username and password are required.";
    } 
	else
		{
		$sql = "SELECT user_id, first_name, last_name, password_hash FROM users WHERE first_name = ? AND last_name = ?";
		$statement = mysqli_prepare($connection, $sql);
		mysqli_stmt_bind_param($statement, "ss", $First_name, $Last_name);
		mysqli_stmt_execute($statement);
		$result = mysqli_stmt_get_result($statement);	
		//get the row or null if that name dont exist
		$user = mysqli_fetch_assoc($result);
		//checks passsword against saved hash	
		if ($user != null && password_verify($Password, $user['password_hash'])) {		
			$_SESSION['user_id'] = $user['user_id'];
			$_SESSION['Firstname'] = $user['first_name'];
			$_SESSION['Lastname'] = $user['last_name'];
			header("Location: Barbershop.php");
			exit;
	}
	else {
		$error = "Name or password is incorrect.";
		}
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
		
		<?php if ($error != "") { ?>
			<p class="form-error"><?php echo $error; ?></p>
		<?php } ?>
		
		<label>First Name</label><br>
		<input type="text" id="firstname" name="Firstname" class = "textfield" required><br>
		<br>
		<label>Last Name</label><br>
		<input type="text" id="lastname" name="Lastname" class = "textfield" required><br>
		<br>
		<label>Password</label><br>
		<input type="password" id="password" name="Password" class="textfield" required><br>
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