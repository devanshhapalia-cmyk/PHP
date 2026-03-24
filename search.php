<?php
$result = null;
$error = null;
$userSearch = '';

try {
    require_once "includes/dbh.inc.php";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $userSearch = trim($_POST["userSearch"]);
    }

    if (empty($userSearch)) {
        // Show all records (on page load or empty search)
        $query = "SELECT username, comment_text, created_at FROM comments";
        $stmt = $pdo->prepare($query);
        $stmt->execute();
    } else {
        // Filter by username
        $searchParam = '%' . $userSearch . '%';
        $query = "SELECT username, comment_text, created_at FROM comments WHERE username LIKE :userSearch";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':userSearch', $searchParam);
        $stmt->execute();
    }

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    header("Location: index.php?toast=signup_error&msg=" . urlencode($e->getMessage()));
    die();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Comments</title>
    <link rel="stylesheet" href="css/signup.css">
</head>

<body>

    <div class="page-header">
        <h1>Search Comments</h1>
        <p>Find comments by username</p>
        <button type="button" style="width: auto; padding: 10px 28px; margin-top: 16px;"
            onclick="window.location.href='index.php'">
            ← Back
        </button>
    </div>

    <div class="wrapper">
        <div class="card" data-index="01">
            <h2>Search</h2>
            <form action="search.php" method="post">
                <input type="text" name="userSearch" placeholder="Search..."
                    value="<?= htmlspecialchars($userSearch) ?>">
                <button type="submit">Search</button>
            </form>
        </div>
    </div>

    <div class="user-list">
        <div class="user-list-header">
            <h2>Results</h2>
            <?php if ($result !== null): ?>
                <span class="user-count">
                    <?= count($result) ?> <?= count($result) === 1 ? 'comment' : 'comments' ?>
                </span>
            <?php endif; ?>
        </div>

        <?php if ($error): ?>
            <p style="color: var(--text-muted); font-size: 13px; padding: 16px 0;">
                ⚠ <?= htmlspecialchars($error) ?>
            </p>

        <?php elseif ($result !== null && count($result) === 0): ?>
            <p style="color: var(--text-muted); font-size: 13px; padding: 16px 0;">
                No comments found for that username.
            </p>

        <?php elseif ($result !== null): ?>
            <table>
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Comment</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($result as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td><?= htmlspecialchars($row['comment_text']) ?></td>
                            <td><?= htmlspecialchars($row['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

</body>

</html>