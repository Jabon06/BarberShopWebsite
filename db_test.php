<?php
// test page to see if the database is connected 

include('config.php');

$sql = "SELECT services.name, services.price, service_categories.name AS category
        FROM services
        JOIN service_categories ON services.category_id = service_categories.category_id
        ORDER BY services.sort_order";
		
$result = mysqli_query($connection, $sql);

$count = mysqli_num_rows($result);
echo"<h1>Connected found $count services</h1>";

while($row = mysqli_fetch_assoc($result)){
	echo "<p>" . $row['name'] . " - $" . $row['price'] . " (" . $row['category'] . ")</p>";
}
?>