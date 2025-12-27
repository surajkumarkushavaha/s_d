<?php
$conn = mysqli_connect("localhost","root","","s_d");

$q = mysqli_query($conn, "SELECT * FROM states");
echo "<option value=''>Select State</option>";
while($row = mysqli_fetch_assoc($q)){
    echo "<option value='{$row['id']}'>{$row['state_name']}</option>";
}
?>
