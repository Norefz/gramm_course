
// LOGIN FUNCTION
function loginUser() {
  const username = document.getElementById("loginUsername").value;
  const password = document.getElementById("loginPassword").value;

  fetch("api/login.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ username, password })
  })
    .then(res => res.json())
    .then(data => {

      alert(data.message);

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

// REGISTER FUNCTION
function registerUser() {
  const username = document.getElementById("regUsername").value;
  const password = document.getElementById("regPassword").value;
  const role = document.getElementById("regRole").value;

  fetch("api/register.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ username, password, role })
  })
    .then(res => res.json())
    .then(data => {

      alert(data.message);

      if (data.success) {
        closeAuth();
      }
    });
}

