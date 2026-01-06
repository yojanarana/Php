<?php
$err = [];
$checkResult = "";
$number = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate input number
    if (isset($_POST['number']) && $_POST['number'] !== "" && is_numeric($_POST['number'])) {
        $number = (int)$_POST['number'];
    } else {
        $err['number'] = 'Please enter a valid integer.';
    }

    // If no errors, check divisibility
    if (empty($err)) {
        function isDivisibleByFive($n) {
            return $n % 5 == 0;
        }

        $isDivisible = isDivisibleByFive($number);
        $checkResult = $isDivisible ? "True: $number is divisible by 5." : "False: $number is not divisible by 5.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>check if number divisible by 5</title>
</head>
<body>
    
<h2>Check if Number is Divisible by 5</h2>

<form method="post">
    <label for="number">Enter an Integer:</label>
    <input type="text" name="number" id="number" value="<?php echo isset($number) ? $number : ''; ?>" />
    <?php echo isset($err['number']) ? $err['number'] : ''; ?><br><br>

    <input type="submit" value="Check">
</form>

<?php
if (!empty($checkResult)) {
    echo "<h3>$checkResult</h3>";
}
?>
</body>
</html>