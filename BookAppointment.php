<?php
// These checks come BEFORE including header.php, because header() redirects
// only work if no HTML has been sent to the browser yet.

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
if (!isset($_SESSION['bookings'])) {
    $_SESSION['bookings'] = [];
}
$_SESSION['bookings'][] = $booking;

// htmlspecialchars() makes sure text from the form can't inject HTML into the page
function clean($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}
?>
<main class="barbershop_main">
    <section class="booked">
        <h1>You're booked!</h1>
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
    </section>
</main>
</body>
<?php include('footer.php'); ?>
</html>
