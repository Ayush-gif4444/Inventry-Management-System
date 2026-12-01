
<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

require_once "config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT id, full_name, email, password, role
         FROM users
         WHERE email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == 'admin') {
                header("Location: admin/manage_users.php");
            }
            elseif ($user['role'] == 'staff') {
                header("Location: staff/dashboard.php");
            }
            else {
                header("Location: student/dashboard.php");
            }

            exit();

        } else {
            $error = "Incorrect password!";
        }

    } else {
        $error = "User not found!";
    }

    $stmt->close();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>UniStock Login</title>

    <!-- Font Awesome Icons -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

    <style>

        body {
            font-family: Arial, sans-serif;
        }

        .password-container {
            position: relative;
            display: inline-block;
        }

        .password-container input {
            padding-right: 35px;
        }

        .toggle-password {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            cursor: pointer;
            color: #555;
            font-size: 16px;
        }

        .toggle-password:hover {
            color: #000;
        }

    </style>

</head>

<body>

    <h1>UniStock Login</h1>

    <?php if ($error != "") { ?>

        <p style="color:red;">
            <?php echo htmlspecialchars($error); ?>
        </p>

    <?php } ?>

    <form method="POST">

        <label>Email:</label>
        <br>

        <input
            type="email"
            name="email"
            placeholder="Enter email"
            required
        >

        <br><br>

        <label>Password:</label>
        <br>

        <div class="password-container">

            <input
                type="password"
                name="password"
                id="password"
                placeholder="Enter password"
                required
            >

            <button
                type="button"
                class="toggle-password"
                onclick="togglePassword()"
                aria-label="Show password"
            >
                <i class="fa-regular fa-eye" id="eyeIcon"></i>
            </button>

        </div>

        <br><br>

        <button type="submit">Login</button>

    </form>


    <!-- Show / Hide Password JavaScript -->

    <script>

        function togglePassword() {

            const password = document.getElementById("password");
            const eyeIcon = document.getElementById("eyeIcon");
            const toggleButton = document.querySelector(".toggle-password");

            if (password.type === "password") {

                password.type = "text";

                eyeIcon.classList.remove("fa-eye");
                eyeIcon.classList.add("fa-eye-slash");

                toggleButton.setAttribute("aria-label", "Hide password");

            } else {

                password.type = "password";

                eyeIcon.classList.remove("fa-eye-slash");
                eyeIcon.classList.add("fa-eye");

                toggleButton.setAttribute("aria-label", "Show password");

            }

        }

    </script>

</body>
</html>
