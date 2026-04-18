<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: index.php");
  exit();
}

$user_id = $_SESSION['user_id'];

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$alt_email = $_POST['alt_email'] ?? '';
$phone = $_POST['phone'] ?? '';
$alt_phone = $_POST['alt_phone'] ?? '';
$bio = $_POST['bio'] ?? '';
$socials = [
  'facebook' => $_POST['facebook'] ?? '',
  'instagram' => $_POST['instagram'] ?? '',
  'x' => $_POST['x'] ?? '',
  'linkedin' => $_POST['linkedin'] ?? '',
  'github' => $_POST['github'] ?? ''
];
$social_json = json_encode($socials);

// Handle image upload
$photo = '';
if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
  $photo_name = uniqid() . '_' . basename($_FILES['photo']['name']);
  $target_dir = "uploads/";
  if (!file_exists($target_dir)) mkdir($target_dir);
  $target_path = $target_dir . $photo_name;
  if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_path)) {
    $photo = $target_path;
  }
}

// Insert portfolio base info
$sql = "INSERT INTO portfolios (user_id, name, email, alt_email, phone, alt_phone, bio, photo, social_links)
        VALUES ($1, $2, $3, $4, $5, $6, $7, $8, $9) RETURNING id";
$result = pg_query_params($conn, $sql, [$user_id, $name, $email, $alt_email, $phone, $alt_phone, $bio, $photo, $social_json]);
$portfolio_id = pg_fetch_result($result, 0, 'id');

// Education
foreach ($_POST['edu_institute'] as $i => $inst) {
  $score = $_POST['edu_score'][$i];
  pg_query_params($conn, "INSERT INTO educations (portfolio_id, institute, score) VALUES ($1, $2, $3)", [$portfolio_id, $inst, $score]);
}

// Experience
foreach ($_POST['exp_position'] as $i => $pos) {
  $duration = $_POST['exp_duration'][$i];
  $desc = $_POST['exp_description'][$i];
  pg_query_params($conn, "INSERT INTO experiences (portfolio_id, position, duration, description) VALUES ($1, $2, $3, $4)", [$portfolio_id, $pos, $duration, $desc]);
}

// Projects
foreach ($_POST['project_title'] as $i => $title) {
  $tech = $_POST['project_tech'][$i];
  $desc = $_POST['project_description'][$i];
  $link = $_POST['project_link'][$i];
  pg_query_params($conn, "INSERT INTO projects (portfolio_id, title, tech_stack, description, link) VALUES ($1, $2, $3, $4, $5)", [$portfolio_id, $title, $tech, $desc, $link]);
}

header("Location: view_portfolio.php?id=$portfolio_id");
exit();
