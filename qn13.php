<?php
$err = [];
$result = "";
$base = $height = $shape = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate base
    if (isset($_POST['base']) && $_POST['base'] !== "" && is_numeric($_POST['base'])) {
        $base = (float)$_POST['base'];
    } else {
        $err['base'] = 'Please enter a valid base (decimal number).';
    }

    // Validate height
    if (isset($_POST['height']) && $_POST['height'] !== "" && is_numeric($_POST['height'])) {
        $height = (float)$_POST['height'];
    } else {
        $err['height'] = 'Please enter a valid height (decimal number).';
    }

    // Validate shape
    if (isset($_POST['shape']) && in_array($_POST['shape'], ["triangle", "parallelogram"])) {
        $shape = $_POST['shape'];
    } else {
        $err['shape'] = 'Please select a valid shape.';
    }

    // If no errors, calculate area
    if (empty($err)) {
        function calculateArea($base, $height, $shape) {
            if ($shape == "triangle") {
                return 0.5 * $base * $height;
            } elseif ($shape == "parallelogram") {
                return $base * $height;
            }
            return 0;
        }

        $area = calculateArea($base, $height, $shape);
        $result = "The area of the $shape with base = $base and height = $height is: $area";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Area Calculator</title>
</head>
<body>

<h2>Calculate Area of Shape</h2>

<form method="post">
    <label for="base">Base:</label>
    <input type="text" name="base" id="base" value="<?php echo isset($base) ? $base : ''; ?>" />
    <?php echo isset($err['base']) ? $err['base'] : ''; ?><br><br>

    <label for="height">Height:</label>
    <input type="text" name="height" id="height" value="<?php echo isset($height) ? $height : ''; ?>" />
    <?php echo isset($err['height']) ? $err['height'] : ''; ?><br><br>

    <label for="shape">Shape:</label>
    <select name="shape" id="shape">
        <option value="">--Select--</option>
        <option value="triangle" <?php if ($shape=="triangle") echo "selected"; ?>>Triangle</option>
        <option value="parallelogram" <?php if ($shape=="parallelogram") echo "selected"; ?>>Parallelogram</option>
    </select>
    <?php echo isset($err['shape']) ? $err['shape'] : ''; ?><br><br>

    <input type="submit" value="Calculate">
</form>

<?php
if (!empty($result)) {
    echo "<h3>$result</h3>";
}
?>

</body>
</html>