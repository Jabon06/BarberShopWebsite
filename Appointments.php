<?php
$PageTitle = 'Appointments';
include('config.php');
include('header.php');
?>

	<main class="barbershop_main">
	<section class="booked">
		<h1>Appointments</h1>
		
<?php
	if(!isset($_SESSION['user_id'])) {
?>		
		<p class="form-error">Login to see your appointments.</p><br>
		<a href="Login.php" class="BookApp"> Login </a>

<?php
}
else{
	$user_id = $_SESSION['user_id'];
	
	$sql = "SELECT appointments.*, barbers.name AS barber_name
            FROM appointments
            JOIN barbers ON barbers.barber_id = appointments.barber_id
            WHERE appointments.user_id = ?
            ORDER BY appointments.appointment_date DESC, appointments.start_time DESC"; // makes it look nicer
	
	$statement = mysqli_prepare($connection, $sql);
	mysqli_stmt_bind_param($statement, "i", $user_id);
	mysqli_stmt_execute($statement);
	$appointments = mysqli_stmt_get_result($statement);
	
	$sql = "SELECT services.name, services.price
			FROM appointment_services
			JOIN services ON services.service_id = appointment_services.service_id
			WHERE appointment_services.appointment_id = ?";
	$service_statement = mysqli_prepare($connection, $sql);
	
	if(mysqli_num_rows($appointments) == 0) {

?>		
	<h3> No Appointments made. </h3>
	<br>
	<br>
	<a href="Appointment.php" class="BookApp">Make an appointment</a>
<?php
}
	else{
		while($appointment = mysqli_fetch_assoc($appointments)){
		$date = date("l, F j, Y", strtotime($appointment['appointment_date']));
		$time = date("ga", strtotime($appointment['start_time']));
		$barber = $appointment['barber_name'];
		$status = ucfirst($appointment['status']);
		
		
?>
	<ul class="checkout">
		<li><span>Date</span><span><?php echo $date; ?></span></li>
		<li><span>Time</span><span><?php echo $time; ?></span></li>
		<li><span>Barber</span><span><?php echo $barber; ?></span></li>
		<li><span>Status</span><span><?php echo $status; ?></span></li>
		
<?php

		mysqli_stmt_bind_param($service_statement, "i", $appointment['appointment_id']);
		mysqli_stmt_execute($service_statement);
		$services = mysqli_stmt_get_result($service_statement);
		
		while($service = mysqli_fetch_assoc($services)){
?>

		<li>
		<span><?php echo $service['name']; ?></span>
		<span><?php
				if ($service['price'] == 0) {
					echo "Ask the barber";
				} else {
					echo "$" . $service['price'];
				}
				?>
		</span> 
		</li>

<?php 
 }
?>

		<li class="total"><span>Total</span><span>$<?php echo number_format($appointment['total_price'], 2) ?></span></li>
		</ul>
		<form action="CancelAppointments.php" method="POST" onsubmit="return confirm('Cancel this appointment?');">
            <input type="hidden" name="appointment_id" value="<?php echo $appointment['appointment_id']; ?>">
            <button type="submit" class="BookApp">Cancel Appointment</button>
		</form>
<?php 
		}
	}
}
?>
	</section>
</main>
</body>
<?php
include ('footer.php');
?>
</html>