<?php

function renderFooter()
{
?>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">

  <footer style="
        background:#3557d4;
        padding:30px 60px;
        margin-top:40px;
        color:white;
        font-family:'Outfit', sans-serif;
    ">

    <div style="
            display:flex;
            justify-content:space-between;
            align-items:center;
            flex-wrap:wrap;
        ">

      <!-- Left text -->
      <div style="font-size:16px; opacity:0.9;">
        © <?= date('Y'); ?> GRAMCOURSE — All rights reserved
      </div>

      <!-- Social links -->
      <div style="display:flex; gap:25px;">

        <!-- Instagram -->
        <a href="https://instagram.com" target="_blank" style="color:white; text-decoration:none;">
          <svg width="22" height="22" fill="white" viewBox="0 0 24 24">
            <path d="M7 2C4.243 2 2 4.243 2 7v10c0 2.757 2.243 5 5 5h10c2.757 0 5-2.243 5-5V7c0-2.757-2.243-5-5-5H7zm10 2c1.654 0 3 1.346 3 3v10c0 1.654-1.346 3-3 3H7c-1.654 0-3-1.346-3-3V7c0-1.654 1.346-3 3-3h10zm-5 3a5 5 0 100 10 5 5 0 000-10zm0 2a3 3 0 110 6 3 3 0 010-6zm4.5-.25a1 1 0 110 2 1 1 0 010-2z" />
          </svg>
        </a>

        <!-- Facebook -->
        <a href="https://facebook.com" target="_blank" style="color:white; text-decoration:none;">
          <svg width="22" height="22" fill="white" viewBox="0 0 24 24">
            <path d="M22 12a10 10 0 10-11.5 9.9v-7h-2v-3h2v-2c0-2 1.2-3.1 3-3.1.9 0 1.8.1 1.8.1v2h-1c-1 0-1.3.6-1.3 1.2v1.8h2.6l-.4 3h-2.2v7A10 10 0 0022 12z" />
          </svg>
        </a>

        <!-- GitHub -->
        <a href="https://github.com" target="_blank" style="color:white; text-decoration:none;">
          <svg width="22" height="22" fill="white" viewBox="0 0 24 24">
            <path d="M12 .5C5.7.5.6 5.6.6 11.9c0 5 3.2 9.3 7.6 10.8.6.1.8-.3.8-.6v-2c-3.1.7-3.7-1.5-3.7-1.5-.5-1.3-1.2-1.6-1.2-1.6-1-.7.1-.7.1-.7 1.1.1 1.7 1.1 1.7 1.1 1 .1.8-.8 1.8-1.2C8.9 15 7 13.9 7 11.6c0-1.2.4-2.2 1.1-3-.1-.3-.5-1.4.1-2.9 0 0 .9-.3 3 1.1a9.7 9.7 0 015.4 0c2.1-1.4 3-1.1 3-1.1.6 1.5.2 2.6.1 2.9.7.8 1.1 1.8 1.1 3 0 2.4-1.9 3.3-3.9 3.6.7.6 1.4 1.9 1.4 3.8v2.8c0 .3.2.7.8.6A10.9 10.9 0 0023.4 12C23.4 5.6 18.3.5 12 .5z" />
          </svg>
        </a>

      </div>

    </div>
  </footer>
<?php
}
