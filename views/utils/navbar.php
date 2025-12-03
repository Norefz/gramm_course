<?php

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

    /* compensate content */
    body {
      padding-top: 75px;
    }
  </style>

  <header class="navbar">
    <div class="navbar-inner">

      <div class="navbar-logo">GRAMCOURSE</div>

      <nav class="navbar-links">
        <a href="index.php" class="<?= $active === 'home' ? 'active' : '' ?>">home</a>
        <a href="course.php" class="<?= $active === 'course' ? 'active' : '' ?>">course</a>
        <a href="about.php" class="<?= $active === 'about' ? 'active' : '' ?>">about</a>

        <a href="#" onclick="openLogin()"
          class="navbar-login <?= $active === 'login' ? 'active' : '' ?>">
          login
        </a>
      </nav>

    </div>
  </header>

<?php
}
?>
