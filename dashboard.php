<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user's portfolios
$query = "SELECT * FROM portfolios WHERE user_id = $1 ORDER BY created_at DESC";
$result = pg_query_params($conn, $query, [$user_id]);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            background-color: #f4f4f4;
            font-family: Arial;
        }
        .dashboard-container {
            max-width: 900px;
            margin: 40px auto;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .dashboard-container h1 {
            margin-bottom: 20px;
        }
        .portfolio-item {
            padding: 15px;
            border-bottom: 1px solid #ddd;
        }
        .portfolio-item:last-child {
            border-bottom: none;
        }
        .portfolio-title {
            font-size: 18px;
            font-weight: bold;
        }
        .portfolio-actions {
            margin-top: 8px;
        }
        .portfolio-actions a {
            text-decoration: none;
            margin-right: 15px;
            color: #0056b3;
        }
        .create-btn {
            display: inline-block;
            padding: 10px 16px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .logout {
            float: right;
            color: red;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    <a href="logout.php" class="logout">Logout</a>
    <h1>Welcome to Your Dashboard</h1>
    <a href="create_portfolio.php" class="create-btn">+ Create New Portfolio</a>

    <?php if (pg_num_rows($result) > 0): ?>
        <?php while ($row = pg_fetch_assoc($result)): ?>
            <div class="portfolio-item">
                <div class="portfolio-title"><?= htmlspecialchars($row['name']) ?>'s Portfolio</div>
                <div class="portfolio-actions">
                    <a href="view_portfolio.php?id=<?= $row['id'] ?>" target="_blank">👁 View</a>
                    <a href="edit_portfolio.php?id=<?= $row['id'] ?>">✏️ Edit</a>
                    <a href="download_pdf.php?id=<?= $row['id'] ?>">📥 Download PDF</a>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No portfolios created yet.</p>
    <?php endif; ?>
</div>

</body>
</html>
