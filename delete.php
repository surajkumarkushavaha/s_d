<?php
$conn = mysqli_connect("localhost","root","","s_d");
$id = $_POST['id'];
+
mysqli_query($conn, "DELETE FROM tbl_employee WHERE employee_id='$id'");
?>
