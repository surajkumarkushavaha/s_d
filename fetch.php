<?php
$conn = mysqli_connect("localhost","root","","s_d");

$q = mysqli_query($conn, "
    SELECT emp.*, st.state_name 
    FROM tbl_employee emp
    LEFT JOIN states st ON emp.state = st.id
");

$no = 1;

while($row = mysqli_fetch_assoc($q)){
    echo "
    <tr>
        <td>$no</td>
        <td>{$row['name']}</td>
        <td>{$row['email']}</td>
        <td>{$row['mobile_no']}</td>
        <td>{$row['state_name']}</td>  <!-- show state name -->
        <td>{$row['city']}</td>
        <td>
            <button class='btn btn-warning btn-sm' onclick='editEmployee({$row['employee_id']})'>Edit</button>
            <button class='btn btn-danger btn-sm' onclick='deleteEmployee({$row['employee_id']})'>Delete</button>
        </td>
    </tr>";
    $no++;
}
?>
