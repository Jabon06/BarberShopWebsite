<?php
session_start();
include('config.php');

$appt_id = (int)$_POST['appointment_id'];
$user_id = $_SESSION['user_id'];

// Only delete if this appointment belongs to the logged-in user
$check = mysqli_prepare($connection, "SELECT appointment_id FROM appointments WHERE appointment_id = ? AND user_id = ?");
mysqli_stmt_bind_param($check, "ii", $appt_id, $user_id);
mysqli_stmt_execute($check);
if (!mysqli_fetch_assoc(mysqli_stmt_get_result($check))) {
    die("Appointment not found.");
}
mysqli_stmt_close($check);

// Delete the services first, then the appointment
$del_services = mysqli_prepare($connection, "DELETE FROM appointment_services WHERE appointment_id = ?");
mysqli_stmt_bind_param($del_services, "i", $appt_id);
mysqli_stmt_execute($del_services);
mysqli_stmt_close($del_services);

$del_appt = mysqli_prepare($connection, "DELETE FROM appointments WHERE appointment_id = ?");
mysqli_stmt_bind_param($del_appt, "i", $appt_id);
mysqli_stmt_execute($del_appt);
mysqli_stmt_close($del_appt);

header("Location: Appointments.php");   // back to the list
exit;