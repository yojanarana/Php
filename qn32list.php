<?php
require_once 'qn32connent.php';

// Fetch all users
$sql = "SELECT id, name, rank, status, image, created_by, updated_by FROM users ORDER BY id ASC";
$result = $connect->query($sql);

$Products = [];

if ($result && $result->num_rows > 0) {
    while ($product = $result->fetch_assoc()) {
        $Products[] = $product;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User List</title>
</head>
<body>
<h1>User List</h1>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>SN</th>
        <th>ID</th>
        <th>Name</th>
        <th>Rank</th>
        <th>Status</th>
        <th>Image</th>
        <th>Created By</th>
        <th>Updated By</th>
        <th>Delete</th>
        <th>Edit</th>
    </tr>

    <?php if (count($Products) > 0): ?>
        <?php foreach ($Products as $key => $product): ?>
        <tr>
            <td><?php echo $key + 1; ?></td>
            <td><?php echo $product['id']; ?></td>
            <td><?php echo $product['name']; ?></td>
            <td><?php echo $product['rank']; ?></td>
            <td><?php echo $product['status']; ?></td>
            <td>
                <?php if($product['image']): ?>
                    <img src="uploads/<?php echo $product['image']; ?>" width="50">
                <?php else: ?>
                    N/A
                <?php endif; ?>
            </td>
            <td><?php echo $product['created_by']; ?></td>
            <td><?php echo $product['updated_by']; ?></td>
            <td><a href="qn32delete.php?id=<?php echo $product['id']; ?>" onclick="return confirm('Are you sure you want to delete this record?');">Delete</a></td>
            <td><a href="qn32update.php?id=<?php echo $product['id']; ?>">Edit</a></td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="10">Product data not available</td>
        </tr>
    <?php endif; ?>
</table>
</body>
</html>
