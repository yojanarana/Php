<?php
require_once 'qn33connent.php'; // mysqli connection

// Fetch students with course details
$sql = "SELECT 
            s.id, 
            s.name, 
            s.course_id, 
            c.title AS course_title, 
            c.duration AS course_duration, 
            s.fee, 
            s.rollno, 
            s.phone, 
            s.address, 
            s.dob, 
            s.status, 
            s.created_at, 
            s.updated_at
        FROM students s
        LEFT JOIN courses c ON s.course_id = c.id
        ORDER BY s.id ASC";

$result = $connect->query($sql);
$Records = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $Records[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student + Course Info</title>
</head>
<body>
<h1>Student & Course Details</h1>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>SN</th>
        <th>Student ID</th>
        <th>Name</th>
        <th>Course Title</th>
        <th>Course Duration</th>
        <th>Fee</th>
        <th>Roll No</th>
        <th>Phone</th>
        <th>Address</th>
        <th>DOB</th>
        <th>Status</th>
        <th>Created At</th>
        <th>Updated At</th>
        <th>Action</th>
        <th>Action At</th>
    </tr>

    <?php if (count($Records) > 0): ?>
        <?php foreach ($Records as $key => $row): ?>
        <tr>
            <td><?php echo $key + 1; ?></td>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['course_title'] ?? 'N/A'; ?></td>
            <td><?php echo $row['course_duration'] ?? 'N/A'; ?></td>
            <td><?php echo $row['fee']; ?></td>
            <td><?php echo $row['rollno']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td><?php echo $row['address']; ?></td>
            <td><?php echo $row['dob']; ?></td>
            <td><?php echo $row['status'] == 1 ? 'Active' : 'Inactive'; ?></td>
            <td><?php echo $row['created_at']; ?></td>
            <td><?php echo $row['updated_at']; ?></td>
            <td><a href="qn33delere.php?id=<?php echo $row['id']; ?>">Delete</a></td>
            <td><a href="qn33update.php?id=<?php echo $row['id']; ?>">Update</a></td>

        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="13">No data available</td></tr>
    <?php endif; ?>
</table>
</body>
</html>