<?php
require_once 'qn33connent.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $err = [];

    // Validate name
    if (isset($_POST['name']) && !empty($_POST['name']) && trim($_POST['name'])) {
        $name = $_POST['name'];
    } else {
        $err['name'] = "Enter student name";
    }

    // Validate course_id (foreign key)
    if (isset($_POST['course_id']) && is_numeric($_POST['course_id'])) {
        $course_id = $_POST['course_id'];
    } else {
        $err['course_id'] = "Select valid course";
    }

    // Validate fee
    if (isset($_POST['fee']) && is_numeric($_POST['fee'])) {
        $fee = $_POST['fee'];
    } else {
        $err['fee'] = "Enter valid fee amount";
    }

    // Validate rollno
    if (isset($_POST['rollno']) && !empty($_POST['rollno']) && trim($_POST['rollno'])) {
        $rollno = $_POST['rollno'];
    } else {
        $err['rollno'] = "Enter roll number";
    }

    // Validate phone
    if (isset($_POST['phone']) && !empty($_POST['phone']) && trim($_POST['phone'])) {
        $phone = $_POST['phone'];
    } else {
        $err['phone'] = "Enter phone number";
    }

    // Validate address
    if (isset($_POST['address']) && !empty($_POST['address']) && trim($_POST['address'])) {
        $address = $_POST['address'];
    } else {
        $err['address'] = "Enter address";
    }

    // Validate dob
    if (isset($_POST['dob']) && !empty($_POST['dob'])) {
        $dob = $_POST['dob'];
    } else {
        $err['dob'] = "Enter date of birth";
    }

    // Validate status
    if (isset($_POST['status']) && in_array($_POST['status'], ['1', '0'])) {
        $status = $_POST['status'];
    } else {
        $err['status'] = "Choose valid status";
    }

    // Validate created_at
    if (isset($_POST['created_at']) && !empty($_POST['created_at'])) {
        $created_at = $_POST['created_at'];
    } else {
        $err['created_at'] = "Enter created_at timestamp";
    }

    // Validate updated_at
    if (isset($_POST['updated_at']) && !empty($_POST['updated_at'])) {
        $updated_at = $_POST['updated_at'];
    } else {
        $err['updated_at'] = "Enter updated_at timestamp";
    }

    if (count($err) == 0) {
        $sql = "INSERT INTO students (name, course_id, fee, rollno, phone, address, dob, status, created_at, updated_at)
                VALUES ('$name', '$course_id', '$fee', '$rollno', '$phone', '$address', '$dob', '$status', '$created_at', '$updated_at')";
        $connect->query($sql);

        if ($connect->insert_id > 0 && $connect->affected_rows == 1) {
            echo 'Student inserted successfully';
        } else {
            echo 'Student registration failed';
        }
    }
    
    
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student Record</title>
</head>
<body>
<h1>Add Student Record</h1>
<form method="post">
    <label>Name</label>
    <input type="text" name="name" value="<?php echo isset($name) ? $name : '' ?>">
    <?php echo isset($err['name']) ? $err['name'] : '' ?><br>

    <label>Course ID</label>
    <input type="number" name="course_id" value="<?php echo isset($course_id) ? $course_id : '' ?>">
    <?php echo isset($err['course_id']) ? $err['course_id'] : '' ?><br>

    <label>Fee</label>
    <input type="number" name="fee" value="<?php echo isset($fee) ? $fee : '' ?>">
    <?php echo isset($err['fee']) ? $err['fee'] : '' ?><br>

    <label>Roll No</label>
    <input type="text" name="rollno" value="<?php echo isset($rollno) ? $rollno : '' ?>">
    <?php echo isset($err['rollno']) ? $err['rollno'] : '' ?><br>

    <label>Phone</label>
    <input type="text" name="phone" value="<?php echo isset($phone) ? $phone : '' ?>">
    <?php echo isset($err['phone']) ? $err['phone'] : '' ?><br>

    <label>Address</label>
    <input type="text" name="address" value="<?php echo isset($address) ? $address : '' ?>">
    <?php echo isset($err['address']) ? $err['address'] : '' ?><br>

    <label>Date of Birth</label>
    <input type="date" name="dob" value="<?php echo isset($dob) ? $dob : '' ?>">
    <?php echo isset($err['dob']) ? $err['dob'] : '' ?><br>

    <label>Status</label>
    <select name="status">
        <option value="1">Active</option>
        <option value="0">Inactive</option>
    </select>
    <?php echo isset($err['status']) ? $err['status'] : '' ?><br>

    <label>Created At</label>
    <input type="text" name="created_at" placeholder="YYYY-MM-DD HH:MM:SS" value="<?php echo isset($created_at) ? $created_at : '' ?>">
    <?php echo isset($err['created_at']) ? $err['created_at'] : '' ?><br>

    <label>Updated At</label>
    <input type="text" name="updated_at" placeholder="YYYY-MM-DD HH:MM:SS" value="<?php echo isset($updated_at) ? $updated_at : '' ?>">
    <?php echo isset($err['updated_at']) ? $err['updated_at'] : '' ?><br><br>

    <input type="submit" value="Add Student">
</form>
</body>
</html>