<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $err = [];

    // Validate name
    if (isset($_POST['title']) && !empty($_POST['title']) && trim($_POST['title'])) {
        $title = trim($_POST['title']);
    } else {
        $err['title'] = "Enter title";
    }

    // Validate rank
    if (isset($_POST['duration']) && !empty($_POST['duration']) && trim($_POST['duration'])) {
        $duration = trim($_POST['duration']);
    } else {
        $err['duration'] = "Enter duration";
    }

    // Validate status
    if (isset($_POST['status']) && in_array($_POST['status'], ['active', 'inactive'])) {
        $status = $_POST['status'];
    } else {
        $err['status'] = "Choose valid status";
    }

    // Validate created_by
    if (isset($_POST['created_at']) && !empty($_POST['created_at']) && trim($_POST['created_by'])) {
        $created_by = trim($_POST['created_by']);
    } else {
        $err['created_by'] = "Enter creator Created_by";
    }

    if (isset($_POST['updated_at']) && !empty($_POST['updated_at']) && trim($_POST['updated_by'])) {
        $updated_by = trim($_POST['updated_by']);
    } else {
        $err['updated_at'] = "Enter updater Updated_by";
    }

    
if (count($err) == 0) {
require_once 'qn33connent.php';
$sql = "INSERT INTO users (name, rank, status, image, created_by, updated_by) 
                    VALUES ('$name', '$rank', '$status', '$image', '$created_by', '$updated_by')";
//execute query
$connect->query($sql);
if ($connect->insert_id > 0 && $connect->affected_rows == 1) {
echo 'course inserted sucessfully';
} else {
echo 'course registation Failed';
}
}
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add User Record</title>
</head>
<body>
<h1>Add User Record</h1>
<form method="post" enctype="multipart/form-data">
    <label>Name</label>
    <input type="text" name="name" value="<?php echo isset($name) ? $name : '' ?>">
    <?php echo isset($err['name']) ? $err['name'] : '' ?><br>

    <label>Rank</label>
    <input type="text" name="rank" value="<?php echo isset($rank) ? $rank : '' ?>">
    <?php echo isset($err['rank']) ? $err['rank'] : '' ?><br>

    <label>Status</label>
    <select name="status">
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
    </select>
    <?php echo isset($err['status']) ? $err['status'] : '' ?><br>

    <label>Image</label>
    <input type="file" name="image">
    <?php echo isset($err['image']) ? $err['image'] : '' ?><br>

    <label>Created By</label>
    <input type="text" name="created_by" value="<?php echo isset($created_by) ? $created_by : '' ?>">
    <?php echo isset($err['created_by']) ? $err['created_by'] : '' ?><br>

    <label>Updated By</label>
    <input type="text" name="updated_by" value="<?php echo isset($updated_by) ? $updated_by : '' ?>">
    <?php echo isset($err['updated_by']) ? $err['updated_by'] : '' ?><br><br>

    <input type="submit" value="Add Record">
</form>
</body>
</html>
