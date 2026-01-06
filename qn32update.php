<?php
require_once 'qn32connent.php'; // Database connection

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID is required");
}
$id = (int) $_GET['id'];

$sql = "SELECT * FROM users WHERE id=$id";
$result = $connect->query($sql);
if ($result->num_rows != 1) die("Record not found");
$data = $result->fetch_assoc();


$name = $data['name'];
$rank = $data['rank'];
$status = $data['status'];
$created_by = $data['created_by'];
$updated_by = $data['updated_by'];
$image = $data['image'];

$err = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Validate name
    if (isset($_POST['name'])&&!empty($_POST['name']) && trim($_POST['name'])){
        $name = $_POST['name'];
    } else {
        $err['name'] = "Enter name";
    }

    // Validate rank
    if (isset($_POST['rank']) && !empty(trim($_POST['rank']))) {
        $rank = trim($_POST['rank']);
    } else {
        $err['rank'] = "Enter rank";
    }

    // Validate status
    if (isset($_POST['status']) && in_array($_POST['status'], ['active','inactive'])) {
        $status = $_POST['status'];
    } else {
        $err['status'] = "Choose valid status";
    }

    // Validate created_by
    if (isset($_POST['created_by']) && !empty(trim($_POST['created_by']))) {
        $created_by = trim($_POST['created_by']);
    } else {
        $err['created_by'] = "Enter creator name";
    }

    // Validate updated_by
    if (isset($_POST['updated_by']) && !empty(trim($_POST['updated_by']))) {
        $updated_by = trim($_POST['updated_by']);
    } else {
        $err['updated_by'] = "Enter updater name";
    }

    // Handle optional image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $imgTmp = $_FILES['image']['tmp_name'];
        $imgName = uniqid() . "_" . basename($_FILES['image']['name']);
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $targetFile = $targetDir . $imgName;

        if (move_uploaded_file($imgTmp, $targetFile)) {
            $image = $imgName;
        } else {
            $err['image'] = "Image upload failed";
        }
    }

    // Update database if no errors
    if (count($err) == 0) {
        $sql = "UPDATE users SET 
                    name='$name',
                    rank='$rank',
                    status='$status',
                    image='$image',
                    created_by='$created_by',
                    updated_by='$updated_by',
                    updated_at=NOW()
                WHERE id=$id";
        $connect->query($sql);

        if ($connect->affected_rows >= 0) {
            echo "<p style='color:green;'>Record updated successfully!</p>";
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
    <title>Edit User Record</title>
</head>
<body>
<h1>Edit User Record</h1>
<form method="post" enctype="multipart/form-data">
    <label>Name</label><br>
    <input type="text" name="name" value="<?php echo isset($name) ? $name : ''; ?>">
    <?php echo isset($err['name']) ? $err['name'] : ''; ?><br><br>

    <label>Rank</label><br>
    <input type="text" name="rank" value="<?php echo isset($rank) ? $rank : ''; ?>">
    <?php echo isset($err['rank']) ? $err['rank'] : ''; ?><br><br>

    <label>Status</label><br>
    <select name="status">
        <option value="active" <?php echo (isset($status) && $status=='active') ? 'selected' : ''; ?>>Active</option>
        <option value="inactive" <?php echo (isset($status) && $status=='inactive') ? 'selected' : ''; ?>>Inactive</option>
    </select>
    <?php echo isset($err['status']) ? $err['status'] : ''; ?><br><br>

    <label>Image</label><br>
    <input type="file" name="image"><br>
    <?php if($image): ?>
        <img src="uploads/<?php echo $image; ?>" width="100"><br>
    <?php endif; ?>
    <?php echo isset($err['image']) ? $err['image'] : ''; ?><br><br>

    <label>Created By</label><br>
    <input type="text" name="created_by" value="<?php echo isset($created_by) ? $created_by : ''; ?>">
    <?php echo isset($err['created_by']) ? $err['created_by'] : ''; ?><br><br>

    <label>Updated By</label><br>
    <input type="text" name="updated_by" value="<?php echo isset($updated_by) ? $updated_by : ''; ?>">
    <?php echo isset($err['updated_by']) ? $err['updated_by'] : ''; ?><br><br>

    <input type="submit" value="Update Record">
</form>
</body>
</html>
