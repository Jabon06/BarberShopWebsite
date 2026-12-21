<?php
include('config.php');
// If someone opens this page directly without booking, send them back
if (!isset($_POST['booking'])) {
    header("Location: Appointment.php");
    exit;
}

// Turn the JSON text from the hidden form field back into a PHP array
$booking = json_decode($_POST['booking'], true);

if (!is_array($booking) || empty($booking['services'])) {
    header("Location: Appointment.php");
    exit;
}

$PageTitle = 'Booking Confirmed';
include('header.php'); // header.php calls session_start()

// Save the booking in the session so it stays around while the user is logged in.
// Later you could save it to a database instead.
$user_id = $_SESSION['user_id'];
$barber_name = $booking['barber'];

$find_barberid = "SELECT barber_id FROM barbers where name = ?";

$find_barberid_statement = mysqli_prepare($connection, $find_barberid);
mysqli_stmt_bind_param($find_barberid_statement, "s", $barber_name);
mysqli_stmt_execute($find_barberid_statement);
$barber_idresult = mysqli_stmt_get_result($find_barberid_statement);
if ($row = mysqli_fetch_assoc($barber_idresult)) {
    $barber_id = $row['barber_id'];
} else {
    die("Barber not found."); 
}

mysqli_stmt_close($find_barberid_statement);

$appt_date = date("Y-m-d", strtotime($booking['date'])); 

$start_time = date('H:i:s', strtotime(explode(' - ', $booking['time'])[0])); 

$total = (float)$booking['total'];

$insert_Appointment = "INSERT INTO appointments (user_id, barber_id, appointment_date, start_time, total_price) VALUES (?, ?, ?, ?, ?)";
$insert_Appt_statement = mysqli_prepare($connection, $insert_Appointment);
mysqli_stmt_bind_param($insert_Appt_statement, "iissd", $user_id, $barber_id, $appt_date, $start_time, $total);

$error = '';

if (!mysqli_stmt_execute($insert_Appt_statement)) {
    error_log("Appointment insert failed: " . mysqli_stmt_error($insert_Appt_statement));
    if (mysqli_stmt_errno($insert_Appt_statement) == 1062) {
        $error = "Sorry, that time slot was just booked. Please pick another time.";
    } else {
        $error = "Something went wrong saving your appointment. Please try again.";
    }
} else{

$appt_id = mysqli_insert_id($connection);
mysqli_stmt_close($insert_Appt_statement);


$insert_apptservices = "INSERT INTO appointment_services VALUES(?, ?)";
$insert_apptservices_statement = mysqli_prepare($connection, $insert_apptservices);

$findserviceid = "SELECT service_id FROM services where name = ?";
$findserviceid_statement = mysqli_prepare($connection, $findserviceid);

foreach ($booking['services'] as $service):
mysqli_stmt_bind_param($findserviceid_statement, "s", $service);
mysqli_stmt_execute($findserviceid_statement);
$findserviceid_result = mysqli_stmt_get_result($findserviceid_statement);
if ($row = mysqli_fetch_assoc($findserviceid_result)) {
    $service_id = $row['service_id'];
} else {
    continue;
}

mysqli_stmt_bind_param($insert_apptservices_statement, "ii", $appt_id, $service_id);
if (!mysqli_stmt_execute($insert_apptservices_statement)) {
    error_log("Service insert failed: " . mysqli_stmt_error($insert_apptservices_statement));
    $error = "Your appointment was saved, but some services couldn't be added. Please call the shop.";
}
endforeach;
}
mysqli_stmt_close($findserviceid_statement);
mysqli_stmt_close($insert_apptservices_statement);

function clean($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}
?>
<main class="barbershop_main">
    <section class="booked">
         <?php if ($error): ?>
            <h1>Booking Problem</h1>
            <p class="time-warning"><?php echo htmlspecialchars($error); ?></p>
            <a href="Appointment.php" class="BookApp">Try Again</a>
        <?php else: ?>
            <h1>You're booked!</h1>
            <p>Your Appointment ID is <strong><?php echo $appt_id; ?></strong></p>
            <p>Thanks<?php echo isset($_SESSION['Firstname']) ? ', ' . clean($_SESSION['Firstname']) : ''; ?>. Here are your appointment details.</p>

        <ul class="checkout">
            <li><span>Barber</span><span><?php echo clean($booking['barber']); ?></span></li>
            <li><span>Date</span><span><?php echo clean($booking['date']); ?></span></li>
            <li><span>Time</span><span><?php echo clean($booking['time']); ?></span></li>
            <?php foreach ($booking['services'] as $service): ?>
                <li><span>Service</span><span><?php echo clean($service); ?></span></li>
            <?php endforeach; ?>
            <li class="total">
                <span>Total (about <?php echo (int)$booking['minutes']; ?> min)</span>
                <span>$<?php echo number_format((float)$booking['total'], 2); ?></span>
            </li>
        </ul>

        <p class="pay-note">Payment is collected at the shop.</p>
        <a href="Barbershop.php" class="BookApp">Back to Home</a>
        <?php endif; ?>
    </section>
</main>
</body>
<?php include('footer.php'); ?>
</html>
