<?php
$conn = mysqli_connect("localhost","root","","s_d");
$state_id = $_POST['state_id'];

$q = mysqli_query($conn, "SELECT * FROM cities WHERE state_id='$state_id'");
echo "<option value=''>Select City</option>";
while($row = mysqli_fetch_assoc($q)){
    echo "<option value='{$row['city_name']}'>{$row['city_name']}</option>";
}
?>
