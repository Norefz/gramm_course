<?php



function loginTemplate()
{
  return '
<div class="overlay">
  <div class="auth-card">
    <span class="close-modal" onclick="closeAuth()">&times;</span>
    <h2>Login</h2>

    <input id="loginUsername" type="text" placeholder="Username">
    <input id="loginPassword" type="password" placeholder="Password">

    <button onclick="loginUser()">Login</button>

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

    <input id="regUsername" type="text" placeholder="Username">
    <input id="regPassword" type="password" placeholder="Password">

    <select id="regRole">
      <option disabled selected>Select role</option>
      <option value="student">Student</option>
      <option value="teacher">Teacher</option>
      <option value="admin">Admin</option>
    </select>

    <button onclick="registerUser()">Create Account</button>

    <p>Already have an account?
       <a href="#" onclick="openLogin()">Login</a>
    </p>
  </div>
</div>
';
}
