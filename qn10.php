<?php
$err = [];
$compareResult = "";
$str1 = $str2 = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate first string
    if (isset($_POST['str1']) && !empty($_POST['str1']) && trim($_POST['str1'])) {
        $str1 = $_POST['str1'];
    } else {
        $err['str1'] = 'First string is required.';
    }

    // Validate second string
    if (isset($_POST['str2']) && !empty($_POST['str2']) && trim($_POST['str2'])) {
        $str2 = $_POST['str2'];
    } else {
        $err['str2'] = 'Second string is required.';
    }

    // If no errors, compare lengths
    if (empty($err)) {
        function compareStringLengths($a, $b) {
            return strlen($a) === strlen($b);
        }

        $isEqual = compareStringLengths($str1, $str2);
        $compareResult = $isEqual ? "True: Both strings have equal length." : "False: Strings have different lengths.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>String length comparision</title>
</head>
<body>

<h2>Compare String Lengths</h2>

<form method="post">
    <label for="str1">First String:</label>
    <input type="text" name="str1" id="str1" value="<?php echo isset($str1) ? $str1 : ''; ?>" />
    <?php echo isset($err['str1']) ? $err['str1'] : ''; ?><br><br>

    <label for="str2">Second String:</label>
    <input type="text" name="str2" id="str2" value="<?php echo isset($str2) ? $str2 : ''; ?>" />
    <?php echo isset($err['str2']) ? $err['str2'] : ''; ?><br><br>

    <input type="submit" value="Compare">
</form>

<?php
if (!empty($compareResult)) {
    echo "<h3>$compareResult</h3>";
}
?>

</body>
</html>
