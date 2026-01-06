<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $err = [];

    
    if (isset($_POST['title']) && !empty($_POST['title']) && trim($_POST['title'])) {
        $title = $_POST['title'];
    } else {
        $err['title'] = "Enter course title";
    }


    if (isset($_POST['duration']) && !empty($_POST['duration']) && trim($_POST['duration'])) {
        $duration = $_POST['duration'];
    } else {
        $err['duration'] = "Enter course duration";
    }

    
    if (isset($_POST['status']) && in_array($_POST['status'], ['1', '0'])) {
        $status = $_POST['status'];
    } else {
        $err['status'] = "Choose valid status";
    }

   
    if (isset($_POST['created_at']) && !empty($_POST['created_at']) && trim($_POST['created_at'])) {
        $created_at =$_POST['created_at'];
    } else {
        $err['created_at'] = "Enter created_at timestamp";
    }

   
    if (isset($_POST['updated_at']) && !empty($_POST['updated_at']) && trim($_POST['updated_at'])) {
        $updated_at = $_POST['updated_at'];
    } else {
        $err['updated_at'] = "Enter updated_at timestamp";
    }

    if (count($err) == 0) {
        require_once 'qn33connent.php'; 

        $sql = "INSERT INTO courses (title, duration, status, created_at, updated_at)
        VALUES ('$title', '$duration', '$status', '$created_at', '$updated_at')";
        $connect->query($sql);
if ($connect->insert_id > 0 && $connect->affected_rows == 1) {
echo 'User inserted sucessfully';
} else {
echo 'user registation Failed';
}
}
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course Record</title>
</head>
<body>
    <h1>Add Course Record</h1>
<form method="post">
    <label>Title</label>
    <input type="text" name="title" value="<?php echo isset($title) ? $title : '' ?>">
    <?php echo isset($err['title']) ? $err['title'] : '' ?><br>

    <label>Duration</label>
    <input type="text" name="duration" value="<?php echo isset($duration) ? $duration : '' ?>">
    <?php echo isset($err['duration']) ? $err['duration'] : '' ?><br>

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

    <input type="submit" value="Add Course">
</form>
</body>
</html>