<?php
session_start();
require_once 'config/db.php';

if (!isset($_GET['id'])) {
  echo "Portfolio ID not specified.";
  exit();
}

$portfolio_id = $_GET['id'];

// Fetch portfolio base info
$sql = "SELECT * FROM portfolios WHERE id = $1";
$result = pg_query_params($conn, $sql, [$portfolio_id]);
$portfolio = pg_fetch_assoc($result);

if (!$portfolio) {
  echo "Portfolio not found.";
  exit();
}

// Fetch associated data
$educations = pg_query_params($conn, "SELECT * FROM educations WHERE portfolio_id = $1", [$portfolio_id]);
$experiences = pg_query_params($conn, "SELECT * FROM experiences WHERE portfolio_id = $1", [$portfolio_id]);
$projects = pg_query_params($conn, "SELECT * FROM projects WHERE portfolio_id = $1", [$portfolio_id]);
$socials = json_decode($portfolio['social_links'], true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($portfolio['name']) ?> | Portfolio</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    /* Simple styles */
    body { font-family: Arial, sans-serif; background: #f9f9f9; color: #333; padding: 20px; }
    .header, .footer { display: flex; justify-content: space-between; align-items: center; }
    .profile { display: flex; gap: 20px; align-items: center; margin-top: 20px; }
    .section { margin-top: 40px; }
    .project-card { border: 1px solid #ccc; padding: 15px; margin: 10px; display: inline-block; width: 250px; cursor: pointer; }
    .social-icons a { margin: 0 8px; text-decoration: none; }
    .modal { display: none; position: fixed; background: rgba(0,0,0,0.6); top: 0; left: 0; width: 100%; height: 100%; align-items: center; justify-content: center; }
    .modal-content { background: white; padding: 20px; border-radius: 5px; max-width: 500px; }
  </style>
</head>
<body>
  <div class="header">
    <div class="social-icons">
      <?php foreach ($socials as $platform => $link): ?>
        <?php if (!empty($link)): ?>
          <a href="<?= htmlspecialchars($link) ?>" target="_blank">[<?= ucfirst($platform) ?>]</a>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
    <button onclick="toggleModal()">Contact Me</button>
  </div>

  <div class="profile">
    <img src="<?= htmlspecialchars($portfolio['photo']) ?>" alt="Photo" width="120">
    <div>
      <h2>Hi, I am <?= htmlspecialchars($portfolio['name']) ?></h2>
      <p><?= htmlspecialchars($portfolio['bio']) ?></p>
    </div>
  </div>

  <div class="section">
    <h3>Experience</h3>
    <ul>
      <?php while ($exp = pg_fetch_assoc($experiences)): ?>
        <li><strong><?= htmlspecialchars($exp['position']) ?></strong> (<?= htmlspecialchars($exp['duration']) ?>)<br><?= htmlspecialchars($exp['description']) ?></li>
      <?php endwhile; ?>
    </ul>
  </div>

  <div class="section">
    <h3>Projects</h3>
    <div class="project-grid">
      <?php while ($proj = pg_fetch_assoc($projects)): ?>
        <div class="project-card" onclick="showProjectModal('<?= htmlspecialchars(json_encode($proj)) ?>')">
          <h4><?= htmlspecialchars($proj['title']) ?></h4>
          <a href="<?= htmlspecialchars($proj['link']) ?>" target="_blank">Visit</a>
        </div>
      <?php endwhile; ?>
    </div>
  </div>

  <div class="section">
    <h3>Education</h3>
    <ul>
      <?php while ($edu = pg_fetch_assoc($educations)): ?>
        <li><?= htmlspecialchars($edu['institute']) ?> - <?= htmlspecialchars($edu['score']) ?></li>
      <?php endwhile; ?>
    </ul>
  </div>

  <div class="footer">
    <p>&copy; <?= date('Y') ?> Portfolio</p>
    <div class="social-icons">
      <?php foreach ($socials as $platform => $link): ?>
        <?php if (!empty($link)): ?>
          <a href="<?= htmlspecialchars($link) ?>" target="_blank">[<?= ucfirst($platform) ?>]</a>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Contact Modal -->
  <div id="contactModal" class="modal" onclick="toggleModal()">
    <div class="modal-content" onclick="event.stopPropagation()">
      <h3>Contact Me</h3>
      <p>Phone: <?= htmlspecialchars($portfolio['phone']) ?></p>
      <p>Email: <?= htmlspecialchars($portfolio['email']) ?></p>
    </div>
  </div>

  <!-- Project Modal -->
  <div id="projectModal" class="modal" onclick="toggleProjectModal()">
    <div class="modal-content" onclick="event.stopPropagation()" id="projectContent"></div>
  </div>

  <script>
    function toggleModal() {
      document.getElementById('contactModal').classList.toggle('modal-open');
    }

    function showProjectModal(projJSON) {
      const proj = JSON.parse(projJSON);
      document.getElementById('projectContent').innerHTML = `
        <h3>${proj.title}</h3>
        <p>${proj.description}</p>
        <a href="${proj.link}" target="_blank">Go to project</a>
      `;
      document.getElementById('projectModal').style.display = 'flex';
    }

    function toggleProjectModal() {
      document.getElementById('projectModal').style.display = 'none';
    }
  </script>
</body>
</html>
