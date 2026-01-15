<?php
include "db.php";

// Insert Data
$errors = [];
if (isset($_POST['save'])) {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    if ($name === '') {
        $errors[] = 'Name is required.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email is required.';
    }
    // Phone is optional, but validate format if provided
    if ($phone !== '' && !preg_match('/^[0-9+\-\s()]{7,30}$/', $phone)) {
        $errors[] = 'Phone number is invalid. Use digits, +, -, spaces or parentheses.';
    }

    // Check for duplicate name or email
    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE name = ? OR email = ?");
    mysqli_stmt_bind_param($stmt, "ss", $name, $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) > 0) {
        $errors[] = 'Name or email already exists.';
    }
    mysqli_stmt_close($stmt);

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, phone) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $phone);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        header("Location: index.php");
        exit;
    }
}
?>

<?php include 'header.php'; ?>

<?php
    $cntRes = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
    $cntRow = mysqli_fetch_assoc($cntRes);
    $totalUsers = isset($cntRow['total']) ? (int)$cntRow['total'] : 0;
?>

    <div class="stats">
        <div class="stat-card">
            <div class="stat-value"><?= $totalUsers ?></div>
            <div class="stat-label">Registered users</div>
        </div>
    </div>
    <div class="card">
        <h2>Add User</h2>
        <?php if (!empty($errors)) { echo '<div class="errors"><ul>'; foreach ($errors as $e) { echo '<li>'.htmlspecialchars($e).'</li>'; } echo '</ul></div>'; } ?>
        <form method="POST">
            <div class="form-row">
                <input type="text" name="name" placeholder="Name" required value="<?= isset($name) ? htmlspecialchars($name) : '' ?>">
                <input type="email" name="email" placeholder="Email" required value="<?= isset($email) ? htmlspecialchars($email) : '' ?>">
                <input type="tel" name="phone" placeholder="Phone (optional)" value="<?= isset($phone) ? htmlspecialchars($phone) : '' ?>">
                <button name="save">Save</button>
            </div>
        </form>
    </div>

    <div class="card">
        <h2>User List</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>

            </tr>

        <?php
        $result = mysqli_query($conn, "SELECT * FROM users");

        if (mysqli_num_rows($result) <= 0) {
            echo '<tr><td class="empty" colspan="4">No users found.</td></tr>';
        }

        while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['phone'] ?? '') ?></td>
            <td class="actions">
                <a class="edit" href="edit.php?id=<?= $row['id'] ?>">Edit</a>
                <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this user?')">Delete</a>
            </td>
        </tr>
        <?php } ?>

        </table>
    </div>

<?php include 'footer.php'; ?>
