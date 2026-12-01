<?php

require_once "../config/db.php";

$sql = "SELECT id, full_name, email, role, created_at
        FROM users";

$result = $conn->query($sql);

?>

<h1>Registered Users</h1>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Role</th>
    <th>Created At</th>
</tr>

<?php while ($row = $result->fetch_assoc()) { ?>

<tr>
    <td><?= htmlspecialchars($row['id']) ?></td>
    <td><?= htmlspecialchars($row['full_name']) ?></td>
    <td><?= htmlspecialchars($row['email']) ?></td>
    <td><?= htmlspecialchars($row['role']) ?></td>
    <td><?= htmlspecialchars($row['created_at']) ?></td>
</tr>

<?php } ?>

</table>