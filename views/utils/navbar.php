<?php
session_start();

function renderNavbar($active = "")
{
?>
  <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@700&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">

  <style>
    .navbar {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 75px;
      background: #3653C7;
      display: flex;
      justify-content: center;
      z-index: 1000;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .navbar-inner {
      width: 100%;
      max-width: 1410px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .navbar-logo {
      font-family: 'Urbanist', sans-serif;
      font-size: 30px;
      font-weight: 700;
      color: white;
    }

    .navbar-links {
      display: flex;
      align-items: center;
      gap: 40px;
      font-family: 'Outfit', sans-serif;
      font-size: 18px;
    }

    .navbar-links a {
      color: white;
      text-decoration: none;
      opacity: 0.8;
      transition: 0.2s;
    }

    .navbar-links a:hover {
      opacity: 1;
    }

    .navbar-links .active {
      font-weight: 600;
      opacity: 1 !important;
    }

    .navbar-login {
      padding: 6px 18px;
      border: 1.5px solid rgba(255, 255, 255, 0.7);
      border-radius: 8px;
      transition: 0.2s;
    }

    .navbar-login:hover {
      background: rgba(255, 255, 255, 0.2);
    }

    /* PROFILE DROPDOWN */
    .profile-wrapper {
      position: relative;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .profile-dropdown {
      position: absolute;
      top: 60px;
      right: 0;
      width: 160px;
      background: white;
      color: #1a1a1a;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
      display: none;
      animation: fadeIn 0.2s ease-out;
      font-family: 'Outfit';
      z-index: 2000;
    }

    .profile-dropdown a {
      display: block;
      padding: 12px 16px;
      text-decoration: none;
      color: #1a1a1a;
      font-weight: 500;
      transition: 0.2s;
    }

    .profile-dropdown a:hover {
      background: #f2f2f2;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(-5px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    body {
      padding-top: 75px;
    }
  </style>

  <header class="navbar">
    <div class="navbar-inner">

      <div class="navbar-logo">GRAMCOURSE</div>

      <nav class="navbar-links">
        <a href="index.php" class="<?= $active === 'home' ? 'active' : '' ?>">home</a>
        <a href="../../../tr_course/views/viewCourse.php" class="<?= $active === 'course' ? 'active' : '' ?>">course</a>
        <a href="about.php" class="<?= $active === 'about' ? 'active' : '' ?>">about</a>

        <!-- STUDENT MENU -->
        <?php if (isset($_SESSION["user"]) && $_SESSION["user"]["role"] === "student"): ?>
          <a href="mycourse.php" class="<?= $active === 'mycourse' ? 'active' : '' ?>">my course</a>
        <?php endif; ?>

        <!-- TEACHER MENU -->
        <?php if (isset($_SESSION["user"]) && $_SESSION["user"]["role"] === "teacher"): ?>
          <a href="teacher/manage_course.php" class="<?= $active === 'manage' ? 'active' : '' ?>">manage course</a>
        <?php endif; ?>

        <!-- LOGIN OR PROFILE -->
        <?php if (!isset($_SESSION["user"])): ?>

          <a href="#" onclick="openLogin()" class="navbar-login <?= $active === 'login' ? 'active' : '' ?>">
            login
          </a>

        <?php else: ?>

          <?php
          $photo = $_SESSION['user']['photo'] ?? "";
          $defaultPhoto = "https://cdn-icons-png.flaticon.com/512/149/149071.png";

          if ($photo === "" || $photo === null || $photo === "no-photo") {
            $photo = $defaultPhoto;
          }
          ?>

          <div class="profile-wrapper" onclick="toggleDropdown(event)">
            <img src="<?= $photo ?>"
              style="width:38px; height:38px; border-radius:50%; object-fit:cover; border:2px solid white;">
            <span style="color:white;"><?= htmlspecialchars($_SESSION["user"]["username"]) ?></span>

            <!-- DROPDOWN -->
            <div id="profileDropdown" class="profile-dropdown">
              <a href="profile.php">Profile</a>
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
