<?php
$err = [];
$result = "";
$arrayInput = $searchStr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate array input (comma-separated values)
    if (isset($_POST['arrayInput']) && !empty(trim($_POST['arrayInput']))) {
        $arrayInput = trim($_POST['arrayInput']);
        $arr = array_map('trim', explode(",", $arrayInput)); // convert string to array
    } else {
        $err['arrayInput'] = 'Please enter array values ';
    }

    // Validate search string
    if (isset($_POST['searchStr']) && !empty(trim($_POST['searchStr']))) {
        $searchStr = trim($_POST['searchStr']);
    } else {
        $err['searchStr'] = 'Please enter a string to search.';
    }

    // If no errors, search index
    if (empty($err)) {
        function findIndex($arr, $str) {
            foreach ($arr as $index => $value) {
                if ($value == $str) {
                    return $index; // return index if found
                }
            }
            return -1; // not found
        }

        $index = findIndex($arr, $searchStr);
        if ($index !== -1) {
            $result = "The string \"$searchStr\" is found at index: $index";
        } else {
            $result = "The string \"$searchStr\" was not found in the array.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>find the index of search string</title>
</head>
<body>

<h2>Find Index of String</h2>

<form method="post">
    <label for="arrayInput">Enter Array:</label>
    <input type="text" name="arrayInput" id="arrayInput" value="<?php echo isset($arrayInput) ? $arrayInput : ''; ?>" />
    <?php echo isset($err['arrayInput']) ? $err['arrayInput'] : ''; ?><br><br>

    <label for="searchStr">Enter String to Search:</label>
    <input type="text" name="searchStr" id="searchStr" value="<?php echo isset($searchStr) ? $searchStr : ''; ?>" />
    <?php echo isset($err['searchStr']) ? $err['searchStr'] : ''; ?><br><br>

    <input type="submit" value="Find Index">
</form>

<?php
if (!empty($result)) {
    echo "<h3>$result</h3>";
}
?>

</body>
</html>
