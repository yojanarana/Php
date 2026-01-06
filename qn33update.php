<?php
require_once 'qn33connent.php'; // DB connection

// Get ID from query string
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Student ID is required");
}
$id = (int) $_GET['id'];

// Fetch student record
$sql = "SELECT * FROM students WHERE id=$id";
$result = $connect->query($sql);
if ($result->num_rows != 1) die("Record not found");
$data = $result->fetch_assoc();

// Initialize variables with existing data
$name       = $data['name'];
$course_id  = $data['course_id'];
$fee        = $data['fee'];
$rollno     = $data['rollno'];
$phone      = $data['phone'];
$address    = $data['address'];
$dob        = $data['dob'];
$status     = $data['status'];
$err        = [];

// Fetch available courses
$courses = [];
$cq = $connect->query("SELECT id, title FROM courses ORDER BY title ASC");
if ($cq && $cq->num_rows > 0) {
    while ($row = $cq->fetch_assoc()) {
        $courses[] = $row;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Validate name
    if (!empty(trim($_POST['name']))) {
        $name = trim($_POST['name']);
    } else {
        $err['name'] = "Enter student name";
    }

    // Validate course_id
    if (!empty($_POST['course_id'])) {
        $course_id = (int) $_POST['course_id'];
    } else {
        $err['course_id'] = "Select course";
    }

    // Fee
    if (!empty($_POST['fee']) && is_numeric($_POST['fee'])) {
        $fee = $_POST['fee'];
    } else {
        $err['fee'] = "Enter valid fee";
    }

    // Roll No
    if (!empty($_POST['rollno'])) {
        $rollno = trim($_POST['rollno']);
    } else {
        $err['rollno'] = "Enter roll number";
    }

    // Phone
    if (!empty($_POST['phone'])) {
        $phone = trim($_POST['phone']);
    } else {
        $err['phone'] = "Enter phone";
    }

    // Address
    if (!empty($_POST['address'])) {
        $address = trim($_POST['address']);
    } else {
        $err['address'] = "Enter address";
    }

    // DOB
    if (!empty($_POST['dob'])) {
        $dob = $_POST['dob'];
    } else {
        $err['dob'] = "Enter date of birth";
    }

    // Status
    if (isset($_POST['status']) && in_array($_POST['status'], ['1','0'])) {
        $status = $_POST['status'];
    } else {
        $err['status'] = "Select valid status";
    }

    // If no errors → update
    if (count($err) == 0) {
        $sql = "UPDATE students SET 
                    name='$name',
                    course_id='$course_id',
                    fee='$fee',
                    rollno='$rollno',
                    phone='$phone',
                    address='$address',
                    dob='$dob',
                    status='$status',
                    updated_at=NOW()
                WHERE id=$id";
        $connect->query($sql);

        if ($connect->affected_rows >= 0) {
            echo "<p style='color:green;'>Student record updated successfully!</p>";
        } else {
            echo "<p style='color:red;'>Update failed!</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student Record</title>
</head>
<body>
<h1>Edit Student Record</h1>
<form method="post">

    <label>Name</label><br>
    <input type="text" name="name" value="<?php echo $name; ?>">
    <?php echo isset($err['name']) ? $err['name'] : ''; ?><br><br>

    <label>Course</label><br>
    <select name="course_id">
        <option value="">-- Select Course --</option>
        <?php foreach ($courses as $c): ?>
            <option value="<?php echo $c['id']; ?>" <?php echo ($course_id == $c['id']) ? 'selected' : ''; ?>>
                <?php echo $c['title']; ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php echo isset($err['course_id']) ? $err['course_id'] : ''; ?><br><br>

    <label>Fee</label><br>
    <input type="text" name="fee" value="<?php echo $fee; ?>">
    <?php echo isset($err['fee']) ? $err['fee'] : ''; ?><br><br>

    <label>Roll No</label><br>
    <input type="text" name="rollno" value="<?php echo $rollno; ?>">
    <?php echo isset($err['rollno']) ? $err['rollno'] : ''; ?><br><br>

    <label>Phone</label><br>
    <input type="text" name="phone" value="<?php echo $phone; ?>">
    <?php echo isset($err['phone']) ? $err['phone'] : ''; ?><br><br>

    <label>Address</label><br>
    <input type="text" name="address" value="<?php echo $address; ?>">
    <?php echo isset($err['address']) ? $err['address'] : ''; ?><br><br>

    <label>DOB</label><br>
    <input type="date" name="dob" value="<?php echo $dob; ?>">
    <?php echo isset($err['dob']) ? $err['dob'] : ''; ?><br><br>

    <label>Status</label><br>
    <select name="status">
        <option value="1" <?php echo ($status == 1) ? 'selected' : ''; ?>>Active</option>
        <option value="0" <?php echo ($status == 0) ? 'selected' : ''; ?>>Inactive</option>
    </select>
    <?php echo isset($err['status']) ? $err['status'] : ''; ?><br><br>

    <input type="submit" value="Update Record">

</form>
</body>
</html>
