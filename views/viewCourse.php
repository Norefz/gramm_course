<?php

require_once __DIR__ . "/../autoload.php";
require_once "utils/navbar.php";
require_once "utils/footer.php";
require_once "utils/auth.php";
require_once "../views/utils/tag_helper.php";

//preventing sql injection


$data = new courseModel();
$courses = $data->selectCourse();
$no = 1;
$tags = [];

foreach ($courses as $course) {
  if (!empty($course['tags'])) {
    $decoded = json_decode($course['tags'], true);

    if (is_array($decoded)) {
      foreach ($decoded as $t) {
        $tags[] = ucfirst($t); // HTML -> Html
      }
    }
  }
}

$tags = array_unique($tags); // hapus duplikat
?>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="css/button_action.css">
  <link rel="stylesheet" href="css/auth.css">
  <link rel="stylesheet" href="css/card_component.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/search_tag.css">
  <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@600;700&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>

<body>

  <?php renderNavbar("viewCourse"); ?>

  <!-- Modal injected here -->
  <div id="auth-modal"></div>
  <!-- Search ANd TAG Button -->
  <div class="container">
    <h1>Browser Course</h1>
    <input type="text" class="search-box" placeholder="🔍 search the product">

    <div class="categories-header">
      <h2>Categories</h2>
      <button class="all-category-btn">all category</button>
    </div>

    <div class="categories">
      <?php foreach ($tags as $tag):
        $tagLower = strtolower($tag);
        $iconClass = getTagIcon($tagLower);
      ?>
        <button
          class="tag-badge <?= htmlspecialchars($tagLower) ?>"
          data-tag="<?= htmlspecialchars($tagLower) ?>">
          <i class="<?= htmlspecialchars($iconClass) ?>" aria-hidden="true"></i>
          <?= htmlspecialchars(ucfirst($tag)) ?>
        </button>
      <?php endforeach; ?>
    </div>

    <h1>Course</h1>
  </div>




  <div class="course-grid">
    <?php foreach ($courses as $course): ?>
      <?php include "utils/card_component.php"; ?>
    <?php endforeach; ?>
  </div>


  <?php if (isset($_SESSION["user"]) && ($_SESSION["user"]["role"] === "admin" || $_SESSION["user"]["role"] === "teacher")): ?>
    <button class="btn-create-course" onclick="openCreateCourse()">+ Create Course</button>
  <?php endif; ?>
  <div class="spacer"></div>

  <?php renderFooter(); ?>

  <script src="js/auth.js"></script>

  //creating course script
  <script>
    let selectedTags = [];

    function openCreateCourse() {

      // reset tags tiap buka modal baru
      selectedTags = [];

      document.body.insertAdjacentHTML(
        "beforeend",
        `
      <div class="modal-overlay" id="modal-create">
        <div class="modal-box">
          <h2>Create New Course</h2>

          <form action="../controllers/course_store.php" method="POST">

            <label style="color:white;">Teacher</label>
            <select name="teacher_id" required>
              <option value="">-- Select Teacher --</option>
              <?php
              $teachers = (new teacherModel())->getAllTeachers();
              foreach ($teachers as $t) {
                echo "<option value='{$t['teacher_id']}'> {$t['username']} </option>";
              }
              ?>
            </select>

            <label style="color:white;">Title</label>
            <input type="text" name="title" required>

             <label style="color:white;">Rating</label>
             <input type="number" min="1" max="5" step="any" name="rating" required>

            <label style="color:white;">Thumbnail URL</label>
            <input type="text" name="thumbnail" required>

             

            <label style="color:white;">Description</label>
            <textarea name="description" rows="3" required></textarea>
             
             <label style="color:white;">Price</label>
            <input type="number" name="prices" required>
             
            <label style="color:white;" >Tech Stack:</label>

            <div style="color:white;" class="tag-select">
              <button type="button" class="tag-option" data-tag="html">HTML</button>
              <button type="button" class="tag-option" data-tag="css">CSS</button>
              <button type="button" class="tag-option" data-tag="js">JavaScript</button>
              <button type="button" class="tag-option" data-tag="php">PHP</button>
              <button type="button" class="tag-option" data-tag="react">React</button>
              <button type="button" class="tag-option" data-tag="vue">Vue</button>
            </div>

            <input type="hidden" name="tags" id="tags_json">

            <button  style="background-color:green; margin-bottom:15px;" type="submit">Save Course</button>

            <button style="background-color:red;"type="button" onclick="closeCreateCourse()" class="btn-cancel">Cancel</button>

          </form>

        </div>
      </div>
      `
      );

      attachTagEvents(); // pasang listener ke modal baru
    }


    function attachTagEvents() {

      const buttons = document.querySelectorAll("#modal-create .tag-option");

      buttons.forEach(btn => {

        btn.addEventListener("click", function() {

          const tag = this.dataset.tag;

          if (selectedTags.includes(tag)) {
            selectedTags = selectedTags.filter(t => t !== tag);
            this.classList.remove("active");
          } else {
            selectedTags.push(tag);
            this.classList.add("active");
          }

          document.getElementById("tags_json").value = JSON.stringify(selectedTags);
        });

      });
    }


    function closeCreateCourse() {
      document.getElementById("modal-create").remove();
    }
  </script>

  // edit course script
  <script>
    let editTags = [];

    function openEditCourse(course) {

      // Hapus modal sebelumnya
      const old = document.getElementById("modal-edit");
      if (old) old.remove();

      // Parse tags JSON
      try {
        editTags = JSON.parse(course.tags);
      } catch (e) {
        editTags = [];
      }

      const html = `
      <div class="modal-overlay" id="modal-edit">
        <div class="modal-box">
          <h2>Edit Course</h2>

          <form action="../controllers/course_update.php" method="POST">

            <input type="hidden" name="course_id" value="${course.course_id}">

            <label style="color:white;">Teacher</label>
            <select name="teacher_id" id="edit_teacher_select" required>
              <option value="">-- Select Teacher --</option>
              ${generateTeacherOptions()}
            </select>

            <label style="color:white;">Title</label>
            <input type="text" name="title" value="${course.title}" required>
              
             <label style="color:white;">Rating</label>
             <input type="number" min="1" max="5" step="any" name="rating" value="${course.rating}" required>

            <label style="color:white;">Thumbnail URL</label>
            <input type="text" name="thumbnail" value="${course.thumbnail}" required>

               

            <label style="color:white;">Description</label>
            <textarea name="description" rows="3" required>${course.description}</textarea>
             
             <label style="color:white;">Price</label>
            <input type="number" name="prices" value="${course.prices}" required>

            <label style="color:white;">Tech Stack:</label>

            <div class="tag-select" id="edit-tag-select">
              ${generateTagButtons()}
            </div>

            <input type="hidden" name="tags" id="edit_tags_json">

            <button style="background-color:green; margin-bottom:15px;" type="submit">
              Update Course
            </button>

            <button style="background-color:red;" type="button"
              onclick="closeEditCourse()">
              Cancel
            </button>

          </form>
        </div>
      </div>
    `;

      document.body.insertAdjacentHTML("beforeend", html);

      document.getElementById("edit_teacher_select").value = course.teacher_id;

      activateEditTagButtons();
      highlightActiveTags();
    }

    function generateTeacherOptions() {
      return `<?php
              $teachers = (new teacherModel())->getAllTeachers();
              foreach ($teachers as $t) {
                echo "<option value='{$t['teacher_id']}'>{$t['username']}</option>";
              }
              ?>`;
    }

    function generateTagButtons() {
      const tags = ["html", "css", "js", "php", "react", "vue"];
      return tags.map(t => `
        <button type="button" class="tag-option" data-tag="${t}">
            ${t.toUpperCase()}
        </button>
    `).join("");
    }

    function activateEditTagButtons() {
      const buttons = document.querySelectorAll("#modal-edit .tag-option");

      buttons.forEach(btn => {
        btn.addEventListener("click", function() {
          const tag = this.dataset.tag;

          if (editTags.includes(tag)) {
            editTags = editTags.filter(t => t !== tag);
            this.classList.remove("active");
          } else {
            editTags.push(tag);
            this.classList.add("active");
          }

          document.getElementById("edit_tags_json").value = JSON.stringify(editTags);
        });
      });
    }

    function highlightActiveTags() {
      setTimeout(() => {
        document.querySelectorAll("#modal-edit .tag-option").forEach(btn => {
          if (editTags.includes(btn.dataset.tag)) {
            btn.classList.add("active");
          }
        });

        document.getElementById("edit_tags_json").value = JSON.stringify(editTags);
      }, 50);
    }

    function closeEditCourse() {
      const modal = document.getElementById("modal-edit");
      if (modal) modal.remove();
    }
  </script>
  //tag function in searchbar


  <script>
    const searchInput = document.querySelector(".search-box");
    const tagButtons = document.querySelectorAll(".tag-badge");
    const cards = document.querySelectorAll(".card");

    let activeTags = []; // MULTI-SELECT TAGS


    function applyFilter() {
      const searchText = searchInput.value.toLowerCase().trim();

      cards.forEach(card => {
        const title = card.querySelector(".subtitle").textContent.toLowerCase();
        const description = card.querySelector(".description").textContent.toLowerCase();

        // Ambil semua tags di card
        const cardTags = Array.from(card.querySelectorAll(".tech-badge"))
          .map(t => t.classList[1]); // ambil class kedua (html, css, js, dll)

        let matchSearch =
          title.includes(searchText) ||
          description.includes(searchText) ||
          cardTags.some(tag => tag.includes(searchText));

        let matchTag =
          activeTags.length === 0 ||
          activeTags.every(tag => cardTags.includes(tag));

        if (matchSearch && matchTag) {
          card.style.display = "block";
        } else {
          card.style.display = "none";
        }
      });
    }


    //  UPDATE URL PARAMETER
    function updateURL() {
      const params = new URLSearchParams();

      if (searchInput.value.trim() !== "") {
        params.set("search", searchInput.value.trim());
      }

      if (activeTags.length > 0) {
        params.set("tags", activeTags.join(","));
      }

      const newURL = window.location.pathname + "?" + params.toString();
      window.history.replaceState({}, "", newURL);
    }


    // 4. HANDLE SEARCH INPUT
    searchInput.addEventListener("input", () => {
      updateURL();
      applyFilter();
    });


    // 5. HANDLE TAG BUTTON CLICK
    tagButtons.forEach(btn => {
      btn.addEventListener("click", () => {
        const tag = btn.dataset.tag; // misal "html" atau "react"

        if (activeTags.includes(tag)) {
          activeTags = activeTags.filter(t => t !== tag);
          btn.classList.remove("active");
        } else {
          activeTags.push(tag);
          btn.classList.add("active");
        }

        updateURL();
        applyFilter();
      });
    });


    // 6. LOAD FILTERS FROM URL
    function loadURLFilters() {
      const params = new URLSearchParams(window.location.search);

      const search = params.get("search");
      const tags = params.get("tags");

      // Load search
      if (search) {
        searchInput.value = search;
      }

      // Load tags
      if (tags) {
        activeTags = tags.split(",");

        activeTags.forEach(tag => {
          const btn = document.querySelector(`.tag-badge[data-tag="${tag}"]`);
          if (btn) btn.classList.add("active");
        });
      }

      applyFilter();
    }

    loadURLFilters();
  </script>
  //to make card clicalbe
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      document.querySelectorAll(".card").forEach(card => {

        card.addEventListener("click", function(e) {

          // Cegah klik pada tombol edit / delete
          if (e.target.closest(".btn-action")) return;

          const id = this.dataset.id;
          if (id) {
            window.location.href = `insidecourse.php?id=${id}`;
          }

        });

      });
    });
  </script>



</body>

</html>
