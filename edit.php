<?php
$conn = mysqli_connect("localhost","root","","s_d");
$id = $_POST['id'];

$q = mysqli_query($conn, "SELECT * FROM tbl_employee WHERE employee_id='$id'");
$data = mysqli_fetch_assoc($q);

echo json_encode($data);
?>
