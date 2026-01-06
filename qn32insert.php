<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $err = [];

    // Validate name
    if (isset($_POST['name']) && !empty($_POST['name']) && trim($_POST['name'])) {
        $name = $_POST['name'];
    } else {
        $err['name'] = "Enter name";
    }

    // Validate rank
    if (isset($_POST['rank']) && !empty($_POST['rank']) && trim($_POST['rank'])) {
        $rank = $_POST['rank'];
    } else {
        $err['rank'] = "Enter rank";
    }

    // Validate status
    if (isset($_POST['status']) && in_array($_POST['status'], ['active', 'inactive'])) {
        $status = $_POST['status'];
    } else {
        $err['status'] = "Choose valid status";
    }

    // Validate created_by
    if (isset($_POST['created_by']) && !empty($_POST['created_by']) && trim($_POST['created_by'])) {
        $created_by = $_POST['created_by'];
    } else {
        $err['created_by'] = "Enter creator name";
    }

    // Validate updated_by
    if (isset($_POST['updated_by']) && !empty($_POST['updated_by']) && trim($_POST['updated_by'])) {
        $updated_by = $_POST['updated_by'];
    } else {
        $err['updated_by'] = "Enter updater name";
    }

    // Validate image upload
    $image = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $imgName = basename($_FILES['image']['name']);
        $imgTmp = $_FILES['image']['tmp_name'];
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir);
        $targetFile = $targetDir . $imgName;
        if (move_uploaded_file($imgTmp, $targetFile)) {
            $image = $imgName;
        } else {
            $err['image'] = "Image upload failed";
        }
    } else {
        $err['image'] = "Choose an image";
    }

    
if (count($err) == 0) {
require_once 'qn32connent.php';
$sql = "INSERT INTO users (name, rank, status, image, created_by, updated_by) 
                    VALUES ('$name', '$rank', '$status', '$image', '$created_by', '$updated_by')";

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
