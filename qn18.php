<?php
$err = [];
$num = "";
$result = "";

// Validation
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['num']) && trim($_POST['num']) !== '') {
        $num = intval($_POST['num']);
    } else {
        $err['num'] = 'Number is required.';
    }

    if (empty($err)) {
        function diff51($n) {
            $diff = abs($n - 51);
            return ($n > 51) ? 3 * $diff : $diff;
        }

        $value = diff51($num);
        $result = "Result: $value";
    }
}
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diffrence Calculator</title>
</head>
<body>

<h2>Difference Calculator</h2>

<form method="post">
    <label for="num">Enter a Number:</label>
    <input type="number" name="num" id="num" 
           value="<?php echo isset($num) ? $num : ''; ?>" />
    <?php echo isset($err['num']) ? "{$err['num']}" : ''; ?>
    <br><br>

    <input type="submit" value="Calculate">

    <?php
    if (!empty($result)) {
        echo "<h3>$result</h3>";
    }
    ?>
</form>

</body>
</html>