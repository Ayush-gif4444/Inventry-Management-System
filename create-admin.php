
<?php
require_once __DIR__ . '/config/db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Find the administrator role
    $roleQuery = $conn->prepare(
        "SELECT role_id FROM roles WHERE role_name = 'admin'"
    );
    $roleQuery->execute();
    $roleResult = $roleQuery->get_result();

    if ($roleResult->num_rows === 0) {
        die("Admin role not found.");
    }

    $role = $roleResult->fetch_assoc();
    $roleId = $role['role_id'];

    // Securely hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Create administrator
    $stmt = $conn->prepare(
        "INSERT INTO users
        (full_name, email, password, role_id, status)
        VALUES (?, ?, ?, ?, 'active')"
    );

    $stmt->bind_param(
        "sssi",
        $name,
        $email,
        $hashedPassword,
        $roleId
    );

    if ($stmt->execute()) {
        $message = "Administrator account created successfully!";
    } else {
        $message = "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create STORA Administrator</title>
</head>
<body>

<h2>Create First Administrator</h2>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">
    <input type="text" name="name"
           placeholder="Full Name" required>
    <br><br>

    <input type="email" name="email"
           placeholder="Email Address" required>
    <br><br>

    <input type="password" name="password"
           placeholder="Password" required>
    <br><br>

    <button type="submit">Create Administrator</button>
</form>

</body>
</html>
