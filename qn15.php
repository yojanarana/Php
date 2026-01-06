<?php
$err = [];
$result = "";
$arrayInput = $index = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate array input (comma-separated values)
    if (isset($_POST['arrayInput']) && !empty(trim($_POST['arrayInput']))) {
        $arrayInput = trim($_POST['arrayInput']);
        $arr = array_map('trim', explode(",", $arrayInput)); // convert to array
    } else {
        $err['arrayInput'] = 'Please enter array values (comma-separated).';
    }

    // Validate index
    if (isset($_POST['index']) && $_POST['index'] !== "" && is_numeric($_POST['index'])) {
        $index = (int)$_POST['index'];
    } else {
        $err['index'] = 'Please enter a valid integer index.';
    }

    // If no errors, get value at index
    if (empty($err)) {
        function getValueAtIndex($arr, $i) {
            return isset($arr[$i]) ? $arr[$i] : null;
        }

        $value = getValueAtIndex($arr, $index);
        if ($value !== null) {
            $result = "The value at index $index is: \"$value\"";
        } else {
            $result = "Error: Index $index is out of range.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Get the value by index</title>
</head>
<body>

<h2>Find Value at Index in Array</h2>

<form method="post">
    <label for="arrayInput">Enter Array:</label>
    <input type="text" name="arrayInput" id="arrayInput" value="<?php echo isset($arrayInput) ? $arrayInput : ''; ?>" />
    <?php echo isset($err['arrayInput']) ? $err['arrayInput'] : ''; ?><br><br>

    <label for="index">Enter Index:</label>
    <input type="text" name="index" id="index" value="<?php echo isset($index) ? $index : ''; ?>" />
    <?php echo isset($err['index']) ? $err['index'] : ''; ?><br><br>

    <input type="submit" value="Get Value">
</form>

<?php
if (!empty($result)) {
    echo "<h3>$result</h3>";
}
?>

</body>
</html>