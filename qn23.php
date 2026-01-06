<?php
$err = [];
$result = "";
$num1 = $num2 = $num3 = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
   
 if (isset($_POST['num1'])&&!empty($_POST['num1']) && trim($_POST['num1']) ) {
        $num1 = (int)$_POST['num1'];
    } else {
        $err['num1'] = 'Please enter a valid integer for Num1.';
    }

  
    if (isset($_POST['num2'])&&!empty($_POST['num2']) && trim($_POST['num2']) )  {
        $num2 = (int)$_POST['num2'];
    } else {
        $err['num2'] = 'Please enter a valid integer for Num2.';
    }


    if (isset($_POST['num3'])&&!empty($_POST['num3']) && trim($_POST['num3']) ) {
        $num3 = (int)$_POST['num3'];
    } else {
        $err['num3'] = 'Please enter a valid integer for Num3.';
    }

  
    if (empty($err)) {
        function findLargest($a, $b, $c) {
            if ($a >= $b && $a >= $c) {
                return $a;
            } elseif ($b >= $a && $b >= $c) {
                return $b;
            } else {
                return $c;
            }
        }

        $largest = findLargest($num1, $num2, $num3);
        $result = "The largest number among $num1, $num2, and $num3 is: $largest";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Largest Number Checker</title>
</head>
<body>

<h2>Check Largest Number</h2>

<form method="post">
    <label for="num1">Num1:</label>
    <input type="text" name="num1" id="num1" value="<?php echo isset($num1) ? $num1 : ''; ?>" />
    <?php echo isset($err['num1']) ? $err['num1'] : ''; ?><br><br>

    <label for="num2">Num2:</label>
    <input type="text" name="num2" id="num2" value="<?php echo isset($num2) ? $num2 : ''; ?>" />
    <?php echo isset($err['num2']) ? $err['num2'] : ''; ?><br><br>

    <label for="num3">Num3:</label>
    <input type="text" name="num3" id="num3" value="<?php echo isset($num3) ? $num3 : ''; ?>" />
    <?php echo isset($err['num3']) ? $err['num3'] : ''; ?><br><br>

    <input type="submit" value="Check">
</form>

<?php
if (!empty($result)) {
    echo "<h3>$result</h3>";
}
?>

</body>
</html>
