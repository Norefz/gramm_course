
// GET TEMPLATE
function getTemplate(type) {
  return fetch("utils/get_template.php?type=" + type)
    .then(res => res.text());
}

// OPEN LOGIN MODAL
function openLogin() {
  getTemplate("login").then(html => {
    document.getElementById("auth-modal").innerHTML = html;
  });
}

// OPEN SIGNUP MODAL
function openSignup() {
  getTemplate("signup").then(html => {
    document.getElementById("auth-modal").innerHTML = html;
  });
}

// CLOSE MODAL
function closeAuth() {
  const card = document.querySelector(".auth-card");
  const overlay = document.querySelector(".overlay");

  if (!card) return;

  card.classList.add("close-animation");
  overlay.classList.add("fade-out");

  setTimeout(() => {
    document.getElementById("auth-modal").innerHTML = "";
  }, 250);
}



// ==========================================
// LOGIN FUNCTION
// ==========================================
function loginUser() {
  const username = document.getElementById("loginUsername").value;
  const password = document.getElementById("loginPassword").value;

  fetch("../../../tr_course/Api/login.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ username, password })
  })
    .then(res => res.json())
    .then(data => {

      // alert(data.message);

      if (data.success) {
        if (data.user.role === "admin")
          window.location.href = "views/admin/home.php";

        if (data.user.role === "teacher")
          window.location.href = "views/teacher/home.php";

        if (data.user.role === "student")
          window.location.href = "views/student/home.php";
      }
    });
}



// ==========================================
// REGISTER FUNCTION
// ==========================================
function registerUser() {
  const username = document.getElementById("regUsername").value;
  const password = document.getElementById("regPassword").value;
  const role = document.getElementById("regRole").value;

  fetch("../../../tr_course/Api/register.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ username, password, role })
  })
    .then(res => res.json())
    .then(data => {

      // alert(data.message);

      if (data.success) {
        closeAuth();
      }
    });
}

