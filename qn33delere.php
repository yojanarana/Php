<?php
// get id from URL
$id = $_GET['id'];

require_once 'qn33connent.php'; // database connection

// delete query
$sql = "DELETE FROM students WHERE id = $id";
$connect->query($sql);

if ($connect->affected_rows == 1) {
    echo "Record deleted successfully";
} else {
    echo "Error on deleting record";
}
?>
