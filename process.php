<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit();
}

function clean($value) {
    return htmlspecialchars(trim($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$fullname = clean($_POST['fullname'] ?? '');
$email    = clean($_POST['email'] ?? '');
$phone    = clean($_POST['phone'] ?? '');
$dob      = clean($_POST['dob'] ?? '');
$gender   = clean($_POST['gender'] ?? '');
$course   = clean($_POST['course'] ?? '');
$skills   = clean($_POST['skills'] ?? '');
$address  = nl2br(clean($_POST['address'] ?? ''));

$appId    = "APP-" . date("Y") . "-" . rand(1000, 9999);
date_default_timezone_set("Asia/Kolkata");
$submittedAt = date("d M Y, h:i A");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Application Confirmation - <?= $appId ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="card">
    <div class="success-banner">Application Submitted Successfully!</div>

    <div class="header-bar">
      <h1>Registration Confirmation Slip</h1>
      <p>Please print or save this page for your records.</p>
    </div>

    <div class="meta-row">
      <span><strong>Application ID:</strong> <?= $appId ?></span>
      <span><strong>Submitted On:</strong> <?= $submittedAt ?></span>
    </div>

    <table class="summary-table">
      <tr><th>Full Name</th><td><?= $fullname ?></td></tr>
      <tr><th>Email Address</th><td><?= $email ?></td></tr>
      <tr><th>Phone Number</th><td><?= $phone ?></td></tr>
      <tr><th>Date of Birth</th><td><?= $dob ?></td></tr>
      <tr><th>Gender</th><td><?= $gender ?></td></tr>
      <tr><th>Selected Course</th><td><?= $course ?></td></tr>
      <tr><th>Skills / Interests</th><td><?= $skills ?: 'Not specified' ?></td></tr>
      <tr><th>Permanent Address</th><td><?= $address ?></td></tr>
    </table>

    <div class="btn-row no-print">
      <button onclick="window.print()" class="btn">Print Confirmation</button>
      <a href="index.html" class="btn btn-outline">New Registration</a>
    </div>
  </div>
</body>
</html>