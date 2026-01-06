<?php
$err = [];
$text = "";
$result = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['text'])&&!empty($_POST['text']) && trim($_POST['text']) ) {
        $text = trim($_POST['text']);
    } else {
        $err['text'] = 'Text input is required.';
    }

    
    if (empty($err)) {
        function addIf($str) {
            // Check if string already starts with 'if'
            if (substr($str, 0, 2) === "if") {
                return $str;
            }
            return "if " . $str;
        }

        $result = "Result: " . addIf($text);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>if string modifier</title>
</head>
<body>

<h2>If String Modifier</h2>

<form method="post">
    <label for="text">Enter a String:</label>
    <input type="text" name="text" id="text" 
           value="<?php echo isset($text) ? $text : ''; ?>" />
     <?php echo isset($err['text']) ? $err['text'] : ''; ?><br />

    <input type="submit" value="Modify String">

    <?php
    if (!empty($result)) {
        echo "<h3>$result</h3>";
    }
    ?>
</form>

</body>
</html>