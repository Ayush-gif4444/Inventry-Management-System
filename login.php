
<?php

// ==========================================
// ERROR REPORTING (TEMPORARY DEBUGGING)
// ==========================================

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
ini_set('log_errors', '1');

// ==========================================
// SESSION AND DATABASE CONNECTION
// ==========================================

session_start();

require_once __DIR__ . "/config/db.php";

// ==========================================
// REDIRECT IF ALREADY LOGGED IN
// ==========================================

if (isset($_SESSION["user_id"]) && isset($_SESSION["role"])) {

    $role = strtolower(trim($_SESSION["role"]));

    if ($role === "admin") {
        header("Location: index.php");
        exit();

    } elseif ($role === "department_head") {
        header("Location: DepartmentHead/dashboard.php");
        exit();

    } elseif ($role === "teacher" || $role === "staff") {
        header("Location: Teacher/dashboard.php");
        exit();
    }
}

// ==========================================
// LOGIN PROCESS
// ==========================================

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($email) || empty($password)) {

        $error = "Please enter both email and password.";

    } else {

        // Fetch user information and assigned role

        $sql = "SELECT
                    u.user_id,
                    u.full_name,
                    u.email,
                    u.password,
                    u.department_id,
                    u.status,
                    r.role_name
                FROM users u
                INNER JOIN roles r
                    ON u.role_id = r.role_id
                WHERE u.email = ?
                LIMIT 1";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {

            error_log("Login SQL Prepare Error: " . $conn->error);

            $error = "Unable to process your login. Please try again.";

        } else {

            $stmt->bind_param("s", $email);

            $stmt->execute();

            $result = $stmt->get_result();

            if ($result->num_rows === 1) {

                $user = $result->fetch_assoc();

                // Check account status

                if ($user["status"] !== "active") {

                    $error = "Your account is inactive. Please contact the administrator.";

                }

                // Verify password

                elseif (password_verify($password, $user["password"])) {

                    $role = strtolower(trim($user["role_name"]));

                    // Regenerate session ID

                    session_regenerate_id(true);

                    // Store user information in session

                    $_SESSION["user_id"] = $user["user_id"];
                    $_SESSION["name"] = $user["full_name"];
                    $_SESSION["email"] = $user["email"];
                    $_SESSION["role"] = $role;
                    $_SESSION["department_id"] = $user["department_id"];

                    // Redirect according to role

                    switch ($role) {

                        case "admin":

                            header("Location: index.php");
                            exit();

                        case "department_head":

                            header("Location: DepartmentHead/dashboard.php");
                            exit();

                        case "teacher":
                        case "staff":

                            header("Location: Teacher/dashboard.php");
                            exit();

                        default:

                            session_unset();
                            session_destroy();

                            $error = "Your account has an invalid role. Contact the administrator.";
                    }

                } else {

                    $error = "Incorrect email or password.";

                }

            } else {

                $error = "Incorrect email or password.";

            }

            $stmt->close();
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>STORA | Login</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: #f3f6fb;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            color: #1e293b;
        }

        .login-container {
            width: 100%;
            max-width: 1050px;
            min-height: 620px;
            background: #ffffff;
            border-radius: 18px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(15, 35, 65, 0.10);
        }

        /* LEFT SIDE */

        .login-left {
            background: linear-gradient(145deg, #102c4b, #174c77);
            padding: 55px 45px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .login-left::before {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255,255,255,0.05);
            top: -100px;
            right: -100px;
        }

        .login-left::after {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            border-radius: 50%;
            background: rgba(255,255,255,0.04);
            bottom: -100px;
            left: -100px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
            position: relative;
            z-index: 1;
        }

        .brand-icon {
            width: 46px;
            height: 46px;
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .brand h1 {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .brand span {
            display: block;
            font-size: 10px;
            letter-spacing: 1.5px;
            color: #cbdced;
            margin-top: 3px;
            font-weight: 500;
        }

        .left-content {
            position: relative;
            z-index: 1;
            margin-top: 55px;
        }

        .left-content .tag {
            display: inline-block;
            background: rgba(255,255,255,0.12);
            padding: 9px 15px;
            border-radius: 30px;
            font-size: 11px;
            letter-spacing: 1px;
            margin-bottom: 22px;
        }

        .left-content h2 {
            font-size: 37px;
            line-height: 1.3;
            margin-bottom: 18px;
            font-weight: 700;
        }

        .left-content p {
            color: #d0deec;
            font-size: 14px;
            line-height: 1.9;
            max-width: 380px;
        }

        .features {
            margin-top: 35px;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 13px;
            font-size: 13px;
            color: #e2edf7;
        }

        .feature i {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: rgba(255,255,255,0.12);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .left-footer {
            position: relative;
            z-index: 1;
            font-size: 11px;
            color: #b7cadb;
            margin-top: 50px;
        }

        /* RIGHT SIDE */

        .login-right {
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-heading {
            margin-bottom: 35px;
        }

        .login-heading .welcome {
            color: #2563a6;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 12px;
        }

        .login-heading h2 {
            font-size: 29px;
            color: #172b45;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .login-heading p {
            font-size: 13px;
            color: #8491a3;
            line-height: 1.7;
        }

        /* ERROR MESSAGE */

        .error-message {
            background: #fff1f0;
            border: 1px solid #fecaca;
            color: #b42318;
            padding: 13px 15px;
            border-radius: 9px;
            font-size: 12px;
            margin-bottom: 22px;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        /* FORM */

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #34445a;
            margin-bottom: 10px;
        }

        .input-container {
            height: 51px;
            border: 1px solid #dce3ed;
            border-radius: 9px;
            display: flex;
            align-items: center;
            padding: 0 15px;
            transition: 0.2s;
            background: #ffffff;
        }

        .input-container:focus-within {
            border-color: #2872b9;
            box-shadow: 0 0 0 3px rgba(40,114,185,0.10);
        }

        .input-container > i {
            color: #8997a8;
            font-size: 15px;
            margin-right: 12px;
        }

        .input-container input {
            width: 100%;
            border: none;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            color: #26364a;
            background: transparent;
        }

        .input-container input::placeholder {
            color: #a8b2c0;
        }

        .toggle-password {
            border: none;
            background: transparent;
            cursor: pointer;
            color: #8997a8;
            font-size: 15px;
            padding: 5px;
        }

        .toggle-password:hover {
            color: #2563a6;
        }

        /* FORM OPTIONS */

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 5px 0 25px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 11px;
            color: #718096;
        }

        .remember input {
            accent-color: #2465a0;
        }

        /* LOGIN BUTTON */

        .login-button {
            width: 100%;
            height: 51px;
            border: none;
            border-radius: 9px;
            background: #174c77;
            color: white;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.25s;
            box-shadow: 0 5px 15px rgba(23,76,119,0.18);
        }

        .login-button:hover {
            background: #103957;
            transform: translateY(-1px);
        }

        .login-button i {
            margin-left: 8px;
        }

        .security-note {
            margin-top: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            color: #91a0b1;
            font-size: 11px;
        }

        .security-note i {
            color: #29966b;
        }

        .bottom-text {
            text-align: center;
            font-size: 10px;
            color: #a0aaba;
            margin-top: 35px;
            line-height: 1.8;
        }

        /* RESPONSIVE DESIGN */

        @media (max-width: 850px) {

            .login-container {
                max-width: 520px;
                grid-template-columns: 1fr;
            }

            .login-left {
                padding: 35px;
                min-height: 320px;
            }

            .left-content {
                margin-top: 40px;
            }

            .left-content h2 {
                font-size: 28px;
            }

            .features {
                display: none;
            }

            .left-footer {
                margin-top: 35px;
            }

            .login-right {
                padding: 45px 35px;
            }
        }

        @media (max-width: 480px) {

            body {
                padding: 12px;
            }

            .login-left {
                padding: 28px 23px;
            }

            .login-right {
                padding: 38px 23px;
            }

            .left-content h2 {
                font-size: 25px;
            }

            .login-heading h2 {
                font-size: 25px;
            }
        }

    </style>

</head>

<body>

<div class="login-container">

    <!-- LEFT PANEL -->

    <div class="login-left">

        <div class="brand">

            <div class="brand-icon">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>

            <div>
                <h1>STORA</h1>
                <span>UNIVERSITY INVENTORY SYSTEM</span>
            </div>

        </div>

        <div class="left-content">

            <div class="tag">
                <i class="fa-solid fa-building-columns"></i>
                UNIVERSITY RESOURCE MANAGEMENT
            </div>

            <h2>
                Smarter Inventory.
                <br>
                Better Management.
            </h2>

            <p>
                A centralized platform to manage university resources,
                monitor inventory, coordinate departments, and simplify
                resource distribution.
            </p>

            <div class="features">

                <div class="feature">
                    <i class="fa-solid fa-boxes-stacked"></i>
                    <span>Centralized Inventory Management</span>
                </div>

                <div class="feature">
                    <i class="fa-solid fa-building"></i>
                    <span>Department-wise Resource Tracking</span>
                </div>

                <div class="feature">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>Efficient Stock Monitoring and Reporting</span>
                </div>

            </div>

        </div>

        <div class="left-footer">
            © <?php echo date("Y"); ?> STORA. All rights reserved.
        </div>

    </div>

    <!-- RIGHT PANEL -->

    <div class="login-right">

        <div class="login-heading">

            <div class="welcome">
                Welcome to STORA
            </div>

            <h2>Sign In to Your Account</h2>

            <p>
                Enter your university credentials to access your
                inventory management dashboard.
            </p>

        </div>

        <!-- ERROR MESSAGE -->

        <?php if (!empty($error)): ?>

            <div class="error-message">

                <i class="fa-solid fa-circle-exclamation"></i>

                <span>
                    <?php echo htmlspecialchars($error); ?>
                </span>

            </div>

        <?php endif; ?>

        <!-- LOGIN FORM -->

        <form method="POST" action="">

            <div class="form-group">

                <label for="email">Email Address</label>

                <div class="input-container">

                    <i class="fa-regular fa-envelope"></i>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your university email"
                        value="<?php echo htmlspecialchars($_POST["email"] ?? ""); ?>"
                        required
                        autocomplete="username"
                    >

                </div>

            </div>

            <div class="form-group">

                <label for="password">Password</label>

                <div class="input-container">

                    <i class="fa-solid fa-lock"></i>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                        autocomplete="current-password"
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        id="togglePassword"
                        aria-label="Show password"
                    >

                        <i class="fa-regular fa-eye" id="eyeIcon"></i>

                    </button>

                </div>

            </div>

            <div class="form-options">

                <label class="remember">
                    <input type="checkbox" name="remember">
                    Remember me
                </label>

            </div>

            <button type="submit" class="login-button">

                Sign In

                <i class="fa-solid fa-arrow-right"></i>

            </button>

        </form>

        <div class="security-note">

            <i class="fa-solid fa-shield-halved"></i>

            Secure access for authorized university personnel

        </div>

        <div class="bottom-text">

            STORA - University Inventory Management System

            <br>

            Manage resources. Track inventory. Stay organized.

        </div>

    </div>

</div>

<!-- SHOW / HIDE PASSWORD -->

<script>

    const togglePassword = document.getElementById("togglePassword");

    const passwordInput = document.getElementById("password");

    const eyeIcon = document.getElementById("eyeIcon");

    togglePassword.addEventListener("click", function () {

        if (passwordInput.type === "password") {

            passwordInput.type = "text";

            eyeIcon.classList.remove("fa-eye");
            eyeIcon.classList.add("fa-eye-slash");

            togglePassword.setAttribute("aria-label", "Hide password");

        } else {

            passwordInput.type = "password";

            eyeIcon.classList.remove("fa-eye-slash");
            eyeIcon.classList.add("fa-eye");

            togglePassword.setAttribute("aria-label", "Show password");

        }

    });

</script>

</body>
</html>
