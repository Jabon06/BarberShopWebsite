<?php
session_start();
?>
<!DOCTYPE HTML>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Barbershopstyle.css">
    <link rel="icon" type="image/png" href="ScissorLogo.png">
    <script src="BarbershopScript.JS"></script>
    <title><?php echo $PageTitle; ?></title>
</head>
<?php
$Login = '<a href="Login.php" class="nav_links">Login</a>';
$Logout = '<a href="Logout.php" class="nav_links">Logout</a>';
$Welcome = isset($_SESSION['Firstname']) ? 'Welcome ' . $_SESSION['Firstname'] : 'Welcome <br>Guest User';
$Is_Loggedin = isset($_SESSION['Firstname']);
?>
    <body>
    <header class="header_barbershop">
    <div class = nav_barbershop>
    <a href="Barbershop.php" class="header_links"><img src="ScissorLogo.png" class="header_logo" style="margin-right: 40px;"></a>
    <h2>WCC Barbershop</h2>
    </div>
     <nav class="nav_barbershop">
    <h2 style="height: 50px; padding-right:20px;">
    <?php
     echo $Welcome;
    ?>
    </h2>
    <?php if(!$Is_Loggedin){
            echo '<h2 style="height: 50px; border-left: 3px solid white; padding-left: 25px;"> ' . $Login . '</h2>';
    }
    else{
		echo '<h2 style="height: 50px; border-left: 3px solid white; padding-left: 25px; padding-right: 20px;"><a href="Appointments.php" class="nav_links">My Appointments</a></h2>';
        echo '<h2 style="height: 50px; border-left: 3px solid white; padding-left: 25px;">' . $Logout . '</h2>';
    }
	?>
    <!--<button onclick="ClickMenuButton()" class="menu-button">
        <span class="dash"></span>
        <span class="dash"></span>
        <span class="dash"></span>
    </button>
    <ul>
        <?php /*if(!$Is_Loggedin){
            echo $Login;
            echo "<hr>";
            echo $Register;
    }
    else
        echo $Logout;
    */?>
    </ul>-->
    </nav>
    </header>