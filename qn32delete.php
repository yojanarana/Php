
<?php
$id = $_GET['id'];
require_once 'qn32connent.php';
$sql = "delete from users where id=$id";
$connect->query($sql);
if ($connect->affected_rows == 1) {
echo 'Record deleted successfully';
} else {
echo 'Error on deleting record';
}
?>