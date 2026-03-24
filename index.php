<?php
require_once "includes/dbh.inc.php";

$query = "SELECT username, email FROM users";
$stmt = $pdo->query($query);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
$count = count($users);

$toasts = [
    'signup_success' => ['type' => 'success', 'icon' => '✓', 'msg' => 'Account created successfully!'],
    'signup_error' => ['type' => 'error', 'icon' => '✕', 'msg' => 'Sign up failed.'],
    'update_success' => ['type' => 'success', 'icon' => '✓', 'msg' => 'User updated successfully!'],
    'update_notfound' => ['type' => 'warning', 'icon' => '⚠', 'msg' => 'No user found with that username.'],
    'update_empty' => ['type' => 'warning', 'icon' => '⚠', 'msg' => 'Please fill in at least one field to update.'],
    'update_error' => ['type' => 'error', 'icon' => '✕', 'msg' => 'Update failed.'],
    'delete_success' => ['type' => 'success', 'icon' => '✓', 'msg' => 'User deleted successfully.'],
    'delete_notfound' => ['type' => 'warning', 'icon' => '⚠', 'msg' => 'No matching user found.'],
    'delete_error' => ['type' => 'error', 'icon' => '✕', 'msg' => 'Delete failed.'],
];

$toast = null;
if (isset($_GET['toast']) && array_key_exists($_GET['toast'], $toasts)) {
    $toast = $toasts[$_GET['toast']];
    if (!empty($_GET['msg'])) {
        $toast['msg'] .= ' — ' . htmlspecialchars($_GET['msg']);
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User System</title>
    <link rel="stylesheet" href="css/signup.css">
</head>

<body>

    <div class="page-header">
        <h1>User Management</h1>
        <p>Create · Update · Delete</p>
    </div>
    <div style="text-align:center; margin-top: 10px;">
        <button type="button" style="width: auto; padding: 13px 32px;" onclick="window.location.href='search.php'">
            Search Comments
        </button>
    </div>
    <div class="wrapper">
        <div class="card" data-index="01">
            <h2>Sign Up</h2>
            <form action="includes/formhandler.inc.php" method="post">
                <input type="text" name="username" placeholder="Username" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Create Account</button>
            </form>
        </div>

        <div class="card" data-index="02">
            <h2>Update</h2>
            <form action="includes/userUpdate.inc.php" method="post">
                <input type="text" name="username" placeholder="Username" required>
                <input type="email" name="email" placeholder="New Email">
                <input type="password" name="password" placeholder="New Password">
                <button type="submit">Update</button>
            </form>
        </div>

        <div class="card danger" data-index="03">
            <h2>Delete</h2>
            <form action="includes/userDelete.inc.php" method="post">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Delete</button>
            </form>
        </div>
    </div>

    <div class="user-list">
        <div class="user-list-header">
            <h2>All Users</h2>
            <span class="user-count"><?= $count ?> <?= $count === 1 ? 'user' : 'users' ?></span>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['username']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($toast): ?>
        <div class="toast toast--<?= $toast['type'] ?>" id="toast">
            <span class="toast__icon"><?= $toast['icon'] ?></span>
            <span class="toast__msg"><?= $toast['msg'] ?></span>
            <button class="toast__close" onclick="dismissToast()">✕</button>
            <div class="toast__progress" id="toastProgress"></div>
        </div>
    <?php endif; ?>

    <script>
        const toast = document.getElementById('toast');
        const progress = document.getElementById('toastProgress');

        function dismissToast() {
            if (!toast) return;
            toast.classList.add('toast--out');
            setTimeout(() => toast.remove(), 400);
            const url = new URL(window.location);
            url.searchParams.delete('toast');
            url.searchParams.delete('msg');
            window.history.replaceState({}, '', url);
        }

        if (toast) {
            progress.style.transition = 'width 4s linear';
            requestAnimationFrame(() => {
                requestAnimationFrame(() => { progress.style.width = '0%'; });
            });
            setTimeout(dismissToast, 4000);
        }
    </script>
</body>

</html>