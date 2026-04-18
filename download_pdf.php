<?php
session_start();
require 'db.php';
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/db.php'; // ✅ ensure this file exists


use Mpdf\Mpdf;

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    die("Unauthorized access");
}

$user_id = $_SESSION['user_id'];
$portfolio_id = $_GET['id'];

// Fetch portfolio data
$query = "SELECT * FROM portfolios WHERE id = $1 AND user_id = $2";
$result = pg_query_params($conn, $query, [$portfolio_id, $user_id]);
$portfolio = pg_fetch_assoc($result);

// Fetch related sections
$education = pg_query_params($conn, "SELECT * FROM education WHERE portfolio_id = $1", [$portfolio_id]);
$experience = pg_query_params($conn, "SELECT * FROM experience WHERE portfolio_id = $1", [$portfolio_id]);
$projects = pg_query_params($conn, "SELECT * FROM projects WHERE portfolio_id = $1", [$portfolio_id]);
$social_links = pg_query_params($conn, "SELECT * FROM social_links WHERE portfolio_id = $1", [$portfolio_id]);

// Start building HTML
ob_start();
?>

<style>
    body { font-family: Arial; }
    h1, h2, h3 { color: #333; }
    .section { margin-bottom: 20px; }
    .project, .edu, .exp { margin-bottom: 10px; }
</style>

<h1><?= htmlspecialchars($portfolio['name']) ?></h1>
<p>Email: <?= htmlspecialchars($portfolio['email']) ?> | Phone: <?= htmlspecialchars($portfolio['phone']) ?></p>
<p><?= nl2br(htmlspecialchars($portfolio['description'])) ?></p>

<div class="section">
    <h2>Social Links</h2>
    <ul>
        <?php while ($row = pg_fetch_assoc($social_links)) : ?>
            <li><strong><?= ucfirst($row['platform']) ?>:</strong> <?= htmlspecialchars($row['url']) ?></li>
        <?php endwhile; ?>
    </ul>
</div>

<div class="section">
    <h2>Experience</h2>
    <?php while ($row = pg_fetch_assoc($experience)) : ?>
        <div class="exp">
            <strong><?= htmlspecialchars($row['position']) ?></strong> (<?= htmlspecialchars($row['duration']) ?>)<br>
            <?= nl2br(htmlspecialchars($row['description'])) ?>
        </div>
    <?php endwhile; ?>
</div>

<div class="section">
    <h2>Projects</h2>
    <?php while ($row = pg_fetch_assoc($projects)) : ?>
        <div class="project">
            <strong><?= htmlspecialchars($row['title']) ?></strong> (<?= htmlspecialchars($row['tech_stack']) ?>)<br>
            <?= nl2br(htmlspecialchars($row['description'])) ?><br>
            <a href="<?= htmlspecialchars($row['link']) ?>"><?= htmlspecialchars($row['link']) ?></a>
        </div>
    <?php endwhile; ?>
</div>

<div class="section">
    <h2>Education</h2>
    <?php while ($row = pg_fetch_assoc($education)) : ?>
        <div class="edu">
            <?= htmlspecialchars($row['institute']) ?> - <?= htmlspecialchars($row['score']) ?>
        </div>
    <?php endwhile; ?>
</div>

<?php
$html = ob_get_clean();

$mpdf = new Mpdf();
$mpdf->WriteHTML($html);
$mpdf->Output('portfolio.pdf', 'D');

