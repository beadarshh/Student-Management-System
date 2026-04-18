<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

$portfolio_id = $_GET['id'] ?? null;
if (!$portfolio_id) {
    echo "Invalid portfolio ID.";
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM portfolios WHERE id = ? AND user_id = ?");
$stmt->execute([$portfolio_id, $user_id]);
$portfolio = $stmt->fetch();

if (!$portfolio) {
    echo "Portfolio not found.";
    exit();
}

function fetchDetails($pdo, $table, $portfolio_id) {
    $stmt = $pdo->prepare("SELECT * FROM $table WHERE portfolio_id = ?");
    $stmt->execute([$portfolio_id]);
    return $stmt->fetchAll();
}

$experiences = fetchDetails($pdo, 'experiences', $portfolio_id);
$projects = fetchDetails($pdo, 'projects', $portfolio_id);
$education = fetchDetails($pdo, 'education', $portfolio_id);
$socials = fetchDetails($pdo, 'social_links', $portfolio_id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Portfolio</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="assets/js/form.js" defer></script>
</head>
<body>
  <h2>Edit Your Portfolio</h2>
  <form action="update_portfolio.php" method="post" enctype="multipart/form-data">
    <input type="hidden" name="portfolio_id" value="<?= $portfolio_id ?>">
    <label>Full Name: <input type="text" name="name" value="<?= htmlspecialchars($portfolio['name']) ?>"></label>
    <label>Phone: <input type="text" name="phone" value="<?= $portfolio['phone'] ?>"></label>
    <label>Alternate Phone: <input type="text" name="alt_phone" value="<?= $portfolio['alt_phone'] ?>"></label>
    <label>Email: <input type="email" name="email" value="<?= $portfolio['email'] ?>"></label>
    <label>Bio: <textarea name="bio"><?= htmlspecialchars($portfolio['bio']) ?></textarea></label>

    <h3>Education</h3>
    <div id="educationSection">
      <?php foreach ($education as $edu): ?>
        <div class="education-block">
          <input type="text" name="edu_institute[]" value="<?= htmlspecialchars($edu['institute']) ?>" required>
          <input type="text" name="edu_score[]" value="<?= htmlspecialchars($edu['score']) ?>" required>
        </div>
      <?php endforeach; ?>
    </div>
    <button type="button" onclick="addEducation()">Add Education</button>

    <h3>Experience</h3>
    <div id="experienceSection">
      <?php foreach ($experiences as $exp): ?>
        <div class="experience-block">
          <input type="text" name="exp_position[]" value="<?= htmlspecialchars($exp['position']) ?>" required>
          <input type="text" name="exp_duration[]" value="<?= htmlspecialchars($exp['duration']) ?>" required>
          <textarea name="exp_description[]"><?= htmlspecialchars($exp['description']) ?></textarea>
        </div>
      <?php endforeach; ?>
    </div>
    <button type="button" onclick="addExperience()">Add Experience</button>

    <h3>Projects</h3>
    <div id="projectSection">
      <?php foreach ($projects as $project): ?>
        <div class="project-block">
          <input type="text" name="project_title[]" value="<?= htmlspecialchars($project['title']) ?>" required>
          <input type="text" name="project_tech[]" value="<?= htmlspecialchars($project['tech_stack']) ?>" required>
          <textarea name="project_description[]"><?= htmlspecialchars($project['description']) ?></textarea>
          <input type="url" name="project_link[]" value="<?= htmlspecialchars($project['link']) ?>">
        </div>
      <?php endforeach; ?>
    </div>
    <button type="button" onclick="addProject()">Add Project</button>

    <h3>Social Media</h3>
    <?php foreach ($socials as $social): ?>
      <label><?= htmlspecialchars(ucfirst($social['platform'])) ?>:
        <input type="url" name="social_links[<?= $social['platform'] ?>]" value="<?= htmlspecialchars($social['link']) ?>">
      </label>
    <?php endforeach; ?>

    <button type="submit">Update Portfolio</button>
  </form>
</body>
</html>
