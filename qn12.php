<?php
$err = [];
$result = "";
$inputStr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate input string
    if (isset($_POST['inputStr']) && !empty(trim($_POST['inputStr']))) {
        $inputStr = $_POST['inputStr'];
    } else {
        $err['inputStr'] = 'Please enter a string.';
    }

    // If no errors, call recursive function
    if (empty($err)) {
        function recursiveStrLen($str) {
            // Base case: if string is empty
            if ($str == "") {
                return 0;
            }
            // Recursive step: 1 + length of rest of string
            return 1 + recursiveStrLen(substr($str, 1));
        }

        $length = recursiveStrLen($inputStr);
        $result = "The length of the string \"$inputStr\" is: $length";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recursive String length</title>
</head>
<body>

<h2>Find String Length </h2>

<form method="post">
    <label for="inputStr">Enter a String:</label>
    <input type="text" name="inputStr" id="inputStr" value="<?php echo isset($inputStr) ? $inputStr : ''; ?>" />
    <?php echo isset($err['inputStr']) ? $err['inputStr'] : ''; ?><br><br>

    <input type="submit" value="Find Length">
</form>

<?php
if (!empty($result)) {
    echo "<h3>$result</h3>";
}
?>

</body>
</html>