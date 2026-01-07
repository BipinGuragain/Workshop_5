<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!isset($_FILES["file"])) {
        $message = "No file selected.";
    } else {

        $uploadDir = __DIR__ . "/uploads/";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $file = $_FILES["file"];

        if ($file["error"] !== 0) {
            $message = "Upload error.";
        } elseif ($file["size"] > 2097152) {
            $message = "File too large (max 2MB).";
        } else {

            $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
            $allowed = ["pdf", "jpg", "jpeg", "png"];

            if (!in_array($ext, $allowed)) {
                $message = "Invalid file format.";
            } else {

                $base = strtolower(pathinfo($file["name"], PATHINFO_FILENAME));
                $base = preg_replace("/[^a-z0-9]/", "", $base);
                $newName = substr($base, 0, 10) . "_" . time() . "." . $ext;

                $target = $uploadDir . $newName;

                if (move_uploaded_file($file["tmp_name"], $target)) {
                    $message = "File uploaded successfully.";
                } else {
                    $message = "Failed to move file.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Portfolio</title>
</head>
<body>

<h1>Upload Portfolio file Here:</h1>

<?php if ($message): ?>
<p><?php echo $message; ?></p>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <input type="file" name="file" required><br><br>
    <button type="submit">Upload</button>
</form>

</body>
</html>
