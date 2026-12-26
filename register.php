 <?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    try {
        // XAMPP default login. For your own computer only.
        $conn = new mysqli("localhost", "root", "", "college");

        $name     = trim($_POST["name"] ?? "");
        $usn      = strtoupper(trim($_POST["usn"] ?? ""));
        $email    = trim($_POST["email"] ?? "");
        $branch   = $_POST["branch"] ?? "";
        $semester = $_POST["semester"] ?? "";

        if ($name === "" || $usn === "" || $branch === "" || $semester === ""
            || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "Please fill in all fields correctly.";
        } else {
            $stmt = $conn->prepare(
                "INSERT INTO students (name, usn, email, branch, semester) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $name, $usn, $email, $branch, $semester);
            $stmt->execute();
            $message = "Registration successful!";
        }
    } catch (mysqli_sql_exception $e) {
        $message = $e->getCode() === 1062
            ? "This USN is already registered."
            : "Database error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Student Registration Form</title>
<style>
  body { font-family: Arial, sans-serif; background:#f2f4f8; padding:24px; }
  form { max-width:380px; margin:auto; background:#fff; padding:24px; border-radius:8px; }
  h2, p { text-align:center; }
  label { display:block; margin-top:12px; }
  input, select, button { width:100%; box-sizing:border-box; padding:10px; margin-top:4px; }
  button { margin-top:20px; background:#1f6feb; color:#fff; border:0; border-radius:4px; }
</style>
</head>
<body>
<form method="post" action="register.php">
  <h2>Student Registration Form</h2>
  <label>Student Name <input type="text" name="name" required></label>
  <label>USN <input type="text" name="usn" required></label>
  <label>Email <input type="email" name="email" required></label>
  <label>Branch
    <select name="branch" required>
      <option value="">Select</option>
      <option>CSE</option><option>ISE</option><option>ECE</option><option>AIML</option>
    </select>
  </label>
  <label>Semester
    <select name="semester" required>
      <option value="">Select</option>
      <option>1st Semester</option><option>2nd Semester</option>
      <option>3rd Semester</option><option>4th Semester</option>
    </select>
  </label>
  <button type="submit">Register</button>
  <p><?= htmlspecialchars($message) ?></p>
</form>
</body>
</html>