
<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

require_once "auth.php";
require_once "../config/db.php";

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$message = "";
$error = "";

// ADD USER
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        die("Invalid request.");
    }

    $action = $_POST["action"] ?? "";

    if ($action === "add") {

        $name = trim($_POST["full_name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";
        $role = $_POST["role"] ?? "";

        if (
            $name === "" ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($password) < 8 ||
            !in_array($role, ["admin", "staff", "student"], true)
        ) {
            $error = "Please enter valid user details. Password must have at least 8 characters.";

        } else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users (full_name, email, password, role)
                 VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param("ssss", $name, $email, $hashed_password, $role);

            if ($stmt->execute()) {
                header("Location: manage_users.php?status=added");
                exit();
            } else {
                $error = $stmt->errno === 1062
                    ? "Email already exists."
                    : "Unable to add user.";
            }

            $stmt->close();
        }
    }

    // UPDATE USER
    if ($action === "edit") {

        $id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);
        $name = trim($_POST["full_name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $role = $_POST["role"] ?? "";
        $password = $_POST["password"] ?? "";

        if (
            !$id ||
            $name === "" ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            !in_array($role, ["admin", "staff", "student"], true) ||
            ($password !== "" && strlen($password) < 8)
        ) {
            $error = "Invalid user information.";

        } else {

            // Prevent changing your own admin role
            if ($id === (int)$_SESSION["user_id"]) {
                $role = "admin";
            }

            if ($password !== "") {

                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $conn->prepare(
                    "UPDATE users
                     SET full_name=?, email=?, role=?, password=?
                     WHERE id=?"
                );

                $stmt->bind_param("ssssi", $name, $email, $role, $hashed_password, $id);

            } else {

                $stmt = $conn->prepare(
                    "UPDATE users
                     SET full_name=?, email=?, role=?
                     WHERE id=?"
                );

                $stmt->bind_param("sssi", $name, $email, $role, $id);
            }

            if ($stmt->execute()) {
                header("Location: manage_users.php?status=updated");
                exit();
            } else {
                $error = $stmt->errno === 1062
                    ? "Email already exists."
                    : "Unable to update user.";
            }

            $stmt->close();
        }
    }

    // DELETE USER
    if ($action === "delete") {

        $id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);

        if (!$id || $id === (int)$_SESSION["user_id"]) {
            $error = "Invalid request. You cannot delete your own account.";

        } else {

            $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
            $stmt->bind_param("i", $id);

            if ($stmt->execute()) {
                header("Location: manage_users.php?status=deleted");
                exit();
            } else {
                $error = "Unable to delete user.";
            }

            $stmt->close();
        }
    }
}

// EDIT MODE
$edit_user = null;

if (isset($_GET["edit"])) {

    $edit_id = filter_var($_GET["edit"], FILTER_VALIDATE_INT);

    if ($edit_id) {

        $stmt = $conn->prepare(
            "SELECT id, full_name, email, role
             FROM users WHERE id=?"
        );

        $stmt->bind_param("i", $edit_id);
        $stmt->execute();

        $edit_user = $stmt->get_result()->fetch_assoc();

        $stmt->close();
    }
}

// FETCH USERS
$result = $conn->query(
    "SELECT id, full_name, email, role, created_at
     FROM users ORDER BY id DESC"
);

$total_users = $result->num_rows;

$status = $_GET["status"] ?? "";

?>

<!DOCTYPE html>
<html>
<head>

    <title>Manage Users - UniStock</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        h1 {
            color: #1e293b;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .stats {
            font-size: 18px;
            font-weight: bold;
            color: #2563eb;
        }

        input, select {
            width: 100%;
            padding: 11px;
            margin: 8px 0 15px;
            box-sizing: border-box;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        button, .btn {
            padding: 10px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .primary {
            background: #2563eb;
            color: white;
        }

        .edit {
            background: #e0e7ff;
            color: #1d4ed8;
        }

        .delete {
            background: #fee2e2;
            color: #dc2626;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #1e293b;
            color: white;
        }

        .success {
            color: green;
            margin-bottom: 15px;
        }

        .error {
            color: red;
            margin-bottom: 15px;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

    </style>

</head>

<body>

<div class="container">

    <h1>Manage Users</h1>

    <p>Welcome, <?php echo e($_SESSION["user_id"]); ?></p>

    <div class="card">

        <h2>Total Registered Users</h2>

        <div class="stats">
            <?php echo $total_users; ?> Users
        </div>

    </div>

    <?php if ($status === "added") { ?>
        <p class="success">User added successfully!</p>
    <?php } ?>

    <?php if ($status === "updated") { ?>
        <p class="success">User updated successfully!</p>
    <?php } ?>

    <?php if ($status === "deleted") { ?>
        <p class="success">User deleted successfully!</p>
    <?php } ?>

    <?php if ($error !== "") { ?>
        <p class="error"><?php echo e($error); ?></p>
    <?php } ?>

    <div class="card">

        <h2><?php echo $edit_user ? "Edit User" : "Add New User"; ?></h2>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?php echo e($_SESSION["csrf_token"]); ?>">

            <input type="hidden" name="action"
                   value="<?php echo $edit_user ? "edit" : "add"; ?>">

            <?php if ($edit_user) { ?>
                <input type="hidden" name="id"
                       value="<?php echo (int)$edit_user["id"]; ?>">
            <?php } ?>

            <label>Full Name</label>

            <input type="text" name="full_name"
                   value="<?php echo e($edit_user["full_name"] ?? ""); ?>"
                   required>

            <label>Email Address</label>

            <input type="email" name="email"
                   value="<?php echo e($edit_user["email"] ?? ""); ?>"
                   required>

            <label>
                <?php echo $edit_user ? "New Password (leave blank to keep current)" : "Password"; ?>
            </label>

            <input type="password" name="password"
                   <?php echo $edit_user ? "" : "required"; ?>
                   minlength="8">

            <label>User Role</label>

            <select name="role" required>

                <option value="student"
                    <?php if (($edit_user["role"] ?? "") === "student") echo "selected"; ?>>
                    Student
                </option>

                <option value="staff"
                    <?php if (($edit_user["role"] ?? "") === "staff") echo "selected"; ?>>
                    Staff
                </option>

                <option value="admin"
                    <?php if (($edit_user["role"] ?? "") === "admin") echo "selected"; ?>>
                    Admin
                </option>

            </select>

            <button type="submit" class="primary">
                <?php echo $edit_user ? "Update User" : "Add User"; ?>
            </button>

            <?php if ($edit_user) { ?>
                <a href="manage_users.php" class="btn edit">Cancel</a>
            <?php } ?>

        </form>

    </div>

    <div class="card">

        <h2>All Registered Users</h2>

        <table>

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>

            <?php if ($total_users > 0) { ?>

                <?php while ($row = $result->fetch_assoc()) { ?>

                    <tr>

                        <td><?php echo (int)$row["id"]; ?></td>

                        <td><?php echo e($row["full_name"]); ?></td>

                        <td><?php echo e($row["email"]); ?></td>

                        <td><?php echo e(ucfirst($row["role"])); ?></td>

                        <td><?php echo e($row["created_at"]); ?></td>

                        <td>

                            <div class="actions">

                                <a class="btn edit"
                                   href="manage_users.php?edit=<?php echo (int)$row["id"]; ?>">
                                    Edit
                                </a>

                                <?php if ((int)$row["id"] !== (int)$_SESSION["user_id"]) { ?>

                                    <form method="POST"
                                          onsubmit="return confirm('Delete this user?');">

                                        <input type="hidden" name="csrf_token"
                                               value="<?php echo e($_SESSION["csrf_token"]); ?>">

                                        <input type="hidden" name="action" value="delete">

                                        <input type="hidden" name="id"
                                               value="<?php echo (int)$row["id"]; ?>">

                                        <button type="submit" class="delete">
                                            Delete
                                        </button>

                                    </form>

                                <?php } ?>

                            </div>

                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="6">No users found.</td>
                </tr>

            <?php } ?>

        </table>

    </div>

    <a href="dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>
