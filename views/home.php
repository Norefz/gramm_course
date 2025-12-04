<?php
require_once "utils/navbar.php";
require_once "utils/footer.php";
require_once "utils/auth.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@600;700&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>

<body>

  <?php renderNavbar("home"); ?>

  <!-- Modal injected here -->
  <div id="auth-modal"></div>
  <div class="course-grid">

    <!-- card yang kamu copy -->
    <?php include "utils/card_component.php"; ?>

  </div>
  <?php foreach ($courses as $course): ?>
    <?php include "utils/card_component.php"; ?>
  <?php endforeach; ?>
  <div class="spacer"></div>

  <?php renderFooter(); ?>

  <script src="js/auth.js"></script>

</body>

</html>
