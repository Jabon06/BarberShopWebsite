<?php
include('config.php');
$gettakendate = "SELECT start_time FROM appointments where barber_id = ? AND appointment_date = ?";
$gettakendate_statement = mysqli_prepare($connection, $gettakendate);
$date = date('Y-m-d', strtotime($_GET['appt_date']));
mysqli_stmt_bind_param($gettakendate_statement, "is", $_GET['barber_id'], $date);
mysqli_stmt_execute($gettakendate_statement);
$result = mysqli_stmt_get_result($gettakendate_statement);

$takenslots = [];
while($row = $result->fetch_assoc()){
    $takenslots[] = date('ga', strtotime($row['start_time'])); 
}
mysqli_stmt_close($gettakendate_statement);
echo json_encode($takenslots);
?>