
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
  document.getElementById("auth-modal").innerHTML = "";
}

