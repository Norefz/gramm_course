<?php

function renderNavbar($active = "")
{
?>
  <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@700&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">

  <header style="
        background:#3653C7;
        padding:22px 80px;
        display:flex;
        justify-content:space-between;
        align-items:center;
    ">
    <!-- LOGO -->
    <div style="
            font-family: 'Urbanist', sans-serif;
            font-size:30px;
            font-weight:700;
            letter-spacing:1px;
            color:white;
        ">
      GRAMCOURSE
    </div>

    <!-- NAV LINKS -->
    <nav style="
            display:flex;
            align-items:center;
            gap:40px;
            font-family:'Outfit', sans-serif;
            font-size:18px;
        ">
      <a href='index.php'
        style="color:white; text-decoration:none; opacity:0.9;
               <?= $active === 'home' ? 'font-weight:600; opacity:1;' : '' ?>">
        home
      </a>

      <a href='course.php'
        style="color:white; text-decoration:none; opacity:0.9;
               <?= $active === 'course' ? 'font-weight:600; opacity:1;' : '' ?>">
        course
      </a>

      <a href='about.php'
        style="color:white; text-decoration:none; opacity:0.9;
               <?= $active === 'about' ? 'font-weight:600; opacity:1;' : '' ?>">
        about
      </a>

      <a href="#" onclick="openLogin()"

        style="
                   color:white;
                   padding:6px 18px;
                   border:1.5px solid rgba(255,255,255,0.6);
                   border-radius:8px;
                   text-decoration:none;
                   <?= $active === 'login' ? 'background:rgba(255,255,255,0.15);' : '' ?>
               ">
        login
      </a>
    </nav>
  </header>
<?php
}
