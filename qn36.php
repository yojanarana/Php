<?php
$err = [];
$annualIncome = "";
$maritalStatus = "";
$gender = "";
$taxResult = "";

// Form submission handling
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validate Annual Income
    if (isset($_POST['annualIncome']) && !empty(trim($_POST['annualIncome']))) {
        if (is_numeric($_POST['annualIncome'])) {
            $annualIncome = floatval($_POST['annualIncome']);
        } else {
            $err['annualIncome'] = "Annual income must be a number.";
        }
    } else {
        $err['annualIncome'] = "Annual income is required.";
    }

    // Validate Marital Status
    if (isset($_POST['maritalStatus']) && in_array($_POST['maritalStatus'], ['married','unmarried'])) {
        $maritalStatus = $_POST['maritalStatus'];
    } else {
        $err['maritalStatus'] = "Select marital status.";
    }

    // Validate Gender
    if (isset($_POST['gender']) && in_array($_POST['gender'], ['male','female'])) {
        $gender = $_POST['gender'];
    } else {
        $err['gender'] = "Select gender.";
    }

    // Calculate tax if no errors
    if (empty($err)) {

        function calculateTax($income, $status, $gender) {
            $tax = 0;

            if ($status == 'married') {
                if ($income <= 450000) {
                    $tax = $income * 0.01;
                } elseif ($income <= 550000) {
                    $tax = 450000 * 0.01 + ($income - 450000) * 0.10;
                } elseif ($income <= 750000) {
                    $tax = 450000 * 0.01 + 100000 * 0.10 + ($income - 550000) * 0.20;
                } elseif ($income <= 1300000) {
                    $tax = 450000 * 0.01 + 100000 * 0.10 + 200000 * 0.20 + ($income - 750000) * 0.30;
                } else {
                    $tax = 450000 * 0.01 + 100000 * 0.10 + 200000 * 0.20 + 550000 * 0.30 + ($income - 1300000) * 0.35;
                }
            } else { // unmarried
                if ($income <= 400000) {
                    $tax = $income * 0.01;
                } elseif ($income <= 500000) {
                    $tax = 400000 * 0.01 + ($income - 400000) * 0.10;
                } elseif ($income <= 750000) {
                    $tax = 400000 * 0.01 + 100000 * 0.10 + ($income - 500000) * 0.20;
                } elseif ($income <= 1300000) {
                    $tax = 400000 * 0.01 + 100000 * 0.10 + 250000 * 0.20 + ($income - 750000) * 0.30;
                } else {
                    $tax = 400000 * 0.01 + 100000 * 0.10 + 250000 * 0.20 + 550000 * 0.30 + ($income - 1300000) * 0.35;
                }
            }

            // Female tax discount 10%
            if ($gender == 'female') {
                $tax *= 0.90;
            }

            return $tax;
        }

        $taxAmount = calculateTax($annualIncome, $maritalStatus, $gender);
        $taxResult = "Calculated Tax: Rs. " . number_format($taxAmount, 2);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Income Tax Calculator</title>
</head>
<body>
<h2>Income Tax Calculator</h2>

<form method="post">
    <label for="annualIncome">Annual Income:</label>
    <input type="text" name="annualIncome" id="annualIncome" value="<?php echo isset($annualIncome) ? $annualIncome : ''; ?>" />
    <?php echo isset($err['annualIncome']) ? $err['annualIncome'] : ''; ?><br><br>

    <label>Marital Status:</label>
    <select name="maritalStatus">
        <option value="">Select</option>
        <option value="married" <?php echo (isset($maritalStatus) && $maritalStatus=='married') ? 'selected' : ''; ?>>Married</option>
        <option value="unmarried" <?php echo (isset($maritalStatus) && $maritalStatus=='unmarried') ? 'selected' : ''; ?>>Un-married</option>
    </select>
    <?php echo isset($err['maritalStatus']) ? $err['maritalStatus'] : ''; ?><br><br>

    <label>Gender:</label>
    <select name="gender">
        <option value="">Select</option>
        <option value="male" <?php echo (isset($gender) && $gender=='male') ? 'selected' : ''; ?>>Male</option>
        <option value="female" <?php echo (isset($gender) && $gender=='female') ? 'selected' : ''; ?>>Female</option>
    </select>
    <?php echo isset($err['gender']) ? $err['gender'] : ''; ?><br><br>

    <input type="submit" value="Calculate Tax">
</form>

<?php
if (!empty($taxResult)) {
    echo "<h3>$taxResult</h3>";
}
?>

</body>
</html>
