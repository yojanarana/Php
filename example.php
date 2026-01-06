<?php
$err = [];
$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_FILES['profile']) && !empty($_FILES['profile']['name']) && trim($_FILES['profile']['name'])) {
        
        // File details
        $fileTmp  = $_FILES["profile"]["tmp_name"];
        $fileSize = $_FILES["profile"]["size"];
        $fileName = basename($_FILES["profile"]["name"]);
        $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        // Allowed extensions and mime types
        $allowedExt = ["png", "jpg", "jpeg"];
        $allowedMime = ["image/png", "image/jpeg"];

        // Validate file size (500 KB max)
        if ($fileSize > 512000) {
            $err['profile'][] = "Error: File size must be less than 500 KB.";
        }

        // Validate extension
        if (!in_array($fileType, $allowedExt)) {
            $err['profile'][] = "Error: Only PNG and JPEG files are allowed.";
        }

        // Validate MIME type
        $mimeType = mime_content_type($fileTmp);
        if (!in_array($mimeType, $allowedMime)) {
            $err['profile'][] = "Error: Invalid file format.";
        }

        // If no errors, process upload
        if (empty($err)) {
            $targetDir = "uploads/";
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0777, true);
            }

            // Generate safe unique filename
            $newFileName = uniqid("img_", true) . "." . $fileType;
            $targetFile = $targetDir . $newFileName;

            if (move_uploaded_file($fileTmp, $targetFile)) {
                $result = "✅ Success: The profile image has been uploaded as <b>" . htmlspecialchars($newFileName) . "</b>";
            } else {
                $err['profile'][] = "Error: There was a problem uploading your profile image.";
            }
        }
    } else {
        $err['profile'][] = "Error: Please select an image to upload.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Profile Image</title>
</head>
<body>

<h2>Upload Profile Image</h2>

<form method="post" enctype="multipart/form-data">
    <label for="profile">Choose Image (PNG/JPEG, max 500KB):</label>
    <input type="file" name="profile" id="profile" />
    
    <!-- Error Display -->
    <?php 
    if (!empty($err['profile'])) {
        foreach ($err['profile'] as $e) {
            echo "<p style='color:red;'>$e</p>";
        }
    }
    ?>
    <br><br>

    <input type="submit" value="Upload">
</form>

<?php
if (!empty($result)) {
    echo "<h3 style='color:green;'>$result</h3>";
}
?>

</body>
</html>
