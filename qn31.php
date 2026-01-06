<?php
$err = [];
$username = "";
$email = "";
$dob = "";
$phone = "";
$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    if (isset($_POST['username'])&&!empty($_POST['username']) && trim($_POST['username'])) {
        $username = $_POST['username'];
        if (strlen($username) < 8) {
            $err['username'] = "Error: Username must be at least 8 characters.";
        }
    } else {
        $err['username'] = "Error: Please enter a username.";
    }

    if (isset($_POST['email'])&&!empty($_POST['email']) && trim($_POST['email'])) {
        $email = $_POST['email'];
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $err['email'] = "Error: Please enter a valid email address.";
        }
    } else {
        $err['email'] = "Error: Please enter your email.";
    }

    if (isset($_POST['dob'])&&!empty($_POST['dob']) && trim($_POST['dob'])) {
        $dob = $_POST['dob'];
        $dobCheck = DateTime::createFromFormat('Y-m-d', $dob);
        if (!$dobCheck || $dobCheck->format('Y-m-d') !== $dob) {
            $err['dob'] = "Error: Please enter a valid date of birth.";
        }
    } else {
        $err['dob'] = "Error: Please enter your date of birth.";
    }

    if (isset($_POST['phone'])&&!empty($_POST['phone']) && trim($_POST['phone'])) {
        $phone = $_POST['phone'];
        if (!ctype_digit($phone) || strlen($phone) != 10) {
            $err['phone'] = "Error: Phone number must be exactly 10 digits.";
        }
    } else {
        $err['phone'] = "Error: Please enter your phone number.";
    }

  
    if (empty($err)) {
        $result = "User registered successfully!<br>
                   Username: $username <br>
                   Email: $email <br>
                   DOB: $dob <br>
                   Phone: $phone";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration Form</title>
</head>
<body>

<h2>User Registration Form</h2>

<form method="post">
                <label for="username">Username:</label>
                <input type="text" name="username" id="username" value="<?php echo isset($username) ? $username : ''; ?>" />
                <?php echo isset($err['username']) ? $err['username'] : ''; ?>
            <br />
                <label for="email">Email:</label>
                <input type="text" name="email" id="email" value="<?php echo isset($email) ? $email : ''; ?>" />
                <?php echo isset($err['email']) ? $err['email'] : ''; ?>
            <br />
                <label for="dob">DOB:</label>
                <input type="date" name="dob" id="dob" value="<?php echo isset($dob) ? $dob : ''; ?>" />
                <?php echo isset($err['dob']) ? $err['dob'] : ''; ?>
            <br />
                <label for="phone">Phone:</label>
                <input type="text" name="phone" id="phone" value="<?php echo isset($phone) ? $phone : ''; ?>" />
                <?php echo isset($err['phone']) ? $err['phone'] : ''; ?>
           <br />
                <br><input type="submit" value="Register">
         
</form>

<?php
if (!empty($result)) {
    echo "<h3>$result</h3>";
}
?>

</body>
</html>
