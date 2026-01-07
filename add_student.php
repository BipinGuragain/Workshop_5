<?php
$error = "";
$success = "";

try {
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        // 1. Get and trim inputs
        $name   = trim($_POST["name"] ?? "");
        $email  = trim($_POST["email"] ?? "");
        $skills = trim($_POST["skills"] ?? "");

        // 2. Validation using string functions
        if (empty($name) || empty($email) || empty($skills)) {
            throw new Exception("All fields are required.");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email format.");
        }
        $skillsArray = explode(",", $skills);
        $skillsArray = array_map("trim", $skillsArray);

        $line = $name . " | " . $email . " | " . implode(", ", $skillsArray) . PHP_EOL;

        // 4. Save to students.txt
        if (!file_put_contents("students.txt", $line, FILE_APPEND)) {
            throw new Exception("Failed to save student data.");
        }

        $success = "Student information saved successfully.";
    }
} catch (Exception $e) {
    $error = $e->getMessage();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student Info</title>
</head>
<body>

<h1>Add Student Information</h1>

<?php if ($error): ?>
    <p style="color:red;"><?php echo $error; ?></p>
<?php endif; ?>

<?php if ($success): ?>
    <p style="color:green;"><?php echo $success; ?></p>
<?php endif; ?>

<!-- 1. Form -->
<form method="post" action="">
    <label>Name:</label><br>
    <input type="text" name="name"><br><br>

    <label>Email:</label><br>
    <input type="text" name="email"><br><br>

    <label>Skills:</label><br>
    <input type="text" name="skills"><br><br>

    <button type="submit">Save</button>
</form>

</body>
</html>
