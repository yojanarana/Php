<?php
$err = [];
$principal = "";
$rate = "";
$time = "";
$siResult = "";

// Validation
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validate Principal
    if (isset($_POST['principal']) && !empty($_POST['principal']) && trim($_POST['principal'])) {
        if (is_numeric($_POST['principal'])) {
            $principal = floatval($_POST['principal']);
        } else {
            $err['principal'] = "Principal must be a number.";
        }
    } else {
        $err['principal'] = "Principal is required.";
    }

    // Validate Rate
    if (isset($_POST['rate']) && !empty($_POST['rate']) && trim($_POST['rate'])) {
        if (is_numeric($_POST['rate'])) {
            $rate = floatval($_POST['rate']);
        } else {
            $err['rate'] = "Rate must be a number.";
        }
    } else {
        $err['rate'] = "Rate is required.";
    }

    // Validate Time
    if (isset($_POST['time']) && !empty($_POST['time']) && trim($_POST['time'])) {
        if (is_numeric($_POST['time'])) {
            $time = floatval($_POST['time']);
        } else {
            $err['time'] = "Time must be a number.";
        }
    } else {
        $err['time'] = "Time is required.";
    }

    // If no validation errors, compute Simple Interest
    if (empty($err)) {
        function calculateSI($p, $r, $t) {
            return ($p * $r * $t) / 100;
        }

        $si = calculateSI($principal, $rate, $time);
        $siResult = "The Simple Interest is: $si";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Simple Interest Calculator</title>
</head>
<body>

<h2>Simple Interest Calculator</h2>

<form method="post">
    <label for="principal">Principal Amount:</label>
    <input type="text" name="principal" id="principal" value="<?php echo isset($principal) ? $principal : ''; ?>" />
    <?php echo isset($err['principal']) ? $err['principal'] : ''; ?><br><br>

    <label for="rate">Rate of Interest (%):</label>
    <input type="text" name="rate" id="rate" value="<?php echo isset($rate) ? $rate : ''; ?>" />
    <?php echo isset($err['rate']) ? $err['rate'] : ''; ?><br><br>

    <label for="time">Time (in years):</label>
    <input type="text" name="time" id="time" value="<?php echo isset($time) ? $time : ''; ?>" />
    <?php echo isset($err['time']) ? $err['time'] : ''; ?><br><br>

    <input type="submit" value="Calculate SI">

    <?php
    if (!empty($siResult)) {
        echo "<h3>$siResult</h3>";
    }
    ?>
</form>

</body>
</html>
