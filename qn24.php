<?php
$err = [];
$result = "";
$inputStr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate input string
    if (isset($_POST['inputStr']) && !empty ($_POST['inputStr'])&&trim($_POST['inputStr'])) {
        $inputStr = $_POST['inputStr'];
    } else {
        $err['inputStr'] = 'Please enter a string.';
    }

    // If no errors, call function
    if (empty($err)) {
        function convertLastThreeToUpper($str) {
            $len = strlen($str);
            if ($len < 3) {
                return strtoupper($str); // if less than 3, convert whole string
            }
            $front = substr($str, 0, $len - 3);     // all except last 3
            $lastThree = strtoupper(substr($str, -3)); // last 3 in uppercase
            return $front . $lastThree;
        }

        $newStr = convertLastThreeToUpper($inputStr);
        $result = "Converted string: \"$newStr\"";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>convert string</title>
</head>
<body>
    <h2>Convert Last 3 Characters to Uppercase</h2>

<form method="post">
    <label for="inputStr">Enter a String:</label>
    <input type="text" name="inputStr" id="inputStr" value="<?php echo isset($inputStr) ? $inputStr : ''; ?>" />
    <?php echo isset($err['inputStr']) ? $err['inputStr'] : ''; ?><br><br>

    <input type="submit" value="Convert">
</form>

<?php
if (!empty($result)) {
    echo "<h3>$result</h3>";
}
?>

</body>
</html>


