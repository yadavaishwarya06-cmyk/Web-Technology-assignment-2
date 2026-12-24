<?php
$errors = [];
$success = false;
$name = $email = $phone = $course = $notes = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $course = trim($_POST["course"] ?? "");
    $notes = trim($_POST["notes"] ?? "");

    if ($name === "") $errors[] = "Full name is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Enter a valid email address.";
    if (!preg_match('/^[0-9+\-\s]{10,15}$/', $phone)) $errors[] = "Enter a valid phone number.";
    if (!in_array($course, ["BCA", "BBA", "B.Com", "Engineering"], true)) $errors[] = "Select a valid course.";
    if (!$errors) $success = true;
}
function safe($value) { return htmlspecialchars($value, ENT_QUOTES, "UTF-8"); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Online Application Form</title><link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container">
  <header><p class="eyebrow">STUDENT REGISTRATION</p><h1>Online Application Form</h1><p class="subtitle">Please fill in the details below.</p></header>

  <?php if ($success): ?>
    <div class="message success">Application Submitted Successfully!</div>
    <div class="result-box">
      <h2>Your Submitted Details</h2>
      <p><strong>Name:</strong> <?= safe($name) ?></p>
      <p><strong>Email:</strong> <?= safe($email) ?></p>
      <p><strong>Phone:</strong> <?= safe($phone) ?></p>
      <p><strong>Course:</strong> <?= safe($course) ?></p>
      <p><strong>Notes:</strong> <?= $notes !== "" ? nl2br(safe($notes)) : "None" ?></p>
      <a class="again" href="index.php">Register another applicant</a>
    </div>
  <?php else: ?>
    <?php if ($errors): ?><div class="message error"><b>Please correct these errors:</b><ul><?php foreach ($errors as $e): ?><li><?= safe($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form id="registrationForm" method="post" action="index.php" novalidate>
      <label for="name">Full Name</label><input type="text" id="name" name="name" value="<?= safe($name) ?>" placeholder="Enter your full name" required><small id="nameError" class="error-text"></small>
      <label for="email">Email Address</label><input type="email" id="email" name="email" value="<?= safe($email) ?>" placeholder="name@example.com" required><small id="emailError" class="error-text"></small>
      <label for="phone">Phone Number</label><input type="tel" id="phone" name="phone" value="<?= safe($phone) ?>" placeholder="10-digit phone number" required><small id="phoneError" class="error-text"></small>
      <label for="course">Select Course</label><select id="course" name="course" required><option value="">-- Choose Course --</option><?php foreach (["BCA","BBA","B.Com","Engineering"] as $c): ?><option value="<?= safe($c) ?>" <?= $course === $c ? "selected" : "" ?>><?= safe($c) ?></option><?php endforeach; ?></select><small id="courseError" class="error-text"></small>
      <label for="notes">Additional Notes <span>(Optional)</span></label><textarea id="notes" name="notes" rows="4" placeholder="Write any additional information..."><?= safe($notes) ?></textarea>
      <button type="submit">Submit Application</button>
    </form>
  <?php endif; ?>
  <p class="footnote">HTML · CSS · JavaScript · jQuery · PHP</p>
</main>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script><script src="script.js"></script>
</body></html>