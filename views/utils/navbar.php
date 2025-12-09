<?php
session_start();

function renderNavbar($active = "")
{
?>
  <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@700&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link href="../../../tr_course/views/css/navbar.css" rel="stylesheet">

  <header class="navbar">
    <div class="navbar-inner">

      <div class="navbar-logo">GRAMCOURSE</div>

      <nav class="navbar-links">
        <a href="../../../tr_course/views/home.php" class="<?= $active === 'home' ? 'active' : '' ?>">home</a>
        <a href="../../../tr_course/views/viewCourse.php" class="<?= $active === 'course' ? 'active' : '' ?>">course</a>

        <!-- STUDENT MENU -->
        <?php if (isset($_SESSION["user"]) && $_SESSION["user"]["role"] === "student"): ?>
          <a href="../../../tr_course/views/mycourse.php" class="<?= $active === 'mycourse' ? 'active' : '' ?>">my course</a>
        <?php endif; ?>

        <!-- TEACHER MENU -->
        <?php if (isset($_SESSION["user"]) && $_SESSION["user"]["role"] === "teacher"): ?>
          <a href="../../../tr_course/views/managercourse.php" class="<?= $active === 'manage' ? 'active' : '' ?>">manage course</a>
        <?php endif; ?>
        <!-- TEACHER MENU -->
        <?php if (isset($_SESSION["user"]) && $_SESSION["user"]["role"] === "admin"): ?>
          <a href="../../../tr_course/views/myadmin.php" class="<?= $active === 'manage' ? 'active' : '' ?>">my admin</a>
        <?php endif; ?>
        <a href="../../../tr_course/views/about.php" class="<?= $active === 'about' ? 'active' : '' ?>">about</a>

        <!-- LOGIN OR PROFILE -->
        <?php if (!isset($_SESSION["user"])): ?>

          <a href="#" onclick="openLogin()" class="navbar-login <?= $active === 'login' ? 'active' : '' ?>">
            login
          </a>

        <?php else: ?>

          <?php
          $photo = $_SESSION['user']['photo'] ?? "";
          $defaultPhoto = "views/img/Default_pfp.jpg";

          // Jika photo tidak ada → pakai default
          if (!$photo) {
            $photo = $defaultPhoto;
          }

          // Jika bukan http → tambahkan base path
          if (strpos($photo, 'http') !== 0) {
            $photo = "/tr_course/" . ltrim($photo, "/");
          }
          ?>

          <div class="profile-wrapper" onclick="toggleDropdown(event)">
            <img src="<?= $photo ?>"
              style="width:38px; height:38px; border-radius:50%; object-fit:cover; border:2px solid white;">
            <span style="color:white;"><?= htmlspecialchars($_SESSION["user"]["username"]) ?></span>

            <!-- DROPDOWN -->
            <div id="profileDropdown" class="profile-dropdown">

              <!--  <a href="profile.php">Profile</a> -->
              <a href="../../../tr_course/logout.php">Logout</a>
            </div>
          </div>

        <?php endif; ?>

      </nav>

    </div>
  </header>

  <script>
    function toggleDropdown(event) {
      event.stopPropagation();
      const menu = document.getElementById("profileDropdown");
      menu.style.display = (menu.style.display === "block") ? "none" : "block";
    }

    // Close dropdown when clicking outside
    document.addEventListener("click", () => {
      const menu = document.getElementById("profileDropdown");
      if (menu) menu.style.display = "none";
    });
  </script>

<?php
}
?>
