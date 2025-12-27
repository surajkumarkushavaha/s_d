<?php
$conn = mysqli_connect("localhost","root","","s_d");

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$mobile = $_POST['mobile_no'];
$address = $_POST['address'];
$state = $_POST['state'];
$city = $_POST['city'];

if ($id == "") {
    $sql = "INSERT INTO tbl_employee(name,email,mobile_no,address,state,city)
            VALUES('$name','$email','$mobile','$address','$state','$city')";

    mysqli_query($conn, $sql);

    echo json_encode([
        "type" => "success",
        "title" => "Added",
        "message" => "Employee added successfully"
    ]);
} else {
    $sql = "UPDATE tbl_employee 
            SET name='$name',email='$email',mobile_no='$mobile',
                address='$address',state='$state',city='$city'
            WHERE employee_id='$id'";

    mysqli_query($conn, $sql);

    echo json_encode([
        "type" => "success",
        "title" => "Updated",
        "message" => "Employee updated successfully"
    ]);
}
?>
