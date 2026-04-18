<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$portfolio_id = $_POST['portfolio_id'];

// Fetch all inputs
$name = $_POST['name'];
$email = $_POST['email'];
$alt_email = $_POST['alt_email'];
$phone = $_POST['phone'];
$alt_phone = $_POST['alt_phone'];
$description = $_POST['description'];
$social_links = $_POST['social_links']; // associative array

// Profile image
if ($_FILES['profile_image']['size'] > 0) {
    $image_path = 'uploads/' . basename($_FILES['profile_image']['name']);
    move_uploaded_file($_FILES['profile_image']['tmp_name'], $image_path);
    $image_sql = ", profile_image = '$image_path'";
} else {
    $image_sql = "";
}

// Update main portfolio table
$updatePortfolioQuery = "
    UPDATE portfolios SET 
        name = $1, email = $2, alt_email = $3, phone = $4, alt_phone = $5, description = $6 $image_sql 
    WHERE id = $7 AND user_id = $8
";
$params = [$name, $email, $alt_email, $phone, $alt_phone, $description, $portfolio_id, $user_id];
pg_query_params($conn, $updatePortfolioQuery, $params);

// Delete and re-insert education
pg_query_params($conn, "DELETE FROM education WHERE portfolio_id = $1", [$portfolio_id]);
foreach ($_POST['edu_institute'] as $i => $inst) {
    $score = $_POST['edu_score'][$i];
    pg_query_params($conn, "INSERT INTO education (portfolio_id, institute, score) VALUES ($1, $2, $3)", [$portfolio_id, $inst, $score]);
}

// Delete and re-insert experience
pg_query_params($conn, "DELETE FROM experience WHERE portfolio_id = $1", [$portfolio_id]);
foreach ($_POST['exp_position'] as $i => $pos) {
    $dur = $_POST['exp_duration'][$i];
    $desc = $_POST['exp_description'][$i];
    pg_query_params($conn, "INSERT INTO experience (portfolio_id, position, duration, description) VALUES ($1, $2, $3, $4)", [$portfolio_id, $pos, $dur, $desc]);
}

// Delete and re-insert projects
pg_query_params($conn, "DELETE FROM projects WHERE portfolio_id = $1", [$portfolio_id]);
foreach ($_POST['project_title'] as $i => $title) {
    $tech = $_POST['project_tech'][$i];
    $desc = $_POST['project_description'][$i];
    $link = $_POST['project_link'][$i];
    pg_query_params($conn, "INSERT INTO projects (portfolio_id, title, tech_stack, description, link) VALUES ($1, $2, $3, $4, $5)", [$portfolio_id, $title, $tech, $desc, $link]);
}

// Delete and re-insert social links
pg_query_params($conn, "DELETE FROM social_links WHERE portfolio_id = $1", [$portfolio_id]);
foreach ($social_links as $platform => $url) {
    if (!empty($url)) {
        pg_query_params($conn, "INSERT INTO social_links (portfolio_id, platform, url) VALUES ($1, $2, $3)", [$portfolio_id, $platform, $url]);
    }
}

header("Location: view_portfolio.php?id=$portfolio_id&updated=1");
exit();
?>
