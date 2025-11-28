<?php


function loginTemplate()
{
  return '
<div class="overlay">
  <div class="auth-card">
    <span class="close-modal" onclick="closeAuth()">&times;</span>
    <h2>Login</h2>

    <input type="text" placeholder="Username or Email">
    <input type="password" placeholder="Password">

    <button>Login</button>

    <p>Don\'t have an account?
       <a href="#" onclick="openSignup()">Sign up</a>
    </p>
  </div>
</div>
';
}



function signupTemplate()
{
  return '
<div class="overlay">
  <div class="auth-card">
    <span class="close-modal" onclick="closeAuth()">&times;</span>
    <h2>Create Account</h2>

    <input type="text" placeholder="Username">
    <input type="password" placeholder="Password">

    <select>
      <option disabled selected>Select role</option>
      <option value="student">Student</option>
      <option value="teacher">Teacher</option>
      <option value="admin">Admin</option>
    </select>

    <button>Create Account</button>

    <p>Already have an account?
       <a href="#" onclick="openLogin()">Login</a>
    </p>
  </div>
</div>
';
}
