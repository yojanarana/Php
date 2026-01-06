<?php
$err = [];
$result = "";
$inputStr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate input string
    if (isset($_POST['inputStr'])&&!empty($_POST['inputStr']) && trim($_POST['inputStr']) ) {
        $inputStr = $_POST['inputStr'];
    } else {
        $err['inputStr'] = 'Please enter a string.';
    }

    // If no errors, call function
    if (empty($err)) {
        function addFirstThreeFrontBack($str) {
            // Take first 3 chars or whole string if shorter
            $front = strlen($str) < 3 ? $str : substr($str, 0, 3);
            return $front . $str . $front;
        }

        $newStr = addFirstThreeFrontBack($inputStr);
        $result = "New string: \"$newStr\"";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New String</title>
</head>
<body>

<h2>Create New String</h2>

<form method="post">
    <label for="inputStr">Enter a String:</label>
    <input type="text" name="inputStr" id="inputStr" value="<?php echo isset($inputStr) ? $inputStr : ''; ?>" />
    <?php echo isset($err['inputStr']) ? $err['inputStr'] : ''; ?><br><br>

    <input type="submit" value="Generate">
</form>

<?php
if (!empty($result)) {
    echo "<h3>$result</h3>";
}
?>

</body>
</html>