<?php
$err = [];
$marksheet = "";

// Define subjects with full marks
$subjects = [
    'English' => 100,
    'Math' => 100,
    'Science' => 100,
    'Computer' => 100,
    'Nepali' => 100
];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Validate student name
    if (isset($_POST['name']) && !empty(trim($_POST['name']))) {
        $name = trim($_POST['name']);
    } else {
        $err['name'] = "Enter student name";
    }

    // Validate roll number
    if (isset($_POST['roll']) && !empty(trim($_POST['roll']))) {
        $roll = trim($_POST['roll']);
    } else {
        $err['roll'] = "Enter roll number";
    }

    // Validate marks and calculate total
    $marks = [];
    $totalObtained = 0;
    $totalFullMarks = array_sum($subjects);

    foreach ($subjects as $sub => $fullMark) {
        if (isset($_POST[$sub]) && $_POST[$sub] !== '' && is_numeric($_POST[$sub])) {
            $marks[$sub] = (int) $_POST[$sub];
            $totalObtained += $marks[$sub];
        } else {
            $err[$sub] = "Enter valid marks for $sub";
        }
    }

    // Calculate percentage and result
    if (count($err) == 0) {
        $percentage = ($totalObtained / $totalFullMarks) * 100;
        $result = ($percentage >= 40) ? "Pass" : "Fail";

        // Assign grade based on TU standards
        if ($percentage >= 80) $grade = "A+";
        elseif ($percentage >= 70) $grade = "A";
        elseif ($percentage >= 60) $grade = "B+";
        elseif ($percentage >= 50) $grade = "B";
        elseif ($percentage >= 40) $grade = "C";
        else $grade = "F";

        // Prepare marksheet HTML
        $marksheet = "<h2>Tribhuvan University Mark Sheet</h2>
        <table border='1' cellpadding='5' cellspacing='0'>
            <tr><th colspan='2'>Student Info</th></tr>
            <tr><td>Name</td><td>$name</td></tr>
            <tr><td>Roll No</td><td>$roll</td></tr>
        </table>
        <br>
        <table border='1' cellpadding='5' cellspacing='0'>
            <tr>
                <th>Subject</th>
                <th>Full Marks</th>
                <th>Obtained Marks</th>
            </tr>";

        foreach ($subjects as $sub => $fullMark) {
            $marksheet .= "<tr>
                <td>$sub</td>
                <td>$fullMark</td>
                <td>{$marks[$sub]}</td>
            </tr>";
        }

        $marksheet .= "<tr><th>Total</th><th>$totalFullMarks</th><th>$totalObtained</th></tr>";
        $marksheet .= "<tr><th colspan='2'>Percentage</th><th>".number_format($percentage,2)."%</th></tr>";
        $marksheet .= "<tr><th colspan='2'>Grade</th><th>$grade</th></tr>";
        $marksheet .= "<tr><th colspan='2'>Result</th><th>$result</th></tr>";
        $marksheet .= "</table>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TU Mark Sheet Generator</title>
</head>
<body>
<h1>Enter Student Marks</h1>
<form method="post">
    <label>Name</label>
    <input type="text" name="name" value="<?php echo isset($name) ? $name : ''; ?>">
    <?php echo isset($err['name']) ? $err['name'] : ''; ?><br><br>

    <label>Roll No</label>
    <input type="text" name="roll" value="<?php echo isset($roll) ? $roll : ''; ?>">
    <?php echo isset($err['roll']) ? $err['roll'] : ''; ?><br><br>

    <?php foreach ($subjects as $sub => $fullMark): ?>
        <label><?php echo $sub; ?> (Full Marks: <?php echo $fullMark; ?>)</label>
        <input type="number" name="<?php echo $sub; ?>" value="<?php echo isset($_POST[$sub]) ? $_POST[$sub] : ''; ?>">
        <?php echo isset($err[$sub]) ? $err[$sub] : ''; ?><br><br>
    <?php endforeach; ?>

    <input type="submit" value="Generate Mark Sheet">
</form>

<?php
if (!empty($marksheet)) {
    echo $marksheet;
}
?>
</body>
</html>
