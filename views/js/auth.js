
function getTemplate(type) {
  return fetch("utils/get_template.php?type=" + type)
    .then(res => res.text());
}

function openLogin() {
  getTemplate("login").then(html => {
    document.getElementById("auth-modal").innerHTML = html;
  });
}

function openSignup() {
  getTemplate("signup").then(html => {
    document.getElementById("auth-modal").innerHTML = html;
  });
}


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


