<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee CRUD with AJAX</title>

    <!-- Bootstrap CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

</head>
<body class="bg-light py-4">

<div class="container">

    <h3 class="text-center mb-4">Employee Management (AJAX CRUD)</h3>

    <!-- Form -->
    <div class="card p-4 mb-4">
        <input type="hidden" id="employee_id">

        <div class="row mb-3">
            <div class="col-md-4">
                <label>Name</label>
                <input type="text" id="name" class="form-control">
            </div>
            <div class="col-md-4">
                <label>Email</label>
                <input type="email" id="email" class="form-control">
            </div>
            <div class="col-md-4">
                <label>Mobile</label>
                <input type="text" id="mobile_no" class="form-control">
            </div>
        </div>

        <div class="mb-3">
            <label>Address</label>
            <textarea id="address" class="form-control"></textarea>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label>State</label>
                <select id="state" class="form-select">
                    <option value="">Select State</option>
                </select>
            </div>

            <div class="col-md-6">
                <label>City</label>
                <select id="city" class="form-select">
                    <option value="">Select City</option>
                </select>
            </div>
        </div>

        <button class="btn btn-success" id="saveBtn">Submit</button>
        <button class="btn btn-secondary" id="resetBtn">Reset</button>
    </div>

    <!-- Table -->
    <table class="table table-bordered text-center">
        <thead class="table-dark">
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Mobile</th><th>State</th><th>City</th><th>Action</th>
        </tr>
        </thead>
        <tbody id="employeeData"></tbody>
    </table>

</div>

<script>
    // Load States
    function loadStates() {
        $.post("load_states.php", function (data) {
            $("#state").html(data);
        });
    }

    // Load Cities
    $("#state").change(function () {
        let state_id = $(this).val();
        $.post("load_cities.php", {state_id: state_id}, function (data) {
            $("#city").html(data);
        });
    });

    // Load Employees
    function loadEmployees() {
        $.post("fetch.php", function (data) {
            $("#employeeData").html(data);
        });
    }

    // Insert & Update
    $("#saveBtn").click(function () {
        let id = $("#employee_id").val();

        $.post("save.php", {
            id: id,
            name: $("#name").val(),
            email: $("#email").val(),
            mobile_no: $("#mobile_no").val(),
            address: $("#address").val(),
            state: $("#state").val(),
            city: $("#city").val()
        }, function (res) {

            let data = JSON.parse(res);

            Swal.fire(data.title, data.message, data.type);

            if (data.type === "success") {
                loadEmployees();
                $("#resetBtn").click();
            }
        });
    });

    // Edit
    function editEmployee(id) {
        $.post("edit.php", {id: id}, function (res) {
            let data = JSON.parse(res);

            $("#employee_id").val(data.employee_id);
            $("#name").val(data.name);
            $("#email").val(data.email);
            $("#mobile_no").val(data.mobile_no);
            $("#address").val(data.address);

            $("#state").val(data.state).trigger("change");

            setTimeout(() => {
                $("#city").val(data.city);
            }, 500);
        });
    }

    // Delete
    function deleteEmployee(id) {
        Swal.fire({
            title: "Are you sure?",
            text: "Record will be deleted!",
            icon: "warning",
            showCancelButton: true
        }).then((res) => {
            if (res.isConfirmed) {
                $.post("delete.php", {id: id}, function () {
                    Swal.fire("Deleted!", "", "success");
                    loadEmployees();
                });
            }
        });
    }

    // Reset Form
    $("#resetBtn").click(function () {
        $("#employee_id").val("");
        $("input,textarea,select").val("");
    });

    loadStates();
    loadEmployees();
</script>

</body>
</html>
