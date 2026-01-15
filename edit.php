<?php
include "db.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$result = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
$user = mysqli_fetch_assoc($result);

if (!$user) {
    header('Location: index.php');
    exit;
}

$errors = [];
if (isset($_POST['update'])) {
        $name  = trim($_POST['name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);

        if ($name === '') {
            $errors[] = 'Name is required.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'A valid email is required.';
        }
        if ($phone !== '' && !preg_match('/^[0-9+\-\s()]{7,30}$/', $phone)) {
            $errors[] = 'Phone number is invalid. Use digits, +, -, spaces or parentheses.';
        }

        // Check duplicates excluding current id
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE (name = ? OR email = ?) AND id != ?");
        mysqli_stmt_bind_param($stmt, "ssi", $name, $email, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors[] = 'Name or email already exists.';
        }
        mysqli_stmt_close($stmt);

        if (empty($errors)) {
            $stmt = mysqli_prepare($conn, "UPDATE users SET name=?, email=?, phone=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "sssi", $name, $email, $phone, $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            header("Location: index.php");
            exit;
        }
} 
?>

<?php include 'header.php'; ?>

    <div class="card">
        <h2>Edit User</h2>
        <?php if (!empty($errors)) { echo '<div class="errors"><ul>'; foreach ($errors as $e) { echo '<li>'.htmlspecialchars($e).'</li>'; } echo '</ul></div>'; } ?>
        <form method="POST">
            <div class="form-row">
                <input type="text" name="name" value="<?= htmlspecialchars(isset($name) ? $name : $user['name']) ?>" required>
                <input type="email" name="email" value="<?= htmlspecialchars(isset($email) ? $email : $user['email']) ?>" required>
                <input type="tel" name="phone" value="<?= htmlspecialchars(isset($phone) ? $phone : ($user['phone'] ?? '')) ?>" placeholder="Phone (optional)">
                <button name="update">Update</button>
                <a class="secondary" href="index.php" style="align-self:center;margin-left:8px;">Cancel</a>
            </div>
        </form>
    </div>

<?php include 'footer.php'; ?>
